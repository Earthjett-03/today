<?php
header("Content-Type: application/json; charset=UTF-8");
include 'db.php'; // เรียกใช้การเชื่อมต่อจาก db.php

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$data = json_decode(file_get_contents("php://input"), true);

switch($method) {
    case 'GET':
        $sql = $id ? "SELECT * FROM books WHERE id = $id" : "SELECT * FROM books";
        $result = $conn->query($sql);
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case 'POST':
        $sql = "INSERT INTO books (title, author, price) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssd", $data['title'], $data['author'], $data['price']);
        if ($stmt->execute()) echo json_encode(["message" => "บันทึกสำเร็จ"]);
        break;

    case 'PUT':
        $sql = "UPDATE books SET title=?, author=?, price=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdi", $data['title'], $data['author'], $data['price'], $id);
        if ($stmt->execute()) echo json_encode(["message" => "แก้ไขสำเร็จ"]);
        break;

    case 'DELETE':
        $sql = "DELETE FROM books WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) echo json_encode(["message" => "ลบสำเร็จ"]);
        break;
}
$conn->close();
?>