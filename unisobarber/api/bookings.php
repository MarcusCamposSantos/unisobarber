<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/config.php";
$sql = "SELECT id, service, barber, DATE_FORMAT(date,'%Y-%m-%d') AS date, DATE_FORMAT(time,'%H:%i') AS time, name, phone, created_at FROM bookings ORDER BY date, time";
$res = $mysqli->query($sql);
$data = $res->fetch_all(MYSQLI_ASSOC);
echo json_encode($data);
