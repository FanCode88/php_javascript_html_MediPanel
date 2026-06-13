<?php
header('Content-Type: application/json');

// Prevenim output-ul dublu sau erorile de sesiune deja pornită
$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    ob_start();
    require_once $admin_check_path;
    ob_end_clean();
}

include "../db.php";

if (isset($_POST['id']) && isset($_POST['nume']) && trim($_POST['nume']) !== '') {
    $id = intval($_POST['id']);
    $nume = trim($_POST['nume']);

    if ($id <= 0) {
        echo json_encode(["success" => false, "error" => "invalid_id"]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE specializari SET nume = ? WHERE id = ?");
    $stmt->bind_param("si", $nume, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "db_error"]);
    }
    $stmt->close();
} else {
    echo json_encode(["success" => false, "error" => "missing_data"]);
}

if (isset($conn)) {
    $conn->close();
}
?>
