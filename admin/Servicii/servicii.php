<?php
session_start();
// Oprim buffer-ul pentru siguranță și aici
$admin_guard_path = __DIR__ . '/../VerifyAdmin/admin_guard.php';
if (file_exists($admin_guard_path)) {
    require_once $admin_guard_path;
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
    <link rel="icon" href="data:,">
</head>
<body>
    <h2>Gestiune Servicii</h2>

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

    <h3>Servicii existente:</h3>
    <ul id="listaServicii">
        <?php while ($row = $rez_servicii->fetch_assoc()): ?>
            <li data-id="<?php echo $row['id']; ?>"
                data-specializare="<?php echo htmlspecialchars($row['specializare'] ?? 'Nespecificat'); ?>">
                <div class="container-info">
                    <strong><?php echo htmlspecialchars($row['nume']); ?></strong>
                    <span class="specializare-tag"><?php echo htmlspecialchars($row['specializare'] ?? 'Nespecificat'); ?></span>
                </div>
                <i class="descriere-text"><?php echo htmlspecialchars($row['descriere']); ?></i>
                <div class="wrapper">
                    <button class="sterge">Șterge</button>
                    <button class="modifica">Modifică</button>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>

    <a href="../Dashboard/dashboard.php">Înapoi la Dashboard</a>

    <script src="servicii.js"></script>
</body>
</html>
