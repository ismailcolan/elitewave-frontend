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
        ]);

        $trackingCode = $request->input('tracking_code');

        $data = json_encode(['tracking_code' => $trackingCode]);

        // $ch = curl_init('https://elitewave360.in/php/api/public/track_consignment.php');
    $ch = curl_init('https://elitewave360.in/web/track_consignment-api.php');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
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
