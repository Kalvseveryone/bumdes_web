<?php
require 'vendor/autoload.php';

$url = 'https://pobtgrncxxzepehfmivv.supabase.co/rest/v1/sensor_temperature';
$key = 'sb_publishable_Ewqx-d3SUK2D3PtndvyT_w_-E2A9Unp';

$headers = [
    'apikey'        => $key,
    'Authorization' => 'Bearer ' . $key,
    'Content-Type'  => 'application/json',
    'Prefer'        => 'return=representation',
];

$rows = [];
$now  = new DateTime();

for ($i = 0; $i < 55; $i++) {
    $time = clone $now;
    $time->modify('-' . ($i * 5) . ' minutes');
    $seed   = $i * 1.5;
    $temp   = round(25.0 + sin($seed) * 2.5 + (rand(-5, 5) / 10), 1);
    $hum    = round(80.0 + cos($seed) * 6.0 + (rand(-10, 10) / 10), 1);
    $status = ($temp > 28.5 || $hum < 70.0) ? 'Menyiram' : (($temp < 22.0) ? 'Suhu Dingin' : 'Ideal');
    $rows[] = [
        'device_id'   => 'ESP32-JAMUR-01',
        'temperature' => $temp,
        'humidity'    => $hum,
        'status'      => $status,
        'created_at'  => $time->format('Y-m-d\TH:i:sP'),
    ];
}

$client = new GuzzleHttp\Client();
$res    = $client->post($url, ['headers' => $headers, 'json' => $rows]);

echo 'HTTP Status: ' . $res->getStatusCode() . PHP_EOL;
$body = json_decode($res->getBody(), true);
echo 'Inserted rows: ' . count($body) . PHP_EOL;
if (!empty($body[0])) {
    echo 'First row sample: ' . json_encode($body[0]) . PHP_EOL;
}
echo 'Done! 55 rows seeded to Supabase.' . PHP_EOL;
