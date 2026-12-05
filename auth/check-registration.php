<?php
require_once "../config/database.php";

header("Content-Type: application/json; charset=UTF-8");

$type = $_GET["type"] ?? "";
$value = trim($_GET["value"] ?? "");

if (!in_array($type, ["username", "email"]) || $value === "") {
    echo json_encode([
        "available" => false,
        "message" => "Data tidak valid."
    ]);
    exit;
}

try {
    if ($type === "username") {
        $sql = "SELECT id FROM users WHERE username = ? LIMIT 1";
    } else {
        $sql = "SELECT id FROM users WHERE email = ? LIMIT 1";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$value]);

    $exists = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "available" => !$exists,
        "message" => $exists
            ? ucfirst($type) . " sudah digunakan."
            : ucfirst($type) . " tersedia."
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "available" => false,
        "message" => "Gagal memeriksa data."
    ]);

    error_log("Cek registrasi CareerMap: " . $e->getMessage());
}
