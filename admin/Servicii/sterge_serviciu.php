<?php
header('Content-Type: application/json');

$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    ob_start();
    require_once $admin_check_path;
    ob_end_clean();
}

include "../db.php";

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM servicii WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Eroare SQL']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'ID lipsă']);
}

if (isset($conn)) { $conn->close(); }
?>
