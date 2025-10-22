<?php
header("Content-Type: application/json; charset=utf-8");
$OPEN_HOURS = ["start"=>9, "end"=>19, "step"=>30];
$CLOSED_DAYS = [0]; // domingo
$HOLIDAYS = []; // exemplo: ["2025-12-25"]
$BARBER_OFF = [
  "Marcus Campos"  => ["diasDaSemana"=>[2], "datas"=>[]], // terça
  "Daniel Ramos"  => ["diasDaSemana"=>[3], "datas"=>[]], // quarta
  "Eduardo Belucci" => ["diasDaSemana"=>[1], "datas"=>[]], // segunda
];
require __DIR__ . "/config.php";

$date = $_GET["date"] ?? "";
$barber = $_GET["barber"] ?? "";
if (!$date || !$barber) { echo json_encode([]); exit; }

$dow = (int) date("w", strtotime($date));
if (in_array($dow, $CLOSED_DAYS) || in_array($date, $HOLIDAYS)) { echo json_encode([]); exit; }

$off = $BARBER_OFF[$barber] ?? ["diasDaSemana"=>[], "datas"=>[]];
if (in_array($dow, $off["diasDaSemana"]) || in_array($date, $off["datas"])) { echo json_encode([]); exit; }

function timesForDay($cfg){
  $out = [];
  for($h=$cfg["start"]; $h<$cfg["end"]; $h++){
    for($m=0; $m<60; $m+=$cfg["step"]){
      $out[] = sprintf("%02d:%02d", $h, $m);
    }
  }
  return $out;
}

$occupied = [];
$stmt = $mysqli->prepare("SELECT DATE_FORMAT(time,'%H:%i') as t FROM bookings WHERE date=? AND barber=?");
$stmt->bind_param("ss", $date, $barber);
$stmt->execute(); $res = $stmt->get_result();
while($row = $res->fetch_assoc()) { $occupied[] = $row["t"]; }

$all = timesForDay($OPEN_HOURS);
$available = array_values(array_diff($all, $occupied));
echo json_encode($available);
