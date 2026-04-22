<?php
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'http://localhost/project/api.php', // แก้ path ให้ตรง
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'GET',
));
$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
echo "<h2>รายการธุรกรรม</h2>";
foreach ($data as $row) {
    echo "ID: {$row['id']} | {$row['title']} | จำนวน: {$row['amount']} | ประเภท: {$row['type']}<br>";
}
?>