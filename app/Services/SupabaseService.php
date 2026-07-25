<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SupabaseService
{
    protected string $url;
    protected string $key;
    protected string $table;
    protected int $timeout;
    protected string $dataSource = 'simulasi'; // 'supabase' | 'simulasi'

    public function __construct()
    {
        $this->url     = rtrim(config('supabase.url', ''), '/');
        $this->key     = config('supabase.key', '');
        $this->table   = config('supabase.table', 'sensor_temperature');
        $this->timeout = (int) config('supabase.timeout', 10);
    }

    /**
     * Get current data source status: 'supabase' or 'simulasi'.
     */
    public function getDataSource(): string
    {
        return $this->dataSource;
    }

    /**
     * Check if valid Supabase configuration is present.
     */
    public function isConfigured(): bool
    {
        return !empty($this->url)
            && !empty($this->key)
            && !str_contains($this->url, 'your-supabase-project')
            && !str_contains($this->key, 'your-supabase-anon-key')
            && !str_contains($this->key, 'your-supabase');
    }

    /**
     * Build HTTP headers compatible with both JWT anon key and sb_publishable_ key format.
     */
    protected function buildHeaders(): array
    {
        return [
            'apikey'        => $this->key,
            'Authorization' => "Bearer {$this->key}",
            'Content-Type'  => 'application/json',
        ];
    }

    /**
     * Fetch the latest single sensor reading from Supabase REST API.
     */
    public function getLatestSensorData(): array
    {
        if (!$this->isConfigured()) {
            return $this->getMockLatestData();
        }

        try {
            $endpoint = "{$this->url}/rest/v1/{$this->table}";
            $response = Http::timeout($this->timeout)
                ->withHeaders($this->buildHeaders())
                ->get($endpoint, [
                    'select' => '*',
                    'order'  => 'created_at.desc',
                    'limit'  => 1,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data) && isset($data[0])) {
                    // Real data from Supabase
                    $this->dataSource = 'supabase';
                    return $this->formatRowData($data[0]);
                }
                // Supabase is connected but table is empty — use mock with note
                Log::info('Supabase connected. Table sensor_temperature is empty, using mock data.');
                return $this->getMockLatestData();
            } else {
                Log::warning('Supabase REST API fetch latest error: ' . $response->body());
            }
        } catch (\Throwable $e) {
            Log::error('Supabase REST API Exception: ' . $e->getMessage());
        }

        return $this->getMockLatestData();
    }

    /**
     * Fetch sensor history (default 50 records) from Supabase REST API.
     */
    public function getSensorHistory(int $limit = 50): array
    {
        if (!$this->isConfigured()) {
            return $this->getMockHistoryData($limit);
        }

        try {
            $endpoint = "{$this->url}/rest/v1/{$this->table}";
            $response = Http::timeout($this->timeout)
                ->withHeaders($this->buildHeaders())
                ->get($endpoint, [
                    'select' => '*',
                    'order'  => 'created_at.desc',
                    'limit'  => $limit,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data) && count($data) > 0) {
                    // Real data rows from Supabase
                    return array_map(fn($row) => $this->formatRowData($row), $data);
                }
                // Supabase connected but table empty
                return $this->getMockHistoryData($limit);
            } else {
                Log::warning('Supabase REST API fetch history error: ' . $response->body());
            }
        } catch (\Throwable $e) {
            Log::error('Supabase REST API History Exception: ' . $e->getMessage());
        }

        return $this->getMockHistoryData($limit);
    }

    /**
     * Fetch paginated & filtered sensor history for the History view.
     */
    public function getPaginatedHistory(
        int $page = 1,
        int $perPage = 10,
        ?string $search = null,
        ?string $status = null,
        string $sortBy = 'created_at',
        string $sortOrder = 'desc'
    ): array {
        $allData = $this->getSensorHistory(100);

        // Filter by search query if specified
        if (!empty($search)) {
            $search = strtolower(trim($search));
            $allData = array_filter($allData, function ($item) use ($search) {
                return str_contains(strtolower($item['device_id']), $search)
                    || str_contains(strtolower((string)$item['temperature']), $search)
                    || str_contains(strtolower((string)$item['humidity']), $search)
                    || str_contains(strtolower($item['status']), $search)
                    || str_contains(strtolower($item['formatted_time']), $search);
            });
        }

        // Filter by status if specified
        if (!empty($status) && $status !== 'all') {
            $allData = array_filter($allData, function ($item) use ($status) {
                return strtolower($item['status']) === strtolower($status);
            });
        }

        // Sort data
        usort($allData, function ($a, $b) use ($sortBy, $sortOrder) {
            $valA = $a[$sortBy] ?? '';
            $valB = $b[$sortBy] ?? '';

            if ($sortOrder === 'asc') {
                return $valA <=> $valB;
            }
            return $valB <=> $valA;
        });

        $total = count($allData);
        $totalPages = (int) ceil($total / $perPage);
        $page = max(1, min($page, max(1, $totalPages)));
        $offset = ($page - 1) * $perPage;

        $pagedItems = array_slice(array_values($allData), $offset, $perPage);

        return [
            'data' => $pagedItems,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => $totalPages,
            'from' => $total > 0 ? $offset + 1 : 0,
            'to' => min($offset + $perPage, $total),
        ];
    }

    /**
     * Helper to insert new sensor data directly into Supabase table.
     */
    public function insertSensorData(string $deviceId, float $temperature, float $humidity, ?string $status = null): array
    {
        if (empty($status)) {
            $status = $this->determineStatus($temperature, $humidity);
        }

        $payload = [
            'device_id' => $deviceId,
            'temperature' => round($temperature, 1),
            'humidity' => round($humidity, 1),
            'status' => $status,
            'created_at' => now()->toIso8601String(),
        ];

        if (!$this->isConfigured()) {
            // Save to temporary session/cache store for mock persistence if needed
            $mockStore = session()->get('mock_sensor_data', []);
            array_unshift($mockStore, array_merge(['id' => rand(1000, 9999)], $payload));
            session()->put('mock_sensor_data', array_slice($mockStore, 0, 100));
            
            return [
                'success' => true,
                'message' => 'Simulated data saved successfully (Mock Mode)',
                'data' => $payload,
            ];
        }

        try {
            $endpoint = "{$this->url}/rest/v1/{$this->table}";
            $headers  = array_merge($this->buildHeaders(), ['Prefer' => 'return=representation']);
            $response = Http::timeout($this->timeout)
                ->withHeaders($headers)
                ->post($endpoint, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Sensor data inserted into Supabase',
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'message' => 'Supabase insert failed: ' . $response->body(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Supabase Exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Standardize row format and add computed attributes (formatted time, status badge type).
     */
    protected function formatRowData(array $row): array
    {
        $createdAt = isset($row['created_at']) ? Carbon::parse($row['created_at']) : now();
        $temp = isset($row['temperature']) ? (float)$row['temperature'] : 26.5;
        $hum = isset($row['humidity']) ? (float)$row['humidity'] : 82.0;
        $status = $row['status'] ?? $this->determineStatus($temp, $hum);

        return [
            'id' => $row['id'] ?? rand(100, 999),
            'device_id' => $row['device_id'] ?? 'ESP32-JAMUR-01',
            'temperature' => round($temp, 1),
            'humidity' => round($hum, 1),
            'status' => $status,
            'status_badge' => $this->getStatusBadgeClass($status),
            'created_at' => $createdAt->toIso8601String(),
            'formatted_time' => $createdAt->setTimezone('Asia/Jakarta')->format('d M Y H:i:s'),
            'relative_time' => $createdAt->diffForHumans(),
            'time_short' => $createdAt->setTimezone('Asia/Jakarta')->format('H:i:s'),
        ];
    }

    /**
     * Determine automated watering status based on temperature & humidity bounds.
     */
    public function determineStatus(float $temp, float $hum): string
    {
        if ($temp > 28.5 || $hum < 70.0) {
            return 'Menyiram';
        } elseif ($temp < 22.0) {
            return 'Suhu Dingin';
        } else {
            return 'Ideal';
        }
    }

    /**
     * Map status to Bootstrap color badge class.
     */
    public function getStatusBadgeClass(string $status): string
    {
        return match (strtolower($status)) {
            'menyiram' => 'bg-info text-dark',
            'ideal' => 'bg-success',
            'suhu tinggi', 'kering' => 'bg-warning text-dark',
            'bahaya', 'kritis' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    /**
     * Fallback mock data generator for latest sensor reading.
     */
    protected function getMockLatestData(): array
    {
        // Check session mock data first
        $sessionStore = session()->get('mock_sensor_data', []);
        if (!empty($sessionStore) && isset($sessionStore[0])) {
            return $this->formatRowData($sessionStore[0]);
        }

        // Generate dynamic realistic values that fluctuate naturally
        $second = (int)date('s');
        $baseTemp = 25.5 + (sin($second / 10) * 2.2);
        $baseHum = 82.0 - (cos($second / 10) * 5.0);

        return $this->formatRowData([
            'id' => 9999,
            'device_id' => 'ESP32-JAMUR-01',
            'temperature' => round($baseTemp, 1),
            'humidity' => round($baseHum, 1),
            'status' => $this->determineStatus($baseTemp, $baseHum),
            'created_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Fallback mock history data (last 50 items).
     */
    protected function getMockHistoryData(int $limit = 50): array
    {
        $sessionStore = session()->get('mock_sensor_data', []);
        if (count($sessionStore) >= $limit) {
            return array_map(fn($row) => $this->formatRowData($row), array_slice($sessionStore, 0, $limit));
        }

        $list = [];
        $now = now();

        for ($i = 0; $i < $limit; $i++) {
            $time = (clone $now)->subMinutes($i * 3);
            $seed = $i * 1.5;
            $temp = 25.0 + sin($seed) * 2.5 + (mt_rand(-5, 5) / 10);
            $hum = 80.0 + cos($seed) * 6.0 + (mt_rand(-10, 10) / 10);
            $status = $this->determineStatus($temp, $hum);

            $list[] = $this->formatRowData([
                'id' => 1000 + $i,
                'device_id' => 'ESP32-JAMUR-01',
                'temperature' => round($temp, 1),
                'humidity' => round($hum, 1),
                'status' => $status,
                'created_at' => $time->toIso8601String(),
            ]);
        }

        return $list;
    }
}
