<?php
session_start();
include "../db.php";

if (isset($_POST['id']) && isset($_POST['nume'])) {
    $id = intval($_POST['id']);
    $nume = $_POST['nume'];

    $stmt = $conn->prepare("UPDATE specializari SET nume = ? WHERE id = ?");
    $stmt->bind_param("si", $nume, $id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
}
?>
