<?php
// Forțăm browserul să știe că returnăm DOAR JSON
header('Content-Type: application/json');

// Prevenim output-ul dublu generat de admin_check.php
$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    ob_start();
    require_once $admin_check_path;
    ob_end_clean();
}

include "../db.php";

if (isset($_POST['nume']) && trim($_POST['nume']) !== '') {
    $nume = trim($_POST['nume']);

    $stmt = $conn->prepare("INSERT INTO specializari (nume) VALUES (?)");
    $stmt->bind_param("s", $nume);

    if ($stmt->execute()) {
        // Returnăm exact structura pe care o așteaptă scriptul tău JS: rezultat.id și rezultat.nume
        echo json_encode([
            'success' => true,
            'id' => $stmt->insert_id,
            'nume' => htmlspecialchars($nume)
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'db_error']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'empty_name']);
}

if (isset($conn)) {
    $conn->close();
}
?>
