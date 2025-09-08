<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Panou Administrare</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <div class="container">
        <h1>Bine ai venit, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h1>
        <p>Gestionarea specializarilor, serviciilor si echipa medicala!</p>

        <ul>
            <li><a href="specializari.php">Gestiune Specializări</a></li>
            <li><a href="servicii.php">Gestiune Servicii</a></li>
            <li><a href="medici.php">Gestiune Medici</a></li>
        </ul>

     <a href="logout.php" class="btnLogout">Logout</a>

    </div>
</body>

</html>
