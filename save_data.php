<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=flood_m;charset=utf8mb4",
        'root', '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $raw = file_get_contents('php://input');

    if (empty($raw)) {
        echo json_encode(['error' => 'Empty request body', 'server_time' => date('Y-m-d H:i:s')]);
        exit;
    }

    $input = json_decode($raw, true);

    $debug = true;
    if ($debug) {
        file_put_contents(
            __DIR__ . '/debug.txt',
            date('Y-m-d H:i:s') . "\nRAW: $raw\nPARSED: " . json_encode($input) . "\n\n",
            FILE_APPEND
        );
    }

    if (!isset($input['distance_cm']) || !isset($input['flood_height'])) {
        echo json_encode(['error' => 'Missing required fields', 'received' => $input]);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO flood_data (
            distance_cm, flood_height, rise_rate, rainfall_mm, rain_rate,
            ground_level, flood_level, rain_intensity,
            soil_erosion, battery_pct, system_state, siren_active
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        (float)  ($input['distance_cm']   ?? 0),
        (float)  ($input['flood_height']  ?? 0),
        (float)  ($input['rise_rate']     ?? 0),
        (float)  ($input['rainfall_mm']   ?? 0),
        (float)  ($input['rain_rate']     ?? 0),
        (float)  ($input['ground_level']  ?? 0),
                  $input['flood_level']   ?? 'NORMAL',
                  $input['rain_intensity'] ?? 'NONE',
        (float)  ($input['soil_erosion']  ?? 0),
        (int)    ($input['battery_pct']   ?? 100),
                  $input['system_state']  ?? 'IDLE',
        (int)    ($input['siren_active']  ?? 0),
    ]);

    $insertId = $pdo->lastInsertId();

    $fh    = (float)($input['flood_height'] ?? 0);
    $level = $input['flood_level'] ?? 'NORMAL';

    if ($fh > 66 || $level === 'FLASH' || $level === 'HIGH') {
        $msgMap = [
            'FLASH'  => "FLASH FLOOD: {$fh}cm",
            'HIGH'   => "HIGH FLOOD: {$fh}cm",
            'MEDIUM' => "MEDIUM FLOOD: {$fh}cm",
        ];
        $alertMsg = $msgMap[$level] ?? "FLOOD ALERT: {$fh}cm";

        $pdo->prepare("
            INSERT INTO flood_alerts (flood_height, flood_level, message)
            VALUES (?, ?, ?)
        ")->execute([$fh, $level, $alertMsg]);
    }

    echo json_encode([
        'status'       => 'OK',
        'id'           => $insertId,
        'flood_level'  => $level,
        'flood_height' => $fh,
        'timestamp'    => date('Y-m-d H:i:s'),
    ]);

} catch (PDOException $e) {
    file_put_contents(__DIR__ . '/debug.txt',
        date('Y-m-d H:i:s') . " DB ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    http_response_code(500);
    echo json_encode(['error' => 'Database error', 'details' => $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error', 'details' => $e->getMessage()]);
}
?>