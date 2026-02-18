<?php
// backend/utils/ChartDataTransformer.php
// Transforms scoring data into chart-specific formats

class ChartDataTransformer {
    
    // Color palette for charts (consistent across all visualizations)
    private static $colorPalette = [
        '#4CAF50', // Green
        '#2196F3', // Blue
        '#FF9800', // Orange
        '#9C27B0', // Purple
        '#F44336', // Red
        '#00BCD4', // Cyan
        '#FFEB3B', // Yellow
        '#795548', // Brown
        '#607D8B', // Blue Grey
        '#E91E63'  // Pink
    ];
    
    /**
     * Transform data for Bar Chart (Total Score Comparison)
     * @param array $options - Options with total scores
     * @return array - Bar chart formatted data
     */
    public static function transformForBarChart($options) {
        $labels = [];
        $data = [];
        $colors = [];
        $matchLevels = [];
        
        foreach ($options as $index => $option) {
            $labels[] = $option['option_name'];
            $data[] = round($option['total_score'], 2);
            $colors[] = self::$colorPalette[$index % count(self::$colorPalette)];
            $matchLevels[] = $option['match_level'] ?? 'Unknown';
        }
        
        return [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Total Score',
                        'data' => $data,
                        'backgroundColor' => $colors,
                        'borderColor' => $colors,
                        'borderWidth' => 1,
                        'matchLevels' => $matchLevels
                    ]
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Perbandingan Total Score Antar Opsi'
                    ],
                    'legend' => [
                        'display' => false
                    ]
                ],
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Score'
                        ]
                    ]
                ]
            ]
        ];
    }
    
    /**
     * Transform data for Radar Chart (Multi-criteria Comparison)
     * @param array $options - Options with criteria scores
     * @param array $criteriaNames - List of all criteria names
     * @return array - Radar chart formatted data
     */
    public static function transformForRadarChart($options, $criteriaNames) {
        $datasets = [];
        
        foreach ($options as $index => $option) {
            // Extract scores in the same order as criteriaNames
            $scores = [];
            $criteriaMap = [];
            
            // Create map for quick lookup
            foreach ($option['criteria_scores'] as $cs) {
                $criteriaMap[$cs['criteria_name']] = $cs['score'];
            }
            
            // Build scores array in correct order
            foreach ($criteriaNames as $criteriaName) {
                $scores[] = isset($criteriaMap[$criteriaName]) 
                    ? round($criteriaMap[$criteriaName], 2) 
                    : 0;
            }
            
            $color = self::$colorPalette[$index % count(self::$colorPalette)];
            
            $datasets[] = [
                'label' => $option['option_name'],
                'data' => $scores,
                'backgroundColor' => self::hexToRgba($color, 0.2),
                'borderColor' => $color,
                'borderWidth' => 2,
                'pointBackgroundColor' => $color,
                'pointBorderColor' => '#fff',
                'pointHoverBackgroundColor' => '#fff',
                'pointHoverBorderColor' => $color
            ];
        }
        
        return [
            'type' => 'radar',
            'data' => [
                'labels' => $criteriaNames,
                'datasets' => $datasets
            ],
            'options' => [
                'responsive' => true,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Perbandingan Skor Per Kriteria'
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'top'
                    ]
                ],
                'scales' => [
                    'r' => [
                        'beginAtZero' => true,
                        'ticks' => [
                            'stepSize' => 100
                        ]
                    ]
                ]
            ]
        ];
    }
    
    /**
     * Transform data for Gap Chart (Score Distance Between Options)
     * @param array $options - Options sorted by rank
     * @return array - Gap chart formatted data
     */
    public static function transformForGapChart($options) {
        $labels = [];
        $scores = [];
        $gaps = [];
        $gapPercentages = [];
        $colors = [];
        
        $previousScore = null;
        $maxScore = !empty($options) ? $options[0]['total_score'] : 1;
        
        foreach ($options as $index => $option) {
            $currentScore = $option['total_score'];
            $labels[] = $option['option_name'];
            $scores[] = round($currentScore, 2);
            
            if ($previousScore !== null) {
                $gap = $previousScore - $currentScore;
                $gapPercentage = ($maxScore > 0) ? ($gap / $maxScore) * 100 : 0;
                
                $gaps[] = round($gap, 2);
                $gapPercentages[] = round($gapPercentage, 2);
                
                // Color based on gap size
                if ($gapPercentage < 5) {
                    $colors[] = '#4CAF50'; // Green - Very Close
                } elseif ($gapPercentage < 15) {
                    $colors[] = '#FF9800'; // Orange - Moderate
                } else {
                    $colors[] = '#F44336'; // Red - Large Gap
                }
            } else {
                $gaps[] = 0;
                $gapPercentages[] = 0;
                $colors[] = '#9E9E9E'; // Grey - No gap (first item)
            }
            
            $previousScore = $currentScore;
        }
        
        return [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Gap dari Opsi Sebelumnya',
                        'data' => $gaps,
                        'backgroundColor' => $colors,
                        'borderColor' => $colors,
                        'borderWidth' => 1,
                        'gapPercentages' => $gapPercentages,
                        'scores' => $scores
                    ]
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Jarak Skor Antar Opsi'
                    ],
                    'legend' => [
                        'display' => true
                    ],
                    'tooltip' => [
                        'callbacks' => [
                            'label' => 'function(context) { 
                                return "Gap: " + context.parsed.y + " (" + context.dataset.gapPercentages[context.dataIndex] + "%)";
                            }'
                        ]
                    ]
                ],
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Gap Score'
                        ]
                    ]
                ]
            ],
            'metadata' => [
                'gapClassification' => [
                    'very_close' => '< 5% (Hijau)',
                    'moderate' => '5-15% (Orange)',
                    'large' => '> 15% (Merah)'
                ]
            ]
        ];
    }
    
    /**
     * Transform data for all chart types at once
     * @param array $options - Options with scores
     * @param array $criteriaNames - Criteria names
     * @return array - All chart data
     */
    public static function transformAll($options, $criteriaNames) {
        return [
            'barChart' => self::transformForBarChart($options),
            'radarChart' => self::transformForRadarChart($options, $criteriaNames),
            'gapChart' => self::transformForGapChart($options)
        ];
    }
    
    /**
     * Convert hex color to rgba
     * @param string $hex - Hex color code
     * @param float $alpha - Alpha transparency (0-1)
     * @return string - RGBA color string
     */
    private static function hexToRgba($hex, $alpha = 1.0) {
        $hex = str_replace('#', '', $hex);
        
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }
        
        return "rgba($r, $g, $b, $alpha)";
    }
}
?>
