<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "test"; // ชื่อ DB ในรูปของคุณคือ test

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}
$conn->set_charset("utf8");
?>