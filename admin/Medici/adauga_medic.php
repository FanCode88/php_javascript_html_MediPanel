<?php
header('Content-Type: application/json');

$admin_check_path = __DIR__ . '/../VerifyAdmin/admin_check.php';
if (file_exists($admin_check_path)) {
    ob_start();
    require_once $admin_check_path;
    ob_end_clean();
}

include "../db.php";

if (isset($_POST['nume'], $_POST['specializare'], $_POST['descriere'])) {
    $nume = trim($_POST['nume']);
    $specializare = (int) $_POST['specializare'];
    $descriere = trim($_POST['descriere']);

    if (empty($nume) || $specializare <= 0) {
        echo json_encode(['success' => false, 'message' => 'Date incomplete sau invalide!']);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO medici (nume, id_specializare, descriere) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Eroare statement: ' . $conn->error]);
        exit();
    }

    $stmt->bind_param("sis", $nume, $specializare, $descriere);

    if ($stmt->execute()) {
        $rez_spec = $conn->prepare("SELECT nume FROM specializari WHERE id = ?");
        $rez_spec->bind_param("i", $specializare);
        $rez_spec->execute();
        $rez_spec->bind_result($nume_specializare);
        $rez_spec->fetch();
        $rez_spec->close();

        echo json_encode([
            'success' => true,
            'id' => $stmt->insert_id,
            'nume' => htmlspecialchars($nume),
            'id_specializare' => $specializare,
            'specializare' => htmlspecialchars($nume_specializare ?? 'Nespecificat'),
            'descriere' => htmlspecialchars($descriere)
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Eroare la salvare în baza de date.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Date incomplete!']);
}

if (isset($conn)) { $conn->close(); }
?>
