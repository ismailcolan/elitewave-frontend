<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function track(Request $request)
    {
        $request->merge([
            'tracking_code' => $this->normalizeTrackingCode($request->input('tracking_code')),
        ]);

        $request->validate([
            'tracking_code' => 'required|string|size:12|regex:/^[0-9]+$/',
            'grn_no' => 'nullable|string|max:40',
            'verified_mobile' => ['nullable', 'regex:/^[0-9]{10}$/'],
        ]);

        $trackingCode = $request->input('tracking_code');
        $grnNo = trim((string) $request->input('grn_no', ''));
        $verifiedMobile = preg_replace('/\D+/', '', (string) $request->input('verified_mobile', ''));

        $payload = ['tracking_code' => $trackingCode];
        if ($grnNo !== '') {
            $payload['grn_no'] = $grnNo;
        }
        $data = json_encode($payload);

        $endpoint = config('tracking.endpoint');
        if (!is_string($endpoint) || $endpoint === '') {
            $endpoint = 'https://elitewave360.in/admin/track_consignment-api.php';
        }
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => (int) config('tracking.timeout', 30),
            CURLOPT_CONNECTTIMEOUT => (int) config('tracking.connect_timeout', 10),
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
   

        if ($curlError) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unable to connect to tracking service. Please try again later.',
            ], 500);
        }

        if ($httpCode === 200) {
            $result = json_decode($response, true);
            if (isset($result['status']) && $result['status'] === 'success' && isset($result['data'])) {
                if ($verifiedMobile !== '') {
                    $auth = $this->assertTrackingAuthorized($trackingCode, $verifiedMobile);
                    if (!$auth['ok']) {
                        return response()->json([
                            'status' => 'error',
                            'message' => $auth['message'],
                        ], $auth['status']);
                    }
                }
                if ($grnNo !== '') {
                    $returned = trim((string) ($result['data']['consignment_details']['grn_no'] ?? ''));
                    if (strcasecmp(preg_replace('/\s+/', '', $returned), preg_replace('/\s+/', '', $grnNo)) !== 0) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'I couldn\'t find a consignment with those details. Please check them and try again.',
                        ], 404);
                    }
                }
                $result['data'] = $this->mapCityNames($result['data']);
                try {
                    $rating = \App\Models\ShipmentRating::where('tracking_code', $trackingCode)->first();
                    $result['data']['saved_rating'] = $rating ? (int)$rating->rating : null;
                } catch (\Exception $e) {
                    $result['data']['saved_rating'] = null;
                }
            }
            return response()->json($result);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Tracking service error. Please try again later.',
        ], 500);
    }

    public function showTrackingPage(Request $request)
    {
        return view('pages.track-shipment');
    }

    public function saveRating(Request $request)
    {
        $request->merge([
            'tracking_code' => $this->normalizeTrackingCode($request->input('tracking_code')),
        ]);

        $request->validate([
            'tracking_code' => 'required|string|size:12|regex:/^[0-9]+$/',
            'rating' => 'required|integer|between:1,10',
        ]);

        $trackingCode = $request->input('tracking_code');
        $ratingVal = $request->input('rating');

        $rating = \App\Models\ShipmentRating::updateOrCreate(
            ['tracking_code' => $trackingCode],
            ['rating' => $ratingVal]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you for your rating!',
            'rating' => (int) $rating->rating
        ]);
    }

    private function normalizeTrackingCode($value): string
    {
        return preg_replace('/\D+/', '', (string) $value);
    }

    private function assertTrackingAuthorized(string $trackingCode, string $mobile): array
    {
        $endpoint = config('chat.track_auth_endpoint');
        if (!is_string($endpoint) || $endpoint === '') {
            return ['ok' => true, 'status' => 200, 'message' => ''];
        }

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'mobile' => $mobile,
                'tracking_code' => $trackingCode,
            ]),
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json',
                'X-Chat-Token: ' . config('chat.token'),
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);
        $raw = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode((string) $raw, true);
        if ($code < 200 || $code >= 300 || !is_array($decoded) || empty($decoded['ok'])) {
            return [
                'ok' => false,
                'status' => 502,
                'message' => 'Unable to verify shipment ownership. Please try again.',
            ];
        }
        if (empty($decoded['authorized'])) {
            return [
                'ok' => false,
                'status' => 403,
                'message' => 'This consignment does not match the verified mobile number.',
            ];
        }

        return ['ok' => true, 'status' => 200, 'message' => ''];
    }

    private function mapCityNames($data)
    {
        $ids = [];

        if (isset($data['consignment_details'])) {
            foreach (['origin','destination','current_location'] as $f) {
                if (!empty($data['consignment_details'][$f]) && is_numeric($data['consignment_details'][$f])) {
                    $ids[] = (int)$data['consignment_details'][$f];
                }
            }
        }

        if (isset($data['tracking_history'])) {
            foreach ($data['tracking_history'] as $event) {
                foreach (['origin','destination'] as $f) {
                    if (!empty($event[$f]) && is_numeric($event[$f])) {
                        $ids[] = (int)$event[$f];
                    }
                }
            }
        }
    

        $ids = array_unique($ids);
        if (empty($ids)) return $data;

        $cityMap = [];
        try {
            $rows = \Illuminate\Support\Facades\DB::connection('elitewave360web')
                        ->table('city')
                        ->whereIn('city_id', $ids)
                        ->get(['city_id', 'city_name']);
            foreach ($rows as $row) {
                $cityMap[(int)$row->city_id] = $row->city_name;
            }
        } catch (\Exception $e) {
            return $data;
        }

        if (isset($data['consignment_details'])) {
            foreach (['origin','destination','current_location'] as $f) {
                $val = $data['consignment_details'][$f] ?? null;
                if (is_numeric($val) && isset($cityMap[(int)$val])) {
                    $data['consignment_details'][$f] = $cityMap[(int)$val];
                }
            }
        }

        if (isset($data['tracking_history'])) {
            foreach ($data['tracking_history'] as &$event) {
                foreach (['origin','destination'] as $f) {
                    $val = $event[$f] ?? null;
                    if (is_numeric($val) && isset($cityMap[(int)$val])) {
                        $event[$f] = $cityMap[(int)$val];
                    }
                }
            }
        }

        return $data;
    }
}
