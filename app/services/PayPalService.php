<?php
/**
 * PayPal Service
 * Handles PayPal REST API v2 integration using cURL
 * Supports both Sandbox and Live environments
 */
namespace App\Services;

class PayPalService
{
    private string $clientId;
    private string $secret;
    private string $baseUrl;
    private ?string $accessToken = null;

    public function __construct()
    {
        $this->clientId = PAYPAL_CLIENT_ID;
        $this->secret = PAYPAL_SECRET;
        $this->baseUrl = PAYPAL_MODE === 'sandbox'
            ? 'https://api-m.sandbox.paypal.com'
            : 'https://api-m.paypal.com';
    }

    /**
     * Generate OAuth access token
     */
    private function getAccessToken(): string
    {
        if ($this->accessToken) {
            return $this->accessToken;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->baseUrl . '/v1/oauth2/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $this->clientId . ':' . $this->secret);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Accept-Language: en_US'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new \Exception('Failed to obtain PayPal access token. HTTP ' . $httpCode);
        }

        $data = json_decode($response, true);
        if (empty($data['access_token'])) {
            throw new \Exception('Invalid PayPal token response');
        }

        $this->accessToken = $data['access_token'];
        return $this->accessToken;
    }

    /**
     * Create a PayPal order
     */
    public function createOrder(float $amount, string $description, string $orderNumber, array $items = []): array
    {
        $purchaseUnit = [
            'reference_id' => $orderNumber,
            'description' => $description,
            'amount' => [
                'currency_code' => 'USD',
                'value' => number_format($amount, 2, '.', '')
            ]
        ];

        if (!empty($items)) {
            $purchaseUnit['items'] = [];
            $itemTotal = 0;
            foreach ($items as $item) {
                $unitAmount = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
                $purchaseUnit['items'][] = [
                    'name' => substr($item['name'], 0, 127),
                    'quantity' => (string) $item['quantity'],
                    'unit_amount' => [
                        'currency_code' => 'USD',
                        'value' => number_format($unitAmount, 2, '.', '')
                    ]
                ];
                $itemTotal += $unitAmount * $item['quantity'];
            }
            $purchaseUnit['amount']['breakdown'] = [
                'item_total' => [
                    'currency_code' => 'USD',
                    'value' => number_format($itemTotal, 2, '.', '')
                ]
            ];
        }

        $payload = [
            'intent' => 'CAPTURE',
            'purchase_units' => [$purchaseUnit],
            'application_context' => [
                'shipping_preference' => 'SET_PROVIDED_ADDRESS',
                'user_action' => 'PAY_NOW',
                'return_url' => APP_URL . '/public/index.php?page=checkout&action=success',
                'cancel_url' => APP_URL . '/public/index.php?page=cart'
            ]
        ];

        return $this->apiCall('/v2/checkout/orders', 'POST', $payload);
    }

    /**
     * Capture an approved PayPal order
     */
    public function captureOrder(string $orderId): array
    {
        return $this->apiCall('/v2/checkout/orders/' . $orderId . '/capture', 'POST', []);
    }

    /**
     * Get order details
     */
    public function getOrderDetails(string $orderId): array
    {
        return $this->apiCall('/v2/checkout/orders/' . $orderId, 'GET');
    }

    /**
     * Generic API call handler
     */
    private function apiCall(string $endpoint, string $method = 'GET', array $data = []): array
    {
        $token = $this->getAccessToken();
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method === 'PATCH') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \Exception('cURL Error: ' . $error);
        }

        $result = json_decode($response, true);

        if ($httpCode >= 400 || empty($result)) {
            throw new \Exception(
                'PayPal API Error (' . $httpCode . '): ' .
                ($result['message'] ?? $result['error_description'] ?? 'Unknown error')
            );
        }

        return $result;
    }
}
