<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/config.php";

if (!isset($_SESSION["user_id"])) { echo json_encode(null); exit; }
$id = $_SESSION["user_id"];
$stmt = $mysqli->prepare("SELECT id, name, email, phone, photo_path FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
echo json_encode($user ?: null);