<?php

namespace App\Libraries;

class Waha
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = 'https://zhyow3706-05a4.sg-2.podo.top';
        $this->apiKey  = 'a758fd55a235c4baacf6b6895ec0c59f0a1164fdeefbbcea';
    }

    public function sendText($phone, $message)
{
    $payload = [
        'session' => 'default',
        'chatId'  => $phone . '@c.us',
        'text'    => $message
    ];

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $this->baseUrl . '/api/sendText',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'X-Api-Key: ' . $this->apiKey
        ],
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    $response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    die(curl_error($ch));
}

curl_close($ch);

return [
    'http_code' => $httpCode,
    'response'  => $response
];
}
}