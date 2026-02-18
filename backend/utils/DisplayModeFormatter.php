<?php
// backend/utils/DisplayModeFormatter.php
// Formats response data based on display mode (Simple or Advanced)

require_once __DIR__ . '/ExplanationGenerator.php';
require_once __DIR__ . '/ChartDataTransformer.php';

class DisplayModeFormatter {
    
    /**
     * Format response for Simple Mode
     * Returns only top 1 recommendation with summary
     * 
     * @param array $options - All options with scores (sorted by rank)
     * @param array $criteriaNames - List of criteria names
     * @param string $sessionId - Session ID
     * @return array - Simple mode response
     */
    public static function formatSimpleMode($options, $criteriaNames, $sessionId) {
        if (empty($options)) {
            return [
                'success' => false,
                'error' => 'No options found'
            ];
        }
        
        // Get top recommendation
        $topOption = $options[0];
        $maxScore = $topOption['total_score'];
        
        // Calculate match percentage
        $matchPercentage = ($maxScore > 0) ? ($topOption['total_score'] / $maxScore) * 100 : 0;
        
        // Prepare data for explanation generator
        $explanationData = [
            'option_name' => $topOption['option_name'],
            'total_score' => $topOption['total_score'],
            'max_score' => $maxScore,
            'criteria_scores' => $topOption['criteria_scores']
        ];
        
        // Generate explanation
        $explanation = ExplanationGenerator::generate($explanationData);
        
        // Get top 3 strengths
        $sortedCriteria = $topOption['criteria_scores'];
        usort($sortedCriteria, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        $topStrengths = array_slice($sortedCriteria, 0, 3);
        
        return [
            'success' => true,
            'mode' => 'simple',
            'session_id' => $sessionId,
            'recommendation' => [
                'option_id' => $topOption['option_id'],
                'option_name' => $topOption['option_name'],
                'total_score' => round($topOption['total_score'], 2),
                'rank' => $topOption['rank_position'],
                'match_percentage' => round($matchPercentage, 2),
                'match_level' => $topOption['match_level'],
                'explanation' => $explanation,
                'top_strengths' => array_map(function($c) {
                    return [
                        'criteria' => $c['criteria_name'],
                        'score' => round($c['score'], 2)
                    ];
                }, $topStrengths)
            ]
        ];
    }
    
    /**
     * Format response for Advanced Mode
     * Returns full breakdown with all options, rankings, and charts
     * 
     * @param array $options - All options with scores (sorted by rank)
     * @param array $criteriaNames - List of criteria names
     * @param string $sessionId - Session ID
     * @param int $limit - Maximum number of options to include
     * @return array - Advanced mode response
     */
    public static function formatAdvancedMode($options, $criteriaNames, $sessionId, $limit = 10) {
        if (empty($options)) {
            return [
                'success' => false,
                'error' => 'No options found'
            ];
        }
        
        // Limit options if needed
        $limitedOptions = array_slice($options, 0, $limit);
        
        $maxScore = $options[0]['total_score'];
        
        // Format top recommendation with full details
        $topOption = $options[0];
        $topMatchPercentage = ($maxScore > 0) ? ($topOption['total_score'] / $maxScore) * 100 : 0;
        
        $topExplanationData = [
            'option_name' => $topOption['option_name'],
            'total_score' => $topOption['total_score'],
            'max_score' => $maxScore,
            'criteria_scores' => $topOption['criteria_scores']
        ];
        
        $topExplanation = ExplanationGenerator::generate($topExplanationData);
        $topAnalysis = ExplanationGenerator::analyzeCriteria($topOption['criteria_scores']);
        
        // Format all options
        $formattedOptions = array_map(function($opt) use ($maxScore) {
            $matchPercentage = ($maxScore > 0) ? ($opt['total_score'] / $maxScore) * 100 : 0;
            
            return [
                'option_id' => $opt['option_id'],
                'option_name' => $opt['option_name'],
                'total_score' => round($opt['total_score'], 2),
                'rank' => $opt['rank_position'],
                'match_percentage' => round($matchPercentage, 2),
                'match_level' => $opt['match_level'],
                'criteria_breakdown' => array_map(function($c) {
                    return [
                        'name' => $c['criteria_name'],
                        'score' => round($c['score'], 2),
                        'raw_value' => $c['raw_value'] ?? null
                    ];
                }, $opt['criteria_scores'])
            ];
        }, $limitedOptions);
        
        // Generate charts data
        $chartsData = ChartDataTransformer::transformAll($limitedOptions, $criteriaNames);
        
        return [
            'success' => true,
            'mode' => 'advanced',
            'session_id' => $sessionId,
            'summary' => [
                'total_options_evaluated' => count($options),
                'options_shown' => count($limitedOptions),
                'criteria_count' => count($criteriaNames)
            ],
            'top_recommendation' => [
                'option_id' => $topOption['option_id'],
                'option_name' => $topOption['option_name'],
                'total_score' => round($topOption['total_score'], 2),
                'rank' => $topOption['rank_position'],
                'match_percentage' => round($topMatchPercentage, 2),
                'match_level' => $topOption['match_level'],
                'explanation' => $topExplanation,
                'strengths' => array_map(function($s) {
                    return [
                        'criteria' => $s['name'],
                        'score' => round($s['score'], 2)
                    ];
                }, $topAnalysis['strengths']),
                'weaknesses' => array_map(function($w) {
                    return [
                        'criteria' => $w['name'],
                        'score' => round($w['score'], 2)
                    ];
                }, $topAnalysis['weaknesses']),
                'criteria_breakdown' => array_map(function($c) {
                    return [
                        'name' => $c['criteria_name'],
                        'score' => round($c['score'], 2),
                        'raw_value' => $c['raw_value'] ?? null
                    ];
                }, $topOption['criteria_scores'])
            ],
            'all_options' => $formattedOptions,
            'charts' => $chartsData
        ];
    }
    
    /**
     * Auto-detect best mode based on number of options
     * 
     * @param int $optionCount - Number of options
     * @return string - 'simple' or 'advanced'
     */
    public static function suggestMode($optionCount) {
        if ($optionCount <= 3) {
            return 'simple';
        }
        return 'advanced';
    }
    
    /**
     * Get mode description
     * 
     * @param string $mode - 'simple' or 'advanced'
     * @return string - Description
     */
    public static function getModeDescription($mode) {
        $descriptions = [
            'simple' => 'Simple Mode: Top recommendation with summary explanation',
            'advanced' => 'Advanced Mode: Full breakdown with rankings and charts'
        ];
        
        return $descriptions[$mode] ?? 'Unknown mode';
    }
}
?>
