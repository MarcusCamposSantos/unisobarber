<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/config.php";
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if (!$id) { http_response_code(400); echo json_encode(["error"=>"ID inválido"]); exit; }
$stmt = $mysqli->prepare("DELETE FROM bookings WHERE id=?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) { echo json_encode(["ok"=>true]); }
else { http_response_code(500); echo json_encode(["error"=>"Falha ao excluir."]); }
