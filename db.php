<?php
$servername = "localhost";
$username   = "root";    // pe XAMPP Mac, root fără parolă implicit
$password   = "";        // parola goală
$dbname     = "clinica";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexiune eșuată: " . $conn->connect_error);
}
?>
