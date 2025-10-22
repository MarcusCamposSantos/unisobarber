<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/config.php";

$input = json_decode(file_get_contents("php://input"), true);
if (!$input) { http_response_code(400); echo json_encode(["error"=>"JSON inválido"]); exit; }
$name = trim($input["name"] ?? "");
$email = trim($input["email"] ?? "");
$phone = trim($input["phone"] ?? "");
$pass  = trim($input["password"] ?? "");

if (!$name || !$email || !$pass) { http_response_code(422); echo json_encode(["error"=>"Nome, e-mail e senha são obrigatórios."]); exit; }

$hash = password_hash($pass, PASSWORD_BCRYPT);

$stmt = $mysqli->prepare("INSERT INTO users(name, email, phone, password_hash) VALUES(?,?,?,?)");
$stmt->bind_param("ssss", $name, $email, $phone, $hash);
if ($stmt->execute()) {
  $_SESSION["user_id"] = $stmt->insert_id;
  echo json_encode(["ok"=>true, "user_id"=>$stmt->insert_id]);
} else {
  http_response_code(409);
  echo json_encode(["error"=>"E-mail já cadastrado."]);
}