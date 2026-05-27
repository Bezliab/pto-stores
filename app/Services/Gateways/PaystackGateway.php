<?php

namespace App\Services\Gateways;

use Illuminate\Support\Facades\Http;

class PaystackGateway
{
    private string $secretKey;
    private string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key');
    }

    public function initialize(array $payload): array
    {
        $response = Http::withToken($this->secretKey)
            ->post("{$this->baseUrl}/transaction/initialize", $payload);

        throw_unless($response->successful(), \Exception::class, 'Paystack initialization failed.');

        $data = $response->json('data');
        return [
            'reference'    => $data['reference'],
            'access_code'  => $data['access_code'],
            'authorization_url' => $data['authorization_url'],
        ];
    }

    public function verify(string $reference): array
    {
        $response = Http::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transaction/verify/{$reference}");

        throw_unless($response->successful(), \Exception::class, 'Payment verification failed.');

        return $response->json('data');
    }
}
