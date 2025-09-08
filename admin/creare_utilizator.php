<!-- <?php
include "../db.php";

// Setează username-ul și parola dorită
$username = "admin";
$parola_necriptata = "parola123";

// Criptăm parola
$parola_hash = password_hash($parola_necriptata, PASSWORD_DEFAULT);

// Inserăm în baza de date
$stmt = $conn->prepare("INSERT INTO utilizatori (username, parola) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $parola_hash);

if ($stmt->execute()) {
    echo "Utilizatorul a fost adăugat cu succes!";
} else {
    echo "Eroare: " . $stmt->error;
}
?> -->
