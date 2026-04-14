<?php

namespace App\Service;

use GuzzleHttp\Client;

class MobipaidService
{
    private $apiUrl;
    private $apiKey;
    private $client;
    private $templateId;

    public function __construct(string $apiUrl, string $apiKey, string $templateId)
    {
        $this->apiUrl = $apiUrl;
        $this->apiKey = $apiKey;
        $this->templateId = $templateId;
        $this->client = new Client();
    }


    public function createPayment(string $bookingRef, int $amount, string $email, string $currency, string $paymentType)
    {
        $params = [
                    "request_methods" => ["EMAIL"],
                    "reference_number" => $bookingRef,
                    "email" => $email,
                    "mobile_number" => '',
                    "customer_first_name" => "Client",
                    "customer_last_name" => "Test",
                    "currency" => $currency,
                    "fixed_amount" => true,
                    "amount" => $amount,
                    "payment_methods" => [],
                    "payment_type"=> $paymentType,
        ];
        if (!empty($this->templateId)) {
            $params["template_id"] = $this->templateId;
        }

        try{
            $response = $this->client->post($this->apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer '.$this->apiKey,
                    'Content-Type' => 'application/json'
                ],
                'json' => $params
            ]);
            $data = json_decode($response->getBody(), true);
            return [
                'full_response' => $data,

            ];

        } catch (\Exception $e) {
            return null;
        }

    }
}
