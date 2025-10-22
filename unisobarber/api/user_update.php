<?php
require __DIR__ . "/config.php";

if (!isset($_SESSION["user_id"])) { http_response_code(401); echo "Não autorizado"; exit; }
$id = $_SESSION["user_id"];

$name = trim($_POST["name"] ?? "");
$phone = trim($_POST["phone"] ?? "");

$photo_path = null;
if (!empty($_FILES["photo"]["name"])) {
  $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
  $safeExt = preg_replace('/[^a-zA-Z0-9]/', '', $ext);
  if ($safeExt === "") $safeExt = "png";
  $filename = "user_" . $id . "_" . time() . "." . $safeExt;
  $dest = __DIR__ . "/../assets/uploads/" . $filename;
  if (move_uploaded_file($_FILES["photo"]["tmp_name"], $dest)) {
    $photo_path = "assets/uploads/" . $filename;
  }
}

$sql = "UPDATE users SET name=?, phone=?";
$params = [$name, $phone];
$types = "ss";
if ($photo_path) { $sql .= ", photo_path=?"; $params[] = $photo_path; $types .= "s"; }
$sql .= " WHERE id=?";
$params[] = $id; $types .= "i";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

header("Location: /unisobarber/perfil.php?ok=1");