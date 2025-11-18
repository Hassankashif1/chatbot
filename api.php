
<?php

if(isset($_GET['role']) && isset($_GET['prompt']) && isset($_GET['role'])!="" && isset($_GET['prompt'])!="") {


$apiKey = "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";

$url = "https://api.openai.com/v1/chat/completions";

$data = [
    "model" => "gpt-5-nano",
    "messages" => [
        [
            "role" => "system",
            "content" => $_GET['role']
        ],
        [
         "role" => "user",
            "content" => $_GET['prompt']
            ]
        ]
];

$payload = json_encode($data);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Output raw JSON response
header('Content-Type: application/json');
echo json_encode([
    "status" => $httpStatus,
    "response" => json_decode($response, true)
], JSON_PRETTY_PRINT);
 
}else {
  echo "something wrong";
}
?>