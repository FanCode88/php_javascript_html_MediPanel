<?php
header('Content-Type: application/json');

// Curățăm orice text rezidual aruncat de scriptul de verificare admin
$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    ob_start();
    require_once $admin_check_path;
    ob_end_clean();
}

include "../db.php";

if (isset($_POST['id_specializare'], $_POST['nume'])) {
    $id_specializare = intval($_POST['id_specializare']);
    $nume = trim($_POST['nume']);
    $descriere = trim($_POST['descriere'] ?? '');

    if ($id_specializare <= 0 || empty($nume)) {
        echo json_encode(['success' => false, 'error' => 'Date invalide']);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO servicii (id_specializare, nume, descriere) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_specializare, $nume, $descriere);

    if ($stmt->execute()) {
        // Obținem numele specializării pentru a-l afișa dinamic în listă
        $specStmt = $conn->prepare("SELECT nume FROM specializari WHERE id = ?");
        $specStmt->bind_param("i", $id_specializare);
        $specStmt->execute();
        $specResult = $specStmt->get_result()->fetch_assoc();
        $specStmt->close();

        echo json_encode([
            'success' => true,
            'id' => $stmt->insert_id,
            'nume' => htmlspecialchars($nume),
            'descriere' => htmlspecialchars($descriere),
            'specializare' => htmlspecialchars($specResult['nume'] ?? 'Nespecificat')
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Eroare bază de date']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Date lipsă']);
}

if (isset($conn)) { $conn->close(); }
?>
