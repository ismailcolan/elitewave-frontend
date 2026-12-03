<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VehicleCatalogController extends Controller
{
    public function catalogData(string $scope = 'road'): array
    {
        return $this->fetchCatalog($scope);
    }

    public function roadPage()
    {
        $catalog = $this->fetchCatalog('road');

        return view('pages.road-transport', [
            'vehicles' => $catalog['vehicles'] ?? [],
            'roadMode' => $catalog['road_mode'] ?? ['id' => 0, 'name' => 'Road Transport'],
            'bodyTypeLabels' => $catalog['filter_options']['body_types'] ?? [],
        ]);
    }

    public function railPage()
    {
        $catalog = $this->fetchCatalog('rail');

        return view('pages.rail-transport', [
            'services' => $catalog['vehicles'] ?? [],
            'railMode' => $catalog['rail_mode'] ?? ['id' => 0, 'name' => 'Rail Transport'],
        ]);
    }

    public function airPage()
    {
        $catalog = $this->fetchCatalog('air');

        return view('pages.air-transport', [
            'services' => $catalog['vehicles'] ?? [],
            'airMode' => $catalog['air_mode'] ?? ['id' => 0, 'name' => 'Air Transport'],
        ]);
    }

    public function catalog(Request $request)
    {
        $scope = strtolower(trim((string) $request->query('scope', 'road')));
        if (!in_array($scope, ['road', 'rail', 'air'], true)) {
            $scope = 'road';
        }

        $data = $this->fetchCatalog($scope);
        if (empty($data['ok'])) {
            return response()->json([
                'status' => 'error',
                'message' => $data['message'] ?? 'Catalog unavailable.',
            ], 502);
        }

        return response()->json([
            'status' => 'success',
            'scope' => $scope,
            'vehicles' => $data['vehicles'] ?? [],
            'featured' => $data['featured'] ?? [],
            'road_mode' => $data['road_mode'] ?? null,
            'rail_mode' => $data['rail_mode'] ?? null,
            'air_mode' => $data['air_mode'] ?? null,
            'filter_options' => $data['filter_options'] ?? [],
        ]);
    }

    public function suggest(Request $request)
    {
        $data = $request->validate([
            'weight_kg' => 'nullable|numeric|min:0',
            'package_length' => 'nullable|numeric|min:0',
            'package_width' => 'nullable|numeric|min:0',
            'package_height' => 'nullable|numeric|min:0',
            'package_dim_uom' => 'nullable|string|max:10',
            'origin_pin' => 'nullable|string|max:10',
            'destination_pin' => 'nullable|string|max:10',
        ]);

        $payload = array_merge(['action' => 'suggest'], $data);
        $result = $this->callPhp(config('chat.vehicle_catalog_endpoint'), $payload);

        if (!$result['ok'] || empty($result['body']['ok'])) {
            return response()->json([
                'status' => 'error',
                'message' => $result['body']['message'] ?? $result['message'] ?? 'Suggestion failed.',
            ], 502);
        }

        return response()->json([
            'status' => 'success',
            'suggestions' => $result['body']['suggestions'] ?? [],
            'count' => (int) ($result['body']['count'] ?? 0),
        ]);
    }

    private function fetchCatalog(string $scope): array
    {
        $endpoint = config('chat.vehicle_catalog_endpoint');
        $joiner = str_contains($endpoint, '?') ? '&' : '?';
        $result = $this->callPhp($endpoint . $joiner . 'scope=' . rawurlencode($scope), null);

        if (!$result['ok'] || empty($result['body']['ok'])) {
            return [
                'ok' => false,
                'message' => $result['body']['message'] ?? $result['message'] ?? 'Unavailable',
                'vehicles' => [],
            ];
        }

        $body = $result['body'];

        return [
            'ok' => true,
            'vehicles' => $body['vehicles'] ?? [],
            'featured' => $body['featured'] ?? [],
            'road_mode' => $body['road_mode'] ?? null,
            'rail_mode' => $body['rail_mode'] ?? null,
            'air_mode' => $body['air_mode'] ?? null,
            'filter_options' => $body['filter_options'] ?? [],
        ];
    }

    private function callPhp(string $endpoint, ?array $body = null): array
    {
        $ch = curl_init($endpoint);
        if ($ch === false) {
            return ['ok' => false, 'message' => 'Could not reach catalog service.', 'body' => []];
        }

        $headers = [
            'Accept: application/json',
            'X-Chat-Token: ' . config('chat.token'),
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            $headers[] = 'Content-Type: application/json';
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            return ['ok' => false, 'message' => $err ?: 'Network error.', 'body' => [], 'status' => 0];
        }

        $decoded = json_decode($raw, true);

        return [
            'ok' => $status >= 200 && $status < 300,
            'status' => $status,
            'message' => is_array($decoded) ? ($decoded['message'] ?? '') : 'Invalid response.',
            'body' => is_array($decoded) ? $decoded : [],
        ];
    }
}