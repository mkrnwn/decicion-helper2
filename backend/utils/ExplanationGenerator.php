<?php
// backend/utils/ExplanationGenerator.php
// Generates natural language explanations for recommendations

class ExplanationGenerator {
    
    /**
     * Generate narrative explanation for an option
     * @param array $data - Contains: option_name, total_score, max_score, criteria_scores, user_weights
     * @return string - Narrative explanation
     */
    public static function generate($data) {
        $optionName = $data['option_name'];
        $totalScore = $data['total_score'];
        $maxScore = $data['max_score'];
        $criteriaScores = $data['criteria_scores']; // [['name' => ..., 'score' => ..., 'weight' => ...]]
        
        // Calculate match percentage
        $matchPercent = ($maxScore > 0) ? ($totalScore / $maxScore) * 100 : 0;
        
        // Get top contributing criteria (top 2-3)
        $topCriteria = self::getTopCriteria($criteriaScores, 3);
        
        // Generate explanation based on match level
        if ($matchPercent >= 75) {
            $intro = "**{$optionName}** sangat direkomendasikan untuk Anda";
            $reason = "memenuhi **" . round($matchPercent) . "%** dari preferensi utama Anda";
        } elseif ($matchPercent >= 50) {
            $intro = "**{$optionName}** adalah pilihan yang baik";
            $reason = "memenuhi **" . round($matchPercent) . "%** dari kebutuhan Anda";
        } else {
            $intro = "**{$optionName}** kurang sesuai dengan preferensi Anda";
            $reason = "hanya memenuhi **" . round($matchPercent) . "%** dari kriteria yang Anda inginkan";
        }
        
        // Add top criteria strengths
        $strengthText = self::generateStrengthText($topCriteria);
        
        $explanation = "{$intro} karena {$reason}";
        if ($strengthText) {
            $explanation .= ", terutama pada {$strengthText}";
        }
        $explanation .= ".";
        
        return $explanation;
    }
    
    /**
     * Get top N contributing criteria by weighted score
     * @param array $criteriaScores
     * @param int $limit
     * @return array
     */
    private static function getTopCriteria($criteriaScores, $limit = 3) {
        // Sort by score descending
        usort($criteriaScores, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        return array_slice($criteriaScores, 0, $limit);
    }
    
    /**
     * Generate strength text from top criteria
     * @param array $topCriteria
     * @return string
     */
    private static function generateStrengthText($topCriteria) {
        if (empty($topCriteria)) {
            return "";
        }
        
        $names = array_map(function($c) {
            // Support both 'name' and 'criteria_name' keys
            $name = isset($c['name']) ? $c['name'] : (isset($c['criteria_name']) ? $c['criteria_name'] : 'Unknown');
            return "**{$name}**";
        }, $topCriteria);
        
        $count = count($names);
        if ($count === 1) {
            return $names[0];
        } elseif ($count === 2) {
            return "{$names[0]} dan {$names[1]}";
        } else {
            $last = array_pop($names);
            return implode(", ", $names) . ", dan {$last}";
        }
    }
    
    /**
     * Generate detailed criteria analysis
     * @param array $criteriaScores
     * @return array - ['strengths' => [...], 'weaknesses' => [...]]
     */
    public static function analyzeCriteria($criteriaScores) {
        $sorted = $criteriaScores;
        usort($sorted, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        $total = count($sorted);
        $strengthCount = max(2, ceil($total * 0.3)); // Top 30% or at least 2
        $weaknessCount = max(2, ceil($total * 0.3)); // Bottom 30% or at least 2
        
        $strengths = array_slice($sorted, 0, $strengthCount);
        $weaknesses = array_slice($sorted, -$weaknessCount);
        
        // Normalize the structure - convert to 'name' key for consistency
        $normalizeFunc = function($item) {
            $name = isset($item['name']) ? $item['name'] : (isset($item['criteria_name']) ? $item['criteria_name'] : 'Unknown');
            return [
                'name' => $name,
                'score' => $item['score']
            ];
        };
        
        return [
            'strengths' => array_map($normalizeFunc, $strengths),
            'weaknesses' => array_map($normalizeFunc, $weaknesses)
        ];
    }
    
    /**
     * Generate comparison narrative between two options
     * @param array $option1Data
     * @param array $option2Data
     * @return string
     */
    public static function compareOptions($option1Data, $option2Data) {
        $name1 = $option1Data['option_name'];
        $name2 = $option2Data['option_name'];
        $score1 = $option1Data['total_score'];
        $score2 = $option2Data['total_score'];
        
        $diff = abs($score1 - $score2);
        $diffPercent = ($score1 > 0) ? ($diff / $score1) * 100 : 0;
        
        if ($score1 > $score2) {
            $better = $name1;
            $worse = $name2;
        } else {
            $better = $name2;
            $worse = $name1;
        }
        
        if ($diffPercent < 5) {
            return "**{$name1}** dan **{$name2}** memiliki skor yang sangat dekat (selisih " . round($diffPercent, 1) . "%). Keduanya adalah pilihan yang sebanding.";
        } elseif ($diffPercent < 15) {
            return "**{$better}** sedikit lebih unggul dibanding **{$worse}** dengan selisih " . round($diffPercent, 1) . "%.";
        } else {
            return "**{$better}** jauh lebih unggul dibanding **{$worse}** dengan selisih signifikan " . round($diffPercent, 1) . "%.";
        }
    }
}
?>
