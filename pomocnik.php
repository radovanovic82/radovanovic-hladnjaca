<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM unosi
        WHERE korisnik_id = ?
        ORDER BY datum DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$rezultat = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="sr">
<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Pomoćnik</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="pomocnik.css">



</head>

<body>

<nav class="navbar">

<div class="logo">
❄️ Radovanović Company
</div>

<ul class="nav-links">

<li><a href="index.html">Početna</a></li>

<li>
<a href="pomocnik.php"
class="active">
Pomoćnik
</a>
</li>

<li>
<a href="logout.php"
class="btn-login">
Odjava
</a>
</li>

</ul>

</nav>

<section class="pomocnik">

<h2>Pomoćnik</h2>

<div class="form-box">

<form action="sacuvaj_unos.php"
      method="POST">

<label>Vrsta voća</label>

<select name="voce"
        id="voce"
        onchange="izracunaj()">

<option value="Malina">
Malina
</option>

<option value="Kupina">
Kupina
</option>

<option value="Borovnica">
Borovnica
</option>

<option value="Šljiva">
Šljiva
</option>

<option value="Jagoda">
Jagoda
</option>

<option value="Jabuka">
Jabuka
</option>

</select>

<label>Količina (kg)</label>

<input type="number"
       id="kg"
       name="kolicina"
       oninput="izracunaj()"
       required>

<label>Ukupna cena</label>

<input type="text"
       id="ukupno"
       readonly>

<input type="hidden"
       name="cena_kg"
       id="cena_kg">

<input type="hidden"
       name="ukupna_cena"
       id="ukupna_cena">

<button type="submit">
Sačuvaj
</button>

</form>

</div>

<h2>Moji unosi</h2>

<table>

<tr>

<th>Datum</th>

<th>Voće</th>

<th>Količina</th>

<th>Cena/kg</th>

<th>Ukupno</th>

</tr>

<?php while($red = $rezultat->fetch_assoc()) { ?>

<tr>

<td>
<?= $red['datum']; ?>
</td>

<td>
<?= $red['vrsta_voca']; ?>
</td>

<td>
<?= $red['kolicina']; ?> kg
</td>

<td>
<?= $red['cena_kg']; ?> RSD
</td>

<td>
<?= $red['ukupna_cena']; ?> RSD
</td>

</tr>

<?php } ?>

</table>

</section>

<script>

function izracunaj(){

       const cene = {
              "Malina": 500,
              "Kupina": 300,
              "Borovnica": 700,
              "Šljiva": 70,
              "Jagoda": 500,
              "Jabuka": 40
       }

    let select =
    document.getElementById("voce");

    let cena = cene[select.value]

    let voce =
    select.options[
    select.selectedIndex
    ].text;

    let kg =
    Number(
    document.getElementById(
    "kg").value);

    let ukupno =
    cena * kg;

    document.getElementById(
    "ukupno"
    ).value =
    ukupno + " RSD";

    document.getElementById(
    "ukupna_cena"
    ).value =
    ukupno;

    document.getElementById(
    "cena_kg"
    ).value =
    cena;

}

</script>

</body>
</html>