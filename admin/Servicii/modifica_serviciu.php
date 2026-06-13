<?php
header('Content-Type: application/json');

$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    ob_start();
    require_once $admin_check_path;
    ob_end_clean();
}

include "../db.php";

if (!isset($_POST['id'], $_POST['nume'], $_POST['descriere'])) {
    echo json_encode(['success' => false, 'error' => 'Date lipsă']);
    exit();
}

$id = intval($_POST['id']);
$nume = trim($_POST['nume']);
$descriere = trim($_POST['descriere']);

if ($id <= 0 || empty($nume)) {
    echo json_encode(['success' => false, 'error' => 'Date invalide']);
    exit();
}

$stmt = $conn->prepare("UPDATE servicii SET nume = ?, descriere = ? WHERE id = ?");
$stmt->bind_param("ssi", $nume, $descriere, $id);
$success = $stmt->execute();
$stmt->close();

if ($success) {
    $query = $conn->prepare("SELECT s.nume AS nume_serviciu, s.descriere, sp.nume AS specializare
                             FROM servicii s
                             LEFT JOIN specializari sp ON s.id_specializare = sp.id
                             WHERE s.id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $row = $query->get_result()->fetch_assoc();
    $query->close();

    echo json_encode([
        'success' => true,
        'id' => $id,
        'nume' => htmlspecialchars($row['nume_serviciu']),
        'descriere' => htmlspecialchars($row['descriere']),
        'specializare' => htmlspecialchars($row['specializare'] ?? 'Nespecificat')
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Eroare la actualizare']);
}

if (isset($conn)) { $conn->close(); }
?>
