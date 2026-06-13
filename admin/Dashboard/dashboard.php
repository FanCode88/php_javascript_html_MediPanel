<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../VerifyAdmin/admin_guard.php';
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Panou Administrare</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="icon" href="data:,">
</head>
<body>

<div class="container">
    <h1>Bine ai venit, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h1>

    <p>Gestionarea specializărilor, serviciilor și echipei medicale</p>

    <ul>
        <li><a href="../Specializari/specializari.php">Gestiune Specializări</a></li>
        <li><a href="../Servicii/servicii.php">Gestiune Servicii</a></li>
        <li><a href="../Medici/medici.php">Gestiune Medici</a></li>
    </ul>

    <a href="../Logout/logout.php" class="btnLogout">Logout</a>
</div>

</body>
</html>
