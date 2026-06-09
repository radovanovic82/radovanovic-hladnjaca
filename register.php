<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ime = trim($_POST['ime']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "Korisnik sa ovim emailom već postoji!";
    } else {

        $stmt = $conn->prepare("INSERT INTO users (ime, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $ime, $email, $password);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $message = "Greška pri registraciji!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registracija</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="container">

    <div class="form-box">

        <div class="logo">
            <h1>❄️ Radovanović Company</h1>
            <p>Kreirajte nalog</p>
        </div>

        <h2>Registracija</h2>

        <?php if($message != ""): ?>
            <div class="error">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Ime i prezime</label>

                <input type="text"
                       name="ime"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>

                <input type="email"
                       name="email"
                       required>
            </div>

            <div class="form-group">
                <label>Lozinka</label>

                <input type="password"
                       name="password"
                       required>
            </div>

            <button class="btn">
                Registruj se
            </button>

        </form>

        <div class="link">
            Već imate nalog?
            <a href="login.php">
                Prijavite se
            </a>
        </div>

    </div>

</div>

</body>
</html>