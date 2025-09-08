<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false]);
    exit();
}
include "../db.php";

if (isset($_POST['nume'])) {
    $nume = $_POST['nume'];

    $stmt = $conn->prepare("INSERT INTO specializari (nume) VALUES (?)");
    $stmt->bind_param("s", $nume);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'id' => $stmt->insert_id,
            'nume' => htmlspecialchars($nume)
        ]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>
