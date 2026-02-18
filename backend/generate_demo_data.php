<?php
// backend/generate_demo_data.php
// Generates realistic demo data for Decision Helper

$host = "localhost";
$db_name = "decision_helper_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Smartphone brands and models
    $smartphoneBrands = [
        'Samsung' => ['Galaxy S24', 'Galaxy S23', 'Galaxy A54', 'Galaxy A34', 'Galaxy M54'],
        'Apple' => ['iPhone 15 Pro', 'iPhone 15', 'iPhone 14 Pro', 'iPhone 14', 'iPhone 13'],
        'Xiaomi' => ['Redmi Note 13', 'Redmi Note 12', 'Poco X6', 'Poco F5', 'Mi 13T'],
        'Oppo' => ['Reno 11', 'Reno 10', 'A78', 'A58', 'Find X6'],
        'Vivo' => ['V29', 'V27', 'Y100', 'Y36', 'X90'],
        'Realme' => ['11 Pro', '10 Pro', 'C55', 'C53', 'GT Neo 5'],
        'OnePlus' => ['11', '11R', 'Nord 3', 'Nord CE 3', 'Nord N30'],
        'Google' => ['Pixel 8', 'Pixel 8 Pro', 'Pixel 7a', 'Pixel 7', 'Pixel 6a']
    ];
    
    // Laptop brands and models
    $laptopBrands = [
        'Asus' => ['VivoBook 15', 'ZenBook 14', 'ROG Strix G15', 'TUF Gaming A15', 'ExpertBook B9'],
        'Lenovo' => ['IdeaPad Slim 3', 'ThinkPad E14', 'Legion 5', 'Yoga Slim 7', 'ThinkBook 14'],
        'HP' => ['Pavilion 14', 'Envy 13', 'Omen 16', 'ProBook 440', 'EliteBook 840'],
        'Dell' => ['Inspiron 15', 'XPS 13', 'Latitude 5420', 'Vostro 3510', 'G15 Gaming'],
        'Acer' => ['Aspire 5', 'Swift 3', 'Nitro 5', 'Predator Helios 300', 'TravelMate P2'],
        'MSI' => ['Modern 14', 'Prestige 14', 'GF63 Thin', 'Katana GF66', 'Stealth 15M'],
        'Apple' => ['MacBook Air M2', 'MacBook Pro 14"', 'MacBook Air M1', 'MacBook Pro 16"'],
        'Microsoft' => ['Surface Laptop 5', 'Surface Pro 9', 'Surface Laptop Go 2']
    ];
    
    // Kost locations in typical university cities
    $kostLocations = [
        'Depok' => ['Margonda', 'Beji', 'Kukusan', 'Pondok Cina', 'Lenteng Agung'],
        'Bandung' => ['Dago', 'Cisitu', 'Tubagus Ismail', 'Sukajadi', 'Cihampelas'],
        'Yogyakarta' => ['Sagan', 'Terban', 'Condongcatur', 'Seturan', 'Kledokan'],
        'Surabaya' => ['Keputih', 'Gebang', 'Mulyorejo', 'Manyar', 'Ngagel'],
        'Jakarta' => ['Salemba', 'Tebet', 'Pancoran', 'Cawang', 'Rawamangun']
    ];
    
    $kostFacilities = [
        ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari'],
        ['WiFi', 'Kipas Angin', 'Kamar Mandi Luar', 'Kasur', 'Meja Belajar'],
        ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari', 'Meja Belajar', 'Dapur Bersama'],
        ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari', 'Laundry'],
        ['WiFi', 'Kipas Angin', 'Kamar Mandi Luar', 'Kasur']
    ];
    
    echo "Starting demo data generation...\n\n";
    
    // Get category IDs
    $stmt = $conn->query("SELECT id, name FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $catMap = [];
    foreach ($categories as $cat) {
        $catMap[$cat['name']] = $cat['id'];
    }
    
    // Get criteria for each category
    $criteriaMap = [];
    foreach ($catMap as $catName => $catId) {
        $stmt = $conn->prepare("SELECT id, name FROM criteria WHERE category_id = ?");
        $stmt->execute([$catId]);
        $criteriaMap[$catName] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    $sqlFile = fopen('demo_data_insert.sql', 'w');
    fwrite($sqlFile, "-- Demo Data for Decision Helper\n");
    fwrite($sqlFile, "-- Generated: " . date('Y-m-d H:i:s') . "\n\n");
    fwrite($sqlFile, "SET FOREIGN_KEY_CHECKS=0;\n\n");
    
    // Generate Smartphones
    echo "Generating 50 Smartphones...\n";
    fwrite($sqlFile, "-- ========================================\n");
    fwrite($sqlFile, "-- SMARTPHONES (50 items)\n");
    fwrite($sqlFile, "-- ========================================\n\n");
    
    $optionId = 100; // Start from ID 100 to avoid conflicts
    $optionValueId = 1000;
    
    foreach ($smartphoneBrands as $brand => $models) {
        foreach ($models as $model) {
            $fullName = "$brand $model";
            $ram = [4, 6, 8, 12, 16][array_rand([4, 6, 8, 12, 16])];
            $storage = [64, 128, 256, 512][array_rand([64, 128, 256, 512])];
            $battery = rand(4000, 6000);
            $price = match($brand) {
                'Apple' => rand(12, 25),
                'Samsung' => rand(4, 20),
                'Xiaomi', 'Realme' => rand(2, 8),
                'Oppo', 'Vivo' => rand(3, 10),
                'OnePlus' => rand(6, 15),
                'Google' => rand(8, 18),
                default => rand(3, 10)
            };
            
            $specs = "RAM: {$ram}GB, Storage: {$storage}GB, Battery: {$battery}mAh";
            $shortDesc = "Smartphone $brand dengan performa tinggi";
            
            fwrite($sqlFile, "INSERT INTO `options` (`id`, `category_id`, `name`, `brand`, `short_description`, `specifications`) VALUES\n");
            fwrite($sqlFile, "($optionId, {$catMap['Smartphone']}, '$fullName', '$brand', '$shortDesc', '$specs');\n\n");
            
            // Add option values (assuming criteria IDs 1-5 for Smartphone)
            fwrite($sqlFile, "INSERT INTO `option_values` (`id`, `option_id`, `criteria_id`, `value`) VALUES\n");
            fwrite($sqlFile, "($optionValueId, $optionId, 1, '$price'),\n"); // Harga
            fwrite($sqlFile, "(" . ($optionValueId+1) . ", $optionId, 2, '$ram'),\n"); // RAM
            fwrite($sqlFile, "(" . ($optionValueId+2) . ", $optionId, 3, '$storage'),\n"); // Storage
            fwrite($sqlFile, "(" . ($optionValueId+3) . ", $optionId, 4, '$battery'),\n"); // Battery
            fwrite($sqlFile, "(" . ($optionValueId+4) . ", $optionId, 5, '" . rand(4, 5) . "');\n\n"); // Rating
            
            $optionId++;
            $optionValueId += 5;
            
            if ($optionId >= 150) break 2; // Stop at 50 smartphones
        }
    }
    
    // Generate Laptops
    echo "Generating 50 Laptops...\n";
    fwrite($sqlFile, "-- ========================================\n");
    fwrite($sqlFile, "-- LAPTOPS (50 items)\n");
    fwrite($sqlFile, "-- ========================================\n\n");
    
    $cpuOptions = ['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'AMD Ryzen 5', 'AMD Ryzen 7', 'Apple M1', 'Apple M2'];
    $gpuOptions = ['Intel UHD', 'NVIDIA MX450', 'NVIDIA GTX 1650', 'NVIDIA RTX 3050', 'AMD Radeon', 'Integrated'];
    
    foreach ($laptopBrands as $brand => $models) {
        foreach ($models as $model) {
            $fullName = "$brand $model";
            $cpu = $cpuOptions[array_rand($cpuOptions)];
            $ram = [8, 16, 32][array_rand([8, 16, 32])];
            $storage = [256, 512, 1024][array_rand([256, 512, 1024])];
            $gpu = $gpuOptions[array_rand($gpuOptions)];
            $price = match($brand) {
                'Apple' => rand(15, 35),
                'MSI' => rand(10, 25),
                'Dell', 'HP' => rand(8, 20),
                'Asus', 'Lenovo', 'Acer' => rand(6, 18),
                default => rand(7, 15)
            };
            
            $specs = "CPU: $cpu, RAM: {$ram}GB, Storage: {$storage}GB SSD, GPU: $gpu";
            $shortDesc = "Laptop $brand untuk produktivitas dan gaming";
            
            fwrite($sqlFile, "INSERT INTO `options` (`id`, `category_id`, `name`, `brand`, `short_description`, `specifications`) VALUES\n");
            fwrite($sqlFile, "($optionId, {$catMap['Laptop Kerja']}, '$fullName', '$brand', '$shortDesc', '$specs');\n\n");
            
            // Add option values (assuming criteria IDs 6-10 for Laptop)
            fwrite($sqlFile, "INSERT INTO `option_values` (`id`, `option_id`, `criteria_id`, `value`) VALUES\n");
            fwrite($sqlFile, "($optionValueId, $optionId, 6, '$price'),\n"); // Harga
            fwrite($sqlFile, "(" . ($optionValueId+1) . ", $optionId, 7, '$ram'),\n"); // RAM
            fwrite($sqlFile, "(" . ($optionValueId+2) . ", $optionId, 8, '$storage'),\n"); // Storage
            fwrite($sqlFile, "(" . ($optionValueId+3) . ", $optionId, 9, '" . rand(4, 10) . "'),\n"); // Battery Life
            fwrite($sqlFile, "(" . ($optionValueId+4) . ", $optionId, 10, '" . number_format(rand(15, 25) / 10, 1) . "');\n\n"); // Weight
            
            $optionId++;
            $optionValueId += 5;
            
            if ($optionId >= 200) break 2; // Stop at 50 laptops
        }
    }
    
    // Generate Kost
    echo "Generating 50 Kost Mahasiswa...\n";
    fwrite($sqlFile, "-- ========================================\n");
    fwrite($sqlFile, "-- KOST MAHASISWA (50 items)\n");
    fwrite($sqlFile, "-- ========================================\n\n");
    
    $kostCounter = 1;
    foreach ($kostLocations as $city => $areas) {
        foreach ($areas as $area) {
            for ($i = 1; $i <= 2; $i++) {
                $fullName = "Kost $area $i - $city";
                $brand = "Kost $city";
                $facilities = $kostFacilities[array_rand($kostFacilities)];
                $price = rand(8, 25) / 10; // 0.8 - 2.5 juta
                $distance = rand(5, 30) / 10; // 0.5 - 3.0 km
                
                $specs = implode(', ', $facilities);
                $shortDesc = "Kost nyaman di $area, $city";
                
                fwrite($sqlFile, "INSERT INTO `options` (`id`, `category_id`, `name`, `brand`, `short_description`, `specifications`) VALUES\n");
                fwrite($sqlFile, "($optionId, {$catMap['Kost Mahasiswa']}, '$fullName', '$brand', '$shortDesc', '$specs');\n\n");
                
                // Add option values (assuming criteria IDs 11-15 for Kost)
                fwrite($sqlFile, "INSERT INTO `option_values` (`id`, `option_id`, `criteria_id`, `value`) VALUES\n");
                fwrite($sqlFile, "($optionValueId, $optionId, 11, '" . number_format($price, 1) . "'),\n"); // Harga
                fwrite($sqlFile, "(" . ($optionValueId+1) . ", $optionId, 12, '$distance'),\n"); // Jarak
                fwrite($sqlFile, "(" . ($optionValueId+2) . ", $optionId, 13, '" . count($facilities) . "'),\n"); // Jumlah Fasilitas
                fwrite($sqlFile, "(" . ($optionValueId+3) . ", $optionId, 14, '" . (in_array('Kamar Mandi Dalam', $facilities) ? '1' : '0') . "'),\n"); // Kamar Mandi Dalam
                fwrite($sqlFile, "(" . ($optionValueId+4) . ", $optionId, 15, '" . (in_array('AC', $facilities) ? '1' : '0') . "');\n\n"); // Ada AC
                
                $optionId++;
                $optionValueId += 5;
                $kostCounter++;
                
                if ($kostCounter > 50) break 3;
            }
        }
    }
    
    fwrite($sqlFile, "\nSET FOREIGN_KEY_CHECKS=1;\n");
    fwrite($sqlFile, "\n-- Total: " . ($optionId - 100) . " options generated\n");
    fclose($sqlFile);
    
    echo "\n✓ Demo data SQL file generated: demo_data_insert.sql\n";
    echo "✓ Total options: " . ($optionId - 100) . "\n";
    echo "✓ Total option_values: " . ($optionValueId - 1000) . "\n\n";
    echo "To import: Run the SQL file in phpMyAdmin or via command line.\n";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
