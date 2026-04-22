<?php
$data = json_encode([
    "title" => "ซื้ออุปกรณ์การเรียน",
    "amount" => 150.50,
    "type" => "expense" // หรือ income
]);

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'http://localhost/project/api.php',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => $data,
  CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));
$response = curl_exec($curl);
curl_close($curl);
echo "Result: " . $response;
?>