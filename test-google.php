<?php

$url = 'https://oauth2.googleapis.com';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_NOBODY => true,
]);

$result = curl_exec($ch);

echo "HTTP Status: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "cURL Error: " . (curl_error($ch) ?: 'Tidak ada error') . PHP_EOL;

curl_close($ch);
