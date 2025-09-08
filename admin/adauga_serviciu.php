<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false]);
    exit();
}
include "../db.php";

if (isset($_POST['id_specializare'], $_POST['nume'])) {
    $id_specializare = $_POST['id_specializare'];
    $nume = $_POST['nume'];
    $descriere = $_POST['descriere'];

    $stmt = $conn->prepare("INSERT INTO servicii (id_specializare, nume, descriere) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_specializare, $nume, $descriere);
    if ($stmt->execute()) {
        // Luăm specializarea pentru răspuns
        $specStmt = $conn->prepare("SELECT nume FROM specializari WHERE id = ?");
        $specStmt->bind_param("i", $id_specializare);
        $specStmt->execute();
        $specResult = $specStmt->get_result()->fetch_assoc();

        echo json_encode([
            'success' => true,
            'id' => $stmt->insert_id,
            'nume' => htmlspecialchars($nume),
            'descriere' => htmlspecialchars($descriere),
            'specializare' => htmlspecialchars($specResult['nume'])
        ]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>
