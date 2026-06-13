<?php
session_start();

// Afișare erori pentru debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$eroare = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    require_once __DIR__ . "/../db.php";

    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    if (!empty($user) && !empty($pass)) {

        $stmt = $conn->prepare("SELECT username, parola FROM utilizatori WHERE username = ?");

        if ($stmt) {

            $stmt->bind_param("s", $user);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {

                $stmt->bind_result($dbUser, $dbPass);
                $stmt->fetch();

                if (password_verify($pass, $dbPass)) {

                    $_SESSION['admin'] = $dbUser;

                    header("Location: ../Dashboard/dashboard.php");
                    exit;
                }
            }

            $stmt->close();
        }

        $eroare = "Username sau parolă incorecte!";
    } else {
        $eroare = "Completează toate câmpurile!";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Autentificare Administrator</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="data:,">
</head>
<body>

    <h2>Autentificare Administrator</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Utilizator" required>
        <br><br>

        <input type="password" name="password" placeholder="Parolă" required>
        <br><br>

        <button type="submit">Login</button>
    </form>

    <?php if (!empty($eroare)): ?>
        <p class="error-message"><?php echo htmlspecialchars($eroare); ?></p>
    <?php endif; ?>

</body>
</html>
