<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/config.php";

$input = json_decode(file_get_contents("php://input"), true);
if (!$input) { http_response_code(400); echo json_encode(["error"=>"JSON inválido"]); exit; }
$email = trim($input["email"] ?? "");
$pass  = trim($input["password"] ?? "");

if (!$email || !$pass) { http_response_code(422); echo json_encode(["error"=>"Informe e-mail e senha."]); exit; }

$stmt = $mysqli->prepare("SELECT id, name, email, phone, password_hash, photo_path FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
if (!$user || !password_verify($pass, $user["password_hash"])) {
  http_response_code(401);
  echo json_encode(["error"=>"Credenciais inválidas."]);
  exit;
}
$_SESSION["user_id"] = $user["id"];
echo json_encode(["ok"=>true, "user"=>["id"=>$user["id"],"name"=>$user["name"],"email"=>$user["email"],"phone"=>$user["phone"],"photo"=>$user["photo_path"]]]);