<?php
// backend/api/calculate.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$session_id = isset($_GET['session_id']) ? $_GET['session_id'] : null;

if (!$session_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing session_id"]);
    exit();
}

try {
    // 1. Get Session Info & Category
    $stmtSession = $conn->prepare("SELECT category_id, user_id FROM decision_sessions WHERE id = ?");
    $stmtSession->execute([$session_id]);
    $session = $stmtSession->fetch(PDO::FETCH_ASSOC);
    
    if (!$session) {
        throw new Exception("Session not found");
    }
    $category_id = $session['category_id'];

    // 2. Get User Preferences (Weights)
    $stmtPrefs = $conn->prepare("SELECT criteria_id, weight FROM session_preferences WHERE session_id = ?");
    $stmtPrefs->execute([$session_id]);
    $prefsRaw = $stmtPrefs->fetchAll(PDO::FETCH_ASSOC);
    
    $weights = [];
    foreach ($prefsRaw as $p) {
        $weights[$p['criteria_id']] = floatval($p['weight']);
    }

    // 3. Get Criteria Metadata (is_benefit, etc.)
    $stmtCriteria = $conn->prepare("SELECT id, name, is_benefit FROM criteria WHERE category_id = ?");
    $stmtCriteria->execute([$category_id]);
    $criteriaRaw = $stmtCriteria->fetchAll(PDO::FETCH_ASSOC);

    $criteriaMeta = [];
    foreach ($criteriaRaw as $c) {
        $criteriaMeta[$c['id']] = [
            'name' => $c['name'],
            'is_benefit' => (bool)$c['is_benefit']
        ];
    }

    // 4. Fetch All Options & Values
    $queryOptions = "
        SELECT 
            o.id, o.name, o.description,
            ov.criteria_id, ov.value
        FROM options o
        LEFT JOIN option_values ov ON o.id = ov.option_id
        WHERE o.category_id = ?
    ";
    $stmtOptions = $conn->prepare($queryOptions);
    $stmtOptions->execute([$category_id]);
    $rows = $stmtOptions->fetchAll(PDO::FETCH_ASSOC);

    // Structure Data: $options[option_id] = ['name' => ..., 'values' => [criteria_id => val]]
    $options = [];
    $criteriaValues = []; // To find Min/Max: $criteriaValues[criteria_id] = [val1, val2, ...]

    foreach ($rows as $r) {
        $optId = $r['id'];
        if (!isset($options[$optId])) {
            $options[$optId] = [
                'id' => $optId,
                'name' => $r['name'],
                'description' => $r['description'],
                'raw_values' => []
            ];
        }
        
        // Clean Value (Remove non-numeric chars if needed, or just cast)
        // For Min/Max, we typically need numbers.
        // Let's use filter_var for robustness, allowing "."
        $cleanVal = filter_var($r['value'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $numericVal = floatval($cleanVal);
        
        // Store
        $cId = $r['criteria_id'];
        if ($cId) {
            $options[$optId]['raw_values'][$cId] = $numericVal;
            $criteriaValues[$cId][] = $numericVal;
        }
    }

    // 5. Calculate Min/Max for each Criteria
    $minMax = [];
    foreach ($criteriaValues as $cId => $vals) {
        if (!empty($vals)) {
            $minMax[$cId] = [
                'min' => min($vals),
                'max' => max($vals)
            ];
        } else {
            $minMax[$cId] = ['min' => 0, 'max' => 0];
        }
    }

    // 6. Calculate SAW Scores (Min-Max Normalization)
    $finalResults = [];
    $totalWeightSum = array_sum($weights);

    foreach ($options as $opt) {
        $totalScore = 0;
        $breakdown = [];

        foreach ($weights as $cId => $weight) {
            // Skip if no data for this criteria
            if (!isset($criteriaMeta[$cId])) continue;
            
            $rawVal = isset($opt['raw_values'][$cId]) ? $opt['raw_values'][$cId] : 0;
            $meta = $criteriaMeta[$cId];
            $limits = $minMax[$cId] ?? ['min' => 0, 'max' => 0];
            
            $min = $limits['min'];
            $max = $limits['max'];
            $range = $max - $min;

            // Normalize (0 to 1)
            $normalized = 0;
            if ($range == 0) {
                $normalized = 1; 
            } else {
                if ($meta['is_benefit']) {
                    // (Val - Min) / (Max - Min)
                    $normalized = ($rawVal - $min) / $range;
                } else {
                    // (Max - Val) / (Max - Min) -> Cost Criteria
                    $normalized = ($max - $rawVal) / $range;
                }
            }

            // Weighted Score
            $weightedScore = $normalized * $weight;
            $totalScore += $weightedScore;

            $breakdown[] = [
                'criteria_id' => $cId,
                'raw_value' => $rawVal,
                'score' => $weightedScore
            ];
        }

        // Final Score normalized to 0-100 scale
        // Score = (Total Weighted Score / Total Possible Weight) * 100
        $finalPercentage = ($totalWeightSum > 0) ? ($totalScore / $totalWeightSum) * 100 : 0;

        $opt['final_score'] = round($finalPercentage, 2); // 0 - 100
        $opt['breakdown'] = $breakdown;
        $finalResults[] = $opt;
    }

    // 7. Sort by Final Score DESC
    usort($finalResults, function ($a, $b) {
        return $b['final_score'] <=> $a['final_score'];
    });

    // 8. Add Match Level & Gap
    if (!empty($finalResults)) {
        // Max score is theoretically 100, but let's use the actual max in list as reference for gap?
        // Actually, match level should be absolute based on 100.
        $prevScore = null;

        foreach ($finalResults as &$res) {
            // Match Level (Absolute)
            $score = $res['final_score'];
            if ($score >= 80) $res['match_level'] = 'Strong Match';
            elseif ($score >= 50) $res['match_level'] = 'Moderate Match';
            else $res['match_level'] = 'Weak Match';

            // Gap (from previous)
            if ($prevScore !== null) {
                $gap = $prevScore - $score;
                // Gap is already in % since score is 0-100
                
                if ($gap < 5) $res['gap_class'] = 'Sangat Dekat';
                elseif ($gap < 15) $res['gap_class'] = 'Cukup Jauh';
                else $res['gap_class'] = 'Sangat Jauh';
                
                $res['gap_percentage'] = round($gap, 1);
            }
            $prevScore = $score;
        }
    }

    // 9. Save to Database
    $conn->beginTransaction();

    // Clear old
    $conn->prepare("DELETE FROM session_results WHERE session_id = ?")->execute([$session_id]);
    $conn->prepare("DELETE FROM session_score_details WHERE session_id = ?")->execute([$session_id]);

    // Insert New
    $stmtRes = $conn->prepare("INSERT INTO session_results (session_id, option_id, total_score, rank_position, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmtDet = $conn->prepare("INSERT INTO session_score_details (session_id, option_id, criteria_id, score, raw_value) VALUES (?, ?, ?, ?, ?)");

    $rank = 1;
    foreach ($finalResults as $res) {
        $stmtRes->execute([$session_id, $res['id'], $res['final_score'], $rank]);
        
        foreach ($res['breakdown'] as $det) {
            $stmtDet->execute([$session_id, $res['id'], $det['criteria_id'], $det['score'], $det['raw_value']]);
        }
        $rank++;
    }

    $conn->commit();

    // Return JSON
    echo json_encode([
        "session_id" => $session_id,
        "recommendations" => array_map(function($r) {
            unset($r['breakdown']); // Keep response light (details loaded separately if needed)
            unset($r['raw_values']);
            // Map keys to match frontend expectations
            $r['option_id'] = $r['id'];
            $r['option_name'] = $r['name'];
            return $r;
        }, $finalResults)
    ]);

} catch (Exception $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
