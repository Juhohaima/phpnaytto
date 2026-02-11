<?php
session_start();
require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Täytä kaikki kentät!";
    } else {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                header("Location: index.php");
                exit;
            } else {
                $error = "Väärä salasana!";
            }
        } else {
            $error = "Käyttäjää ei löytynyt!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Kirjaudu sisään</title>
      <?php include "includes/head.php"; ?>
</head>
<body>

<?php include "includes/navbar.php"; ?>

<main class="login-page">

    <div class="login-card">
        <h1>Kirjaudu sisään</h1>

        <?php if ($error): ?>
            <div class="info-box" style="border-color:#ff6b6b;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <label for="email">Sähköposti</label>
            <input type="email" name="email" id="email" placeholder="syötä sähköpostiosoite..." required>

            <label for="password">Salasana</label>
            <input type="password" name="password" id="password" placeholder="syötä salasana..." required>

            <button type="submit">Kirjaudu</button>
        </form>

        <p class="login-footer-text">
            Ei vielä tiliä?
            <a href="register.php">Rekisteröidy</a>
        </p>
    </div>

</main>


<?php include "includes/footer.php"; ?>
<script src="javascript.js"></script>
</body>
</html>
