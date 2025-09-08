<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    //Verifică dacă utilizatorul este logat ca admin.
    echo json_encode(['success' => false, 'error' => 'Neautorizat']);
    exit();
}

include "../db.php";

if (isset($_GET['delete'])) {
    //Verifică dacă a fost trimis un parametru GET numit delete
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM servicii WHERE id = ?");
    $stmt->bind_param("i", $id);
    // Pregătește o interogare SQL de tip DELETE care va șterge un rând din tabela servicii

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Eroare la ștergere']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'ID lipsă']);
}
?>
