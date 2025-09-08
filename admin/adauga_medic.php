<?php
session_start();

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Nu ești autentificat!']);
    exit();
}

header('Content-Type: application/json');  // Important să setăm tipul răspunsului

include "../db.php";

if (isset($_POST['nume'], $_POST['specializare'], $_POST['descriere'])) {
    $nume = trim($_POST['nume']);
    $specializare = (int) $_POST['specializare'];  // forțăm să fie int
    $descriere = trim($_POST['descriere']);

    if ($specializare <= 0) {
        echo json_encode(['success' => false, 'message' => 'Specializare invalidă!']);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO medici (nume, id_specializare, descriere) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Eroare pregătire statement: ' . $conn->error]);
        exit();
    }

    $stmt->bind_param("sis", $nume, $specializare, $descriere);

    if ($stmt->execute()) {
        // Obține numele specializării din baza de date, folosind ID-ul trimis în POST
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
            'specializare' => htmlspecialchars($nume_specializare), // Numele specializării aici
            'descriere' => htmlspecialchars($descriere)
        ]);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Date incomplete!']);
}
?>
