<?php
header("Content-Type: application/json");

$userMsg = "ciao";

$data = [
    "model" => "google/gemma-2b-it",
    "messages" => [
        ["role" => "user", "content" => $userMsg]
    ]
];

$ch = curl_init("https://openrouter.ai/api/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer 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",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>