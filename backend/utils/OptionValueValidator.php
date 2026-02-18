<?php
// backend/utils/OptionValueValidator.php

class OptionValueValidator {
    
    // Validation rules per criteria name pattern
    private static $rules = [
        // Price/Cost criteria
        'harga' => ['min' => 0.1, 'max' => 200, 'unit' => 'Juta'],
        'price' => ['min' => 0.1, 'max' => 200, 'unit' => 'Million'],
        
        // Hardware specs
        'ram' => ['min' => 1, 'max' => 128, 'unit' => 'GB'],
        'storage' => ['min' => 16, 'max' => 4096, 'unit' => 'GB'],
        'battery' => ['min' => 1000, 'max' => 20000, 'unit' => 'mAh'],
        'processor' => ['min' => 0.5, 'max' => 6.0, 'unit' => 'GHz'],
        'cpu' => ['min' => 0.5, 'max' => 6.0, 'unit' => 'GHz'],
        
        // Camera
        'camera' => ['min' => 1, 'max' => 300, 'unit' => 'MP/Score'],
        'kamera' => ['min' => 1, 'max' => 300, 'unit' => 'MP/Score'],
        
        // Distance
        'jarak' => ['min' => 0.1, 'max' => 100, 'unit' => 'km'],
        'distance' => ['min' => 0.1, 'max' => 100, 'unit' => 'km'],
        
        // Area
        'luas' => ['min' => 4, 'max' => 500, 'unit' => 'm²'],
        'area' => ['min' => 4, 'max' => 500, 'unit' => 'm²'],
        
        // Facilities/Score
        'fasilitas' => ['min' => 0, 'max' => 100, 'unit' => 'Score'],
        'facilities' => ['min' => 0, 'max' => 100, 'unit' => 'Score'],
    ];
    
    /**
     * Validate a single option value
     * @param string $criteriaName - Name of the criteria
     * @param mixed $value - Value to validate
     * @param bool $isBenefit - Whether it's a benefit (1) or cost (0) criteria
     * @return array - ['valid' => bool, 'error' => string|null]
     */
    public static function validate($criteriaName, $value, $isBenefit) {
        // Rule 1: Must be numeric
        if (!is_numeric($value)) {
            return [
                'valid' => false,
                'error' => "Nilai untuk '{$criteriaName}' harus berupa angka. Nilai yang dimasukkan: '{$value}'"
            ];
        }
        
        $numValue = floatval($value);
        
        // Rule 2: Must be positive
        if ($numValue <= 0) {
            return [
                'valid' => false,
                'error' => "Nilai untuk '{$criteriaName}' harus lebih besar dari 0. Nilai: {$numValue}"
            ];
        }
        
        // Rule 3: Check specific range based on criteria name
        $rule = self::findRule($criteriaName);
        if ($rule) {
            if ($numValue < $rule['min'] || $numValue > $rule['max']) {
                return [
                    'valid' => false,
                    'error' => "Nilai '{$criteriaName}' ({$numValue} {$rule['unit']}) tidak realistis. Range yang valid: {$rule['min']}-{$rule['max']} {$rule['unit']}"
                ];
            }
        }
        
        // Rule 4: Cost criteria cannot be zero (division by zero protection)
        if ($isBenefit == 0 && $numValue == 0) {
            return [
                'valid' => false,
                'error' => "Nilai cost criteria '{$criteriaName}' tidak boleh 0 (akan menyebabkan division by zero)"
            ];
        }
        
        return ['valid' => true, 'error' => null];
    }
    
    /**
     * Validate multiple option values at once
     * @param array $values - Array of ['criteria_name' => ..., 'value' => ..., 'is_benefit' => ...]
     * @return array - ['valid' => bool, 'errors' => array]
     */
    public static function validateBatch($values) {
        $errors = [];
        
        foreach ($values as $item) {
            $result = self::validate(
                $item['criteria_name'],
                $item['value'],
                $item['is_benefit']
            );
            
            if (!$result['valid']) {
                $errors[] = $result['error'];
            }
        }
        
        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }
    
    /**
     * Find validation rule for a criteria name
     * @param string $criteriaName
     * @return array|null
     */
    private static function findRule($criteriaName) {
        $nameLower = strtolower($criteriaName);
        
        foreach (self::$rules as $pattern => $rule) {
            if (strpos($nameLower, $pattern) !== false) {
                return $rule;
            }
        }
        
        return null;
    }
}
?>
