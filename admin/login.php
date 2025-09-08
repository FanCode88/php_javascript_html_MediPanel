<?php
session_start();

// Afișare erori pentru debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "../db.php";

    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // Pregătește interogarea
    $stmt = $conn->prepare("SELECT username, parola FROM utilizatori WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($dbUser, $dbPass);
        $stmt->fetch();

        // Verifică parola folosind password_verify
        if (password_verify($pass, $dbPass)) {
            $_SESSION['admin'] = $dbUser;
            header("Location: dashboard.php");
            exit();
        }
    }

    $eroare = "Username sau parolă incorecte!";
}
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Autentificare Administrator</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <h2>Autentificare Administrator</h2>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Utilizator" required><br><br>
        <input type="password" name="password" placeholder="Parolă" required><br><br>
        <button type="submit">Login</button>
    </form>

    <?php if (isset($eroare))
        echo "<p style='color:red;'>$eroare</p>"; ?>
</body>

</html>
