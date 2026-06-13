<?php
header('Content-Type: application/json');

$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    ob_start();
    require_once $admin_check_path;
    ob_end_clean();
}

include "../db.php";

if (isset($_POST['id'], $_POST['nume'], $_POST['descriere'])) {
    $id = intval($_POST['id']);
    $nume = trim($_POST['nume']);
    $descriere = trim($_POST['descriere']);

    if ($id <= 0 || empty($nume)) {
        echo json_encode(['success' => false, 'message' => 'Date invalide!']);
        exit();
    }

    $stmt = $conn->prepare("UPDATE medici SET nume = ?, descriere = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nume, $descriere, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Câmpuri lipsă']);
}

if (isset($conn)) { $conn->close(); }
?>
