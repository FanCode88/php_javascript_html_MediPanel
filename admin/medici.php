<?php
session_start();
// Verifică dacă exista o sesiune admin activă
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "../db.php"; //conectare la baza de date


//Selectează câmpuri din tabelu
$rez_medici = $conn->query("
    SELECT medici.id, medici.nume, medici.descriere, medici.id_specializare, specializari.nume AS specializare
    FROM medici
    LEFT JOIN specializari ON medici.id_specializare = specializari.id
");
//Folosește LEFT JOIN cu tabela specializari, pentru a adăuga numele specializării (specializari.nume) asociate fiecărui medic.
?>



<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Gestiune Medici</title>
    <link rel="stylesheet" href="medici.css">
</head>

<body>
    <h2>Gestiune Medici</h2>

    <!-- Formular pentru adăugare medic -->
    <form id="formAdaugaMedic">
        <select name="specializare" id="specializare" required>
            <option value="">Selectează specializare</option>
            <?php
            $rez_specializari = $conn->query("SELECT id, nume FROM specializari");
            while ($row = $rez_specializari->fetch_assoc()):
                ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['nume']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="text" name="nume" id="nume" placeholder="Nume medic" required>

        <textarea name="descriere" id="descriere" placeholder="Descriere"></textarea>
        <button class="addMedic" type="submit">Adaugă</button>
    </form>


    <h3>Medici existenți:</h3>
    <ul id="listaMedici">
        <?php while ($row = $rez_medici->fetch_assoc()): ?>
            <li data-id="<?php echo $row['id']; ?>">
                <div class="info">
                    <strong class="nume"><?php echo htmlspecialchars($row['nume']); ?></strong>
                    <span class="specializare" data-id="<?php echo $row['id_specializare']; ?>">
                        <?php echo htmlspecialchars($row['specializare']); ?>
                    </span>
                </div>
                <span class="descriere"><?php echo htmlspecialchars($row['descriere']); ?></span>
                <div class="wrapper">
                    <button class="sterge">Șterge</button>
                    <button class="modifica">Modifică</button>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>


    <a href="dashboard.php">Înapoi la Dashboard</a>

    <script src="medici.js"></script>
</body>

</html>
