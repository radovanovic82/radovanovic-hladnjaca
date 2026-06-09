<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$korisnik_id = $_SESSION['user_id'];

$vrsta_voca = $_POST['voce'];
$kolicina = $_POST['kolicina'];
$cena_kg = $_POST['cena_kg'];
$ukupna_cena = $_POST['ukupna_cena'];

$stmt = $conn->prepare("
INSERT INTO unosi
(korisnik_id, vrsta_voca, kolicina, cena_kg, ukupna_cena)
VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isddd",
    $korisnik_id,
    $vrsta_voca,
    $kolicina,
    $cena_kg,
    $ukupna_cena
);

$stmt->execute();

header("Location: pomocnik.php");
exit();

?>