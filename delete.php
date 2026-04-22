<?php
$target_id = 1; // ID ที่ต้องการลบ

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "http://localhost/project/api.php?id=$target_id",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'DELETE',
));
$response = curl_exec($curl);
$status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

if ($status_code == 204) {
    echo "ลบข้อมูลสำเร็จ (No Content ตามมาตรฐาน)";
} else {
    echo "เกิดข้อผิดพลาด: " . $response;
}
?>