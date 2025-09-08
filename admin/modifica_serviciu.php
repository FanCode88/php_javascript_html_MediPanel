<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'error' => 'Neautentificat']);
    exit();
}

include "../db.php";

// Verifică dacă datele necesare au fost trimise
if (!isset($_POST['id'], $_POST['nume'], $_POST['descriere'])) {
    echo json_encode(['success' => false, 'error' => 'Date lipsă']);
    exit();
}

$id = $_POST['id'];
$nume = trim($_POST['nume']);
$descriere = trim($_POST['descriere']);

// Actualizează în baza de date
$stmt = $conn->prepare("UPDATE servicii SET nume = ?, descriere = ? WHERE id = ?");
$stmt->bind_param("ssi", $nume, $descriere, $id);
$success = $stmt->execute();

if ($success) {
    // Opțional: obține și specializarea actualizată
    $query = $conn->prepare("SELECT s.nume AS nume_serviciu, s.descriere, sp.nume AS specializare
                             FROM servicii s
                             LEFT JOIN specializari sp ON s.id_specializare = sp.id
                             WHERE s.id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $rez = $query->get_result();
    $row = $rez->fetch_assoc();

    echo json_encode([
        'success' => true,
        'id' => $id,
        'nume' => $row['nume_serviciu'],
        'descriere' => $row['descriere'],
        'specializare' => $row['specializare']
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Eroare la actualizare']);
}
