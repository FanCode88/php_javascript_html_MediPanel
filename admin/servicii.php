<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "../db.php";

$rez_specializari = $conn->query("SELECT * FROM specializari");
$rez_servicii = $conn->query("SELECT servicii.id, servicii.nume, servicii.descriere, specializari.nume AS specializare FROM servicii LEFT JOIN specializari ON servicii.id_specializare = specializari.id");
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Gestiune Servicii</title>
    <link rel="stylesheet" href="servicii.css">
</head>

<body>
    <h2>Gestiune Servicii</h2>

    <!-- Formular de adaugare -->
    <form id="formAdaugaServiciu" method="POST">
        <select name="id_specializare" required>
            <option value="">Selectează specializare</option>
            <?php while ($spec = $rez_specializari->fetch_assoc()): ?>
                <option value="<?php echo $spec['id']; ?>"><?php echo htmlspecialchars($spec['nume']); ?></option>
            <?php endwhile; ?>
        </select>
        <input type="text" name="nume" placeholder="Nume serviciu" required>
        <textarea name="descriere" placeholder="Descriere"></textarea>
        <button class="adauga" type="submit">Adaugă</button>
    </form>

    <!-- Lista serviciilor -->
    <h3>Servicii existente:</h3>
    <ul id="listaServicii">
        <?php while ($row = $rez_servicii->fetch_assoc()): ?>
            <li data-id="<?php echo $row['id']; ?>"
                data-specializare="<?php echo htmlspecialchars($row['specializare']); ?>">
                <div class="container">
                    <strong><?php echo htmlspecialchars($row['nume']); ?></strong>
                    <span>
                        <?php echo htmlspecialchars($row['specializare']); ?>
                    </span>
                </div>
                <i>
                    <?php echo htmlspecialchars($row['descriere']); ?>
                </i>
                <div class="wrapper">
                    <button class="sterge">Șterge</button>
                    <button class="modifica">Modifică</button>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>

    <a href="dashboard.php">Înapoi la Dashboard</a>

    <script src="servicii.js"></script>

</body>

</html>
