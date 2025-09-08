<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false]);
    exit();
}
include "../db.php"; //conectare la baza de date

// Verificăm dacă au fost trimise doar numele și descrierea
if (isset($_POST['id'], $_POST['nume'], $_POST['descriere'])) { ////Verifică dacă toate cele trei câmpuri necesare (id, nume, descriere) au fost trimise prin metoda POST.
    $id = intval($_POST['id']);
    $nume = $_POST['nume'];
    $descriere = $_POST['descriere'];

    // Modificăm specializarea
    $stmt = $conn->prepare("UPDATE medici SET nume = ?, descriere = ? WHERE id = ?"); //Pregătește un statement SQL care actualizează numele și descrierea unui medic
    $stmt->bind_param("ssi", $nume, $descriere, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]); //Dacă actualizarea s-a executat cu succes, trimite un răspuns JSON cu success
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing fields']);
}
?>
