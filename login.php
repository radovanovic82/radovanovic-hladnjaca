<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];

            header("Location: pomocnik.php");
            exit();

        } else {
            $message = "Pogrešna lozinka!";
        }

    } else {
        $message = "Korisnik ne postoji!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prijava</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="container">

    <div class="form-box">

        <div class="logo">
            <h1>❄️ Radovanović Company</h1>
            <p>Prijava na korisnički nalog</p>
        </div>

        <h2>Prijava</h2>

        <?php if($message != ""): ?>
            <div class="error">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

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
                Prijavi se
            </button>

        </form>

        <div class="link">
            Nemate nalog?
            <a href="register.php">
                Registrujte se
            </a>
        </div>

    </div>

</div>

</body>
</html>