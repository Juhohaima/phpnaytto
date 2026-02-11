<?php
session_start();
require_once "config/db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = "Täytä kaikki kentät!";
    } elseif ($password !== $password_confirm) {
        $error = "Salasanat eivät täsmää!";
    } else {
        $sql_check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
        $result = mysqli_query($conn, $sql_check);

        if (mysqli_num_rows($result) > 0) {
            $error = "Käyttäjätunnus tai sähköposti on jo käytössä!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql_insert = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password_hash', 'user')";
            if (mysqli_query($conn, $sql_insert)) {
                $success = "Rekisteröityminen onnistui! Voit nyt kirjautua sisään.";
            } else {
                $error = "Tietokantavirhe: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Rekisteröidy</title>
    <?php include "includes/head.php"; ?>
</head>
<body>

<?php include "includes/navbar.php"; ?>

<main class="login-page register-page">

    <div class="login-card">
        <h1>Luo tili</h1>

        <?php if (!empty($error)): ?>
            <div class="info-box" style="border-color:#ff6b6b;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="info-box" style="border-color:#4caf50;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="post">
            <label for="username">Käyttäjätunnus</label>
            <input type="text" name="username" id="username" required>

            <label for="email">Sähköposti</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Salasana</label>
            <input type="password" name="password" id="password" required>

            <label for="password_confirm">Vahvista salasana</label>
            <input type="password" name="password_confirm" id="password_confirm" required>

            <button type="submit">Rekisteröidy</button>
        </form>

        <p class="login-footer-text">
            Onko sinulla jo tili?
            <a href="login.php">Kirjaudu sisään</a>
        </p>
    </div>

</main>


<?php include "includes/footer.php"; ?>
<script src="javascript.js"></script>
</body>
</html>
