<?php
session_start();
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "unisobarber";

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(["error" => "Erro de conexão ao MySQL: ".$mysqli->connect_error]);
    exit;
}
$mysqli->set_charset("utf8mb4");
?>