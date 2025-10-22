<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/config.php";
$input = json_decode(file_get_contents("php://input"), true);
if (!$input) { http_response_code(400); echo json_encode(["error"=>"JSON inválido"]); exit; }

$service = trim($input["service"] ?? "");
$barber  = trim($input["barber"] ?? "");
$date    = trim($input["date"] ?? "");
$time    = trim($input["time"] ?? "");
$name    = trim($input["name"] ?? "");
$phone   = trim($input["phone"] ?? "");

if (!$service || !$barber || !$date || !$time || !$name || !$phone) {
  http_response_code(422);
  echo json_encode(["error"=>"Campos obrigatórios faltando."]);
  exit;
}

// checa conflito
$chk = $mysqli->prepare("SELECT id FROM bookings WHERE barber=? AND date=? AND time=? LIMIT 1");
$chk->bind_param("sss", $barber, $date, $time);
$chk->execute(); $chk->store_result();
if ($chk->num_rows > 0) { http_response_code(409); echo json_encode(["error"=>"Esse horário já está reservado para esse barbeiro."]); exit; }

$stmt = $mysqli->prepare("INSERT INTO bookings(service, barber, date, time, name, phone) VALUES(?,?,?,?,?,?)");
$stmt->bind_param("ssssss", $service, $barber, $date, $time, $name, $phone);
if ($stmt->execute()) { echo json_encode(["ok"=>true, "id"=>$stmt->insert_id]); }
else { http_response_code(500); echo json_encode(["error"=>"Falha ao salvar agendamento."]); }
