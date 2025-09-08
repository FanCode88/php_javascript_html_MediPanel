<?php
// Setează antetul răspunsului HTTP pentru a specifica că răspunsul va fi în format JSON
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'error' => 'no_session']);
    exit();
}

include "../db.php";

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    try {
        // 1. Șterge medicii care folosesc această specializare
        $deleteMedici = $conn->prepare("DELETE FROM medici WHERE id_specializare = ?");
        $deleteMedici->bind_param("i", $id);
        $deleteMedici->execute();

        // 2. Șterge serviciile asociate
        $deleteServicii = $conn->prepare("DELETE FROM servicii WHERE id_specializare = ?");
        $deleteServicii->bind_param("i", $id);
        $deleteServicii->execute();

        // 3. Șterge specializarea
        $stmt = $conn->prepare("DELETE FROM specializari WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        echo json_encode(['success' => true]);
    } catch (mysqli_sql_exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'db',
            'message' => 'Eroare la ștergere: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'no_id']);
}

?>
