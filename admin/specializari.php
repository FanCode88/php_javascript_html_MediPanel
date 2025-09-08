<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "../db.php";

$rez = $conn->query("SELECT * FROM specializari");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestiune Specializări</title>
    <link rel="stylesheet" href="specializari.css">
</head>

<body>
    <h2>Gestiune Specializări</h2>

    <form id="formAdaugaSpecializare">
        <div class="wrapper">
            <input type="text" name="nume" id="nume" placeholder="Nume specializare" required>
            <button class="adaugaSpecializare" type="submit">
                Adaugă
            </button>
        </div>
        <h2>Lista Specializărilor</h2>
        <ul id="listaSpecializari">
            <?php while ($row = $rez->fetch_assoc()): ?>
                <li data-id="<?php echo $row['id']; ?>">
                    <span class="nume"><?php echo htmlspecialchars($row['nume']); ?></span>
                    <div class="wrapper">
                        <button class="sterge">Șterge</button>
                        <button class="modifica">Modifică</button>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    </form>



    <a href="dashboard.php">Înapoi la Dashboard</a>

    <script src="specializari.js"></script>
</body>

</html>
