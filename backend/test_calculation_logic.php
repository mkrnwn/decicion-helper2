<?php
include_once 'config/database.php';
header("Content-Type: text/plain");

// Hardcoded Category ID for Kost
$categoryId = 3;

// Scenario 1: Price is EVERYTHING (Weight 10 vs 1)
$weights1 = [
    11 => 10, // Harga (Cost) - High Importance
    12 => 1,  // Jarak
    13 => 1,  // Luas
    14 => 1,  // KM
    15 => 1   // AC
];

// Scenario 2: Comfort is EVERYTHING
$weights2 = [
    11 => 1,  // Harga
    12 => 1,  // Jarak
    13 => 5,  // Luas
    14 => 5,  // KM
    15 => 5   // AC
];

function runSimulation($conn, $catId, $weights, $scenarioName) {
    echo "\n=== SCENARIO: $scenarioName ===\n";
    
    // 1. Fetch Metadata
    $stmtCriteria = $conn->prepare("SELECT id, name, is_benefit FROM criteria WHERE category_id = ?");
    $stmtCriteria->execute([$catId]);
    $criteriaMeta = [];
    foreach ($stmtCriteria->fetchAll(PDO::FETCH_ASSOC) as $c) {
        $criteriaMeta[$c['id']] = ['name' => $c['name'], 'is_benefit' => (bool)$c['is_benefit']];
    }

    // 2. Fetch Data
    $queryOptions = "SELECT o.id, o.name, ov.criteria_id, ov.value FROM options o LEFT JOIN option_values ov ON o.id = ov.option_id WHERE o.category_id = ?";
    $stmt = $conn->prepare($queryOptions);
    $stmt->execute([$catId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $options = [];
    $criteriaValues = [];
    foreach ($rows as $r) {
        $optId = $r['id'];
        if (!isset($options[$optId])) {
            $options[$optId] = ['id' => $optId, 'name' => $r['name'], 'raw_values' => []];
        }
        $val = floatval($r['value']);
        $cId = $r['criteria_id'];
        if ($cId) {
            $options[$optId]['raw_values'][$cId] = $val;
            $criteriaValues[$cId][] = $val;
        }
    }

    // 3. Min/Max
    $minMax = [];
    foreach ($criteriaValues as $cId => $vals) {
        $minMax[$cId] = ['min' => min($vals), 'max' => max($vals)];
    }

    // 4. Calculate
    $finalResults = [];
    foreach ($options as $opt) {
        $totalScore = 0;
        foreach ($weights as $cId => $weight) {
            if (!isset($criteriaMeta[$cId])) continue;
            
            $rawVal = $opt['raw_values'][$cId] ?? 0;
            $limits = $minMax[$cId];
            $range = $limits['max'] - $limits['min'];
            
            $norm = 0;
            if ($range == 0) $norm = 1;
            else {
                if ($criteriaMeta[$cId]['is_benefit']) $norm = ($rawVal - $limits['min']) / $range;
                else $norm = ($limits['max'] - $rawVal) / $range;
            }
            
            $totalScore += $norm * $weight;
        }
        $finalResults[] = ['name' => $opt['name'], 'score' => $totalScore];
    }

    // 5. Rank
    usort($finalResults, function ($a, $b) { return $b['score'] <=> $a['score']; });

    // Output Top 3
    foreach (array_slice($finalResults, 0, 3) as $i => $res) {
        $rank = $i + 1;
        echo "#$rank {$res['name']} (Score: " . number_format($res['score'], 2) . ")\n";
    }
}

runSimulation($conn, $categoryId, $weights1, "PRIORITIZE CHEAP PRICE");
runSimulation($conn, $categoryId, $weights2, "PRIORITIZE LUXURY & COMFORT");

?>
