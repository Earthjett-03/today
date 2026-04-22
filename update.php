<?php
// 1. ข้อมูลใหม่ที่ต้องการบันทึก
$target_id = 2; // ระบุ ID ที่มีจริงในฐานข้อมูล
$data = json_encode([
    "title" => "PHP Advanced API",
    "author" => "Jetpat W.",
    "price" => 599.00
]);

$curl = curl_init();

curl_setopt_array($curl, array(
  // ต้องมี ?id= ต่อท้าย URL
  CURLOPT_URL => "http://localhost/project/api.php?id=" . $target_id, 
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'PUT',
  CURLOPT_POSTFIELDS => $data,
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
    echo "cURL Error #:" . $err;
} else {
    echo "การตอบกลับ: " . $response;
}
?>