<?php

namespace App\Http\Controllers;

use App\Models\ChatSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ChatController extends Controller
{
    public function customerLookup(Request $request)
    {
        $mobile = preg_replace('/\D+/', '', (string) $request->query('mobile', ''));
        if (!preg_match('/^\d{10}$/', $mobile)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Enter a valid 10-digit mobile number.',
            ], 422);
        }

        $endpoint = config('chat.customer_endpoint') . '?mobile=' . rawurlencode($mobile);
        $result = $this->callPhp($endpoint, null);

        if (!$result['ok']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
            ], $result['status'] >= 400 ? $result['status'] : 502);
        }

        $body = $result['body'];
        if (empty($body['found'])) {
            return response()->json([
                'status' => 'success',
                'found' => false,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'found' => true,
            'client_id' => (int) ($body['client_id'] ?? 0),
            'party_name' => (string) ($body['party_name'] ?? ''),
            'contact_person' => (string) ($body['contact_person'] ?? ''),
            'email' => (string) ($body['email'] ?? ''),
        ]);
    }

    public function quoteOptions(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $result = $this->callPhp(config('chat.lookup_endpoint'), null, $query);

        if (!$result['ok']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
            ], $result['status'] >= 400 ? $result['status'] : 502);
        }

        return response()->json([
            'status' => 'success',
            'modes' => $result['body']['modes'] ?? [],
            'delivery_days' => $result['body']['delivery_days'] ?? [],
            'cities' => $result['body']['cities'] ?? [],
        ]);
    }

    public function quote(Request $request)
    {
        $days = [
            'same_day', 'next_day', '1_day', '1_2_days', '2_3_days', '3_4_days',
            '4_5_days', '5_6_days', '6_7_days', '7_8_days', '8_9_days', '9_10_days',
        ];

        $data = $request->validate([
            'client_token' => 'required|string|max:64',
            'quote_type' => 'required|in:door_to_door,consignee_consignor_all_modes,consignor_multi_destination',
            'customer_mode' => 'nullable|in:new,existing',
            'party_id' => 'nullable|integer|min:0',
            'party_name' => 'required|string|max:255',
            'attn_name' => 'required|string|max:150',
            'party_email' => 'required|email:filter|max:120',
            'party_mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'origin_city_id' => 'nullable|integer|min:1',
            'destination_city_id' => 'nullable|integer|min:1',
            'destination_name' => 'nullable|string|max:255',
            'mode_id' => 'nullable|integer|min:1',
            'freight' => 'nullable|numeric|min:0',
            'rows' => 'nullable|array|max:8',
            'rows.*.mode_id' => 'nullable|integer|min:1',
            'rows.*.origin_city_id' => 'nullable|integer|min:1',
            'rows.*.destination_city_id' => 'nullable|integer|min:1',
            'rows.*.delivery_days' => ['nullable', 'string', Rule::in($days)],
            'rows.*.freight' => 'nullable|numeric|min:0',
            'rows.*.tempo' => 'nullable|numeric|min:0',
        ]);

        $existing = ChatSubmission::where('client_token', $data['client_token'])->first();
        if ($existing && $existing->status === 'success' && $existing->type === 'quote') {
            return response()->json($existing->result);
        }

        $customerMode = $data['customer_mode'] ?? 'new';
        $partyId = (int) ($data['party_id'] ?? 0);
        if ($customerMode === 'existing') {
            if ($partyId <= 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Please select a valid existing customer.',
                ], 422);
            }
        } else {
            $customerMode = 'new';
            $partyId = 0;
        }
        $data['customer_mode'] = $customerMode;
        $data['party_id'] = $partyId;

        $type = $data['quote_type'];
        if ($type === 'door_to_door') {
            foreach (['origin_city_id', 'destination_city_id', 'destination_name', 'mode_id', 'freight'] as $field) {
                if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'A required quotation field is missing.',
                    ], 422);
                }
            }
            if ((float) $data['freight'] <= 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Enter a freight amount greater than zero.',
                ], 422);
            }
        } elseif ($type === 'consignee_consignor_all_modes') {
            if (empty($data['destination_name']) || empty($data['rows'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Add the consignee and at least one mode.',
                ], 422);
            }
            $charged = false;
            foreach ($data['rows'] as $row) {
                if (empty($row['mode_id']) || empty($row['delivery_days']) || !isset($row['freight']) || $row['freight'] === '' || !isset($row['tempo']) || $row['tempo'] === '') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Each mode needs delivery days, freight, and pickup and delivery charges.',
                    ], 422);
                }
                if ((float) $row['freight'] + (float) $row['tempo'] > 0) {
                    $charged = true;
                }
            }
            if (!$charged) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Enter freight charges for at least one mode of transport.',
                ], 422);
            }
        } else {
            if (empty($data['rows'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Add at least one destination.',
                ], 422);
            }
            foreach ($data['rows'] as $row) {
                foreach (['origin_city_id', 'destination_city_id', 'mode_id', 'delivery_days'] as $field) {
                    if (empty($row[$field])) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Each destination needs an origin, a destination, a mode, and delivery days.',
                        ], 422);
                    }
                }
                if (!isset($row['freight']) || $row['freight'] === '' || !isset($row['tempo']) || $row['tempo'] === '') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Each destination needs freight and pickup and delivery charges.',
                    ], 422);
                }
            }
        }

        $result = $this->callPhp(config('chat.quote_endpoint'), $data);
        if (!$result['ok'] || empty($result['body']['ok'])) {
            $message = $result['body']['message'] ?? $result['message'];
            $this->storeSubmission($data['client_token'], 'quote', 'failed', [
                'status' => 'error',
                'message' => $message,
            ]);
            return response()->json([
                'status' => 'error',
                'message' => $message,
            ], 422);
        }

        $body = [
            'status' => 'success',
            'quote_no' => $result['body']['quote_no'] ?? '',
            'quotation_id' => $result['body']['quotation_id'] ?? 0,
            'message' => 'Thanks. We’ve received your quote request.',
        ];
        $this->storeSubmission($data['client_token'], 'quote', 'success', $body);

        return response()->json($body);
    }

    public function logQa(Request $request)
    {
        $data = $request->validate([
            'session_token' => 'required|string|max:64',
            'visitor_name' => 'nullable|string|max:150',
            'visitor_mobile' => ['nullable', 'regex:/^[0-9]{10}$/'],
            'customer_mode' => 'nullable|in:new,existing',
            'client_id' => 'nullable|integer|min:0',
            'question' => 'nullable|string|max:5000',
            'answer' => 'nullable|string|max:10000',
            'channel' => 'nullable|in:auto,support',
            'follow_up' => 'nullable|in:yes,no',
            'delivery_status' => 'nullable|in:logged,emailed,failed',
        ]);

        $payload = array_filter([
            'session_token' => $data['session_token'],
            'visitor_name' => $data['visitor_name'] ?? '',
            'visitor_mobile' => $data['visitor_mobile'] ?? '',
            'customer_mode' => $data['customer_mode'] ?? 'new',
            'client_id' => (int) ($data['client_id'] ?? 0),
            'question' => $data['question'] ?? '',
            'answer' => $data['answer'] ?? null,
            'channel' => $data['channel'] ?? 'auto',
            'follow_up' => $data['follow_up'] ?? '',
            'delivery_status' => $data['delivery_status'] ?? '',
        ], static fn ($value) => $value !== null);

        if (isset($data['follow_up']) && $data['follow_up'] !== '' && empty($data['question'])) {
            unset($payload['question']);
        }
        if (isset($data['delivery_status']) && $data['delivery_status'] !== '' && empty($data['question']) && empty($data['follow_up'])) {
            unset($payload['question']);
        }

        $result = $this->callPhp(config('chat.qa_log_endpoint'), $payload);
        if (!$result['ok'] || empty($result['body']['ok'])) {
            $message = $result['body']['message'] ?? $result['message'];

            return response()->json([
                'status' => 'error',
                'message' => $message,
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'log_id' => (int) ($result['body']['log_id'] ?? 0),
        ]);
    }

    public function enquiry(Request $request)
    {
        $data = $request->validate([
            'client_token' => 'required|string|max:64',
            'name' => 'required|string|max:150',
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'question' => 'required|string|max:5000',
            'customer_mode' => 'nullable|in:new,existing',
            'client_id' => 'nullable|integer|min:0',
        ]);

        $existing = ChatSubmission::where('client_token', $data['client_token'])->first();
        if ($existing && $existing->status === 'success' && $existing->type === 'enquiry') {
            return response()->json($existing->result);
        }

        try {
            Mail::raw(
                "New chatbot question\n\n" .
                "Name: {$data['name']}\n" .
                "Mobile: {$data['mobile']}\n\n" .
                "Question:\n{$data['question']}",
                function ($mail) use ($data) {
                    $mail->to(config('chat.support_email'))
                        ->subject('Chatbot question from ' . $data['name']);
                }
            );
        } catch (\Exception $e) {
            $this->persistQaLog($data, 'failed', 'Could not send email to support.');

            return response()->json([
                'status' => 'error',
                'message' => 'Your question could not be sent. Please try again.',
            ], 500);
        }

        $this->persistQaLog($data, 'emailed', 'Forwarded to support team.');

        $body = [
            'status' => 'success',
            'message' => 'Question sent.',
        ];
        $this->storeSubmission($data['client_token'], 'enquiry', 'success', $body);

        return response()->json($body);
    }

    public function trackVerify(Request $request)
    {
        $mobile = preg_replace('/\D+/', '', (string) $request->input('mobile', ''));
        if (!preg_match('/^\d{10}$/', $mobile)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Enter a valid 10-digit mobile number.',
            ], 422);
        }

        $result = $this->callPhp(config('chat.track_auth_endpoint'), ['mobile' => $mobile]);
        if (!$result['ok']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
            ], $result['status'] >= 400 ? $result['status'] : 502);
        }

        return response()->json([
            'status' => 'success',
            'verified' => !empty($result['body']['verified']),
            'message' => (string) ($result['body']['message'] ?? ''),
        ]);
    }

    public function quoteRequest(Request $request)
    {
        $data = $request->validate([
            'client_token' => 'required|string|max:64',
            'email' => 'required|email:filter|max:120',
            'contact_mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'gst_no' => [
                'nullable',
                'string',
                'max:15',
                function ($attribute, $value, $fail) {
                    $gst = strtoupper(trim((string) $value));
                    if ($gst === '') {
                        return;
                    }
                    if (!preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $gst)) {
                        $fail('Enter a valid GST number.');
                    }
                },
            ],
            'company_name' => 'nullable|string|max:255',
            'origin_city_id' => 'nullable|integer|min:0',
            'origin_text' => 'nullable|string|max:255',
            'destination_city_id' => 'nullable|integer|min:0',
            'destination_text' => 'nullable|string|max:255',
            'transhipment_type' => 'required|in:single_location,multiple_location',
            'locations' => 'nullable|array|max:12',
            'locations.*.city_id' => 'required_with:locations|integer|min:1',
            'locations.*.label' => 'required_with:locations|string|max:255',
            'mode_id' => 'required|integer|min:1',
            'mode_label' => 'required|string|max:120',
            'weight' => 'required|numeric|min:0.001',
            'vehicle_type_code' => 'nullable|string|max:20',
            'vehicle_type_name' => 'nullable|string|max:200',
            'origin_pin' => 'nullable|string|max:10',
            'destination_pin' => 'nullable|string|max:10',
            'package_length' => 'nullable|numeric|min:0',
            'package_width' => 'nullable|numeric|min:0',
            'package_height' => 'nullable|numeric|min:0',
            'package_dim_uom' => 'nullable|string|max:10',
            'transport_kind' => 'nullable|string|max:20',
            'catalog_slug' => 'nullable|string|max:80',
        ]);

        $originPin = preg_replace('/\D+/', '', (string) ($data['origin_pin'] ?? ''));
        $destPin = preg_replace('/\D+/', '', (string) ($data['destination_pin'] ?? ''));
        $hasPins = strlen($originPin) === 6 && strlen($destPin) === 6;
        if ($hasPins) {
            $data['origin_pin'] = $originPin;
            $data['destination_pin'] = $destPin;
            if (empty($data['origin_text'])) {
                $data['origin_text'] = 'PIN ' . $originPin;
            }
            if (empty($data['destination_text'])) {
                $data['destination_text'] = 'PIN ' . $destPin;
            }
            $data['origin_city_id'] = (int) ($data['origin_city_id'] ?? 0);
            $data['destination_city_id'] = (int) ($data['destination_city_id'] ?? 0);
        } else {
            unset($data['origin_pin'], $data['destination_pin']);
            $request->validate([
                'origin_city_id' => 'required|integer|min:1',
                'origin_text' => 'required|string|max:255',
                'destination_city_id' => 'required|integer|min:1',
                'destination_text' => 'required|string|max:255',
            ]);
            $data = array_merge($data, $request->only([
                'origin_city_id', 'origin_text', 'destination_city_id', 'destination_text',
            ]));
        }

        $existing = ChatSubmission::where('client_token', $data['client_token'])->first();
        if ($existing && $existing->status === 'success' && $existing->type === 'quote_request') {
            return response()->json($existing->result);
        }

        $result = $this->callPhp(config('chat.quote_request_endpoint'), $data);
        if (!$result['ok'] || empty($result['body']['ok'])) {
            $message = $result['body']['message'] ?? $result['message'];

            return response()->json([
                'status' => 'error',
                'message' => $message,
            ], 422);
        }

        $body = [
            'status' => 'success',
            'request_no' => $result['body']['request_no'] ?? '',
            'request_id' => (int) ($result['body']['request_id'] ?? 0),
            'message' => 'Your quote request has been submitted successfully.',
        ];
        $this->storeSubmission($data['client_token'], 'quote_request', 'success', $body);

        return response()->json($body);
    }

    private function persistQaLog(array $data, string $deliveryStatus, string $answerNote): void
    {
        $this->callPhp(config('chat.qa_log_endpoint'), [
            'session_token' => $data['client_token'],
            'visitor_name' => $data['name'],
            'visitor_mobile' => $data['mobile'],
            'customer_mode' => $data['customer_mode'] ?? 'new',
            'client_id' => (int) ($data['client_id'] ?? 0),
            'question' => $data['question'],
            'channel' => 'support',
            'delivery_status' => $deliveryStatus,
            'answer' => $answerNote,
        ]);
    }

    private function storeSubmission(string $token, string $type, string $status, array $result): void
    {
        ChatSubmission::updateOrCreate(
            ['client_token' => $token],
            ['type' => $type, 'status' => $status, 'result' => $result]
        );
    }

    private function callPhp(string $endpoint, ?array $body = null, string $query = ''): array
    {
        if ($query !== '') {
            $endpoint .= (str_contains($endpoint, '?') ? '&' : '?') . 'q=' . rawurlencode($query);
        }

        $ch = curl_init($endpoint);
        $headers = [
            'Accept: application/json',
            'X-Chat-Token: ' . config('chat.token'),
        ];
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 40,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER => $headers,
        ];
        if ($body !== null) {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($body);
            $headers[] = 'Content-Type: application/json';
            $options[CURLOPT_HTTPHEADER] = $headers;
        }
        curl_setopt_array($ch, $options);
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['ok' => false, 'status' => 502, 'message' => 'The quotation service is unavailable right now.', 'body' => []];
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return ['ok' => false, 'status' => 502, 'message' => 'The quotation service returned an unexpected response.', 'body' => []];
        }

        return [
            'ok' => $status >= 200 && $status < 300 && (!array_key_exists('ok', $decoded) || $decoded['ok']),
            'status' => $status,
            'message' => $decoded['message'] ?? 'Request failed.',
            'body' => $decoded,
        ];
    }
}
