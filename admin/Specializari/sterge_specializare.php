<?php
header('Content-Type: application/json');

// Verifică dacă există admin_check.php
$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    // Folosim ob_start() ca să "înghițim" orice text/JSON pe care admin_check.php încearcă să îl afișeze din greșeală
    ob_start();
    require_once $admin_check_path;
    ob_end_clean(); // Ștergem ce a afișat el, păstrăm doar logica de verificare și rulăm mai departe
} else {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['admin'])) {
        echo json_encode(['success' => false, 'error' => 'no_session']);
        exit();
    }
}

include "../db.php"; // Conectare la baza de date

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Verificare ID valid
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'invalid_id']);
        exit();
    }

    try {
        // Închide auto-commit-ul pentru a te asigura că toate ștergerile funcționează ca o singură entitate
        $conn->begin_transaction();

        // 1. Șterge medicii
        $deleteMedici = $conn->prepare("DELETE FROM medici WHERE id_specializare = ?");
        $deleteMedici->bind_param("i", $id);
        $deleteMedici->execute();
        $deleteMedici->close();

        // 2. Șterge serviciile
        $deleteServicii = $conn->prepare("DELETE FROM servicii WHERE id_specializare = ?");
        $deleteServicii->bind_param("i", $id);
        $deleteServicii->execute();
        $deleteServicii->close();

        // 3. Șterge specializarea
        $stmt = $conn->prepare("DELETE FROM specializari WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $conn->commit(); // Salvează modificările în baza de date
            echo json_encode(['success' => true]);
        } else {
            $conn->rollback();
            echo json_encode(['success' => false, 'error' => 'not_found']);
        }

        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        if (isset($conn)) { $conn->rollback(); } // Anulează tot dacă pică ceva
        echo json_encode([
            'success' => false,
            'error' => 'db_error',
            'message' => 'Eroare: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'no_id']);
}

if (isset($conn)) {
    $conn->close();
}
?>
