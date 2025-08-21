<?php
const API_BASE = 'http://localhost:8000/api';

function api_request($method, $endpoint, $data = null) {
    $url = rtrim(API_BASE, '/') . '/' . ltrim($endpoint, '/');

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));

    $headers = ['Content-Type: application/json'];

    if ($data !== null) {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        $headers[] = 'Content-Length: ' . strlen($json);
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);
        throw new Exception('Erro na requisição: ' . $error);
    }

    curl_close($ch);

    return [
        'status' => $httpCode,
        'json' => json_decode($response, true)
    ];
}
