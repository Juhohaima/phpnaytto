<?php
session_start();
require_once "config/db.php";

// Jos ei ole kirjautunut, ohjataan login-sivulle
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Haetaan käyttäjän tiedot
$sql_user = "SELECT username, email, profile_image FROM users WHERE id='$user_id'";
$result_user = mysqli_query($conn, $sql_user);
$user = mysqli_fetch_assoc($result_user);

// Oletusviesti tyhjä
$info = "";

// Tarkistetaan, onko käyttäjä rekisteröitynyt tapahtumaan
$sql_reg = "SELECT * FROM registrations WHERE user_id='$user_id'";
$result_reg = mysqli_query($conn, $sql_reg);
$is_registered = mysqli_num_rows($result_reg) > 0;

// Käsitellään POST-pyynnöt
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Profiilikuvan lataus
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != "") {
        $file = $_FILES['profile_image'];
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $info = "Vain kuvatiedostot (jpg, jpeg, png, gif) ovat sallittuja.";
        } elseif ($file['size'] > 2*1024*1024) {
            $info = "Tiedosto on liian suuri (max 2MB).";
        } else {
            $newName = "profile_" . $user_id . "." . $ext;
            $destination = "images/" . $newName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                mysqli_query($conn, "UPDATE users SET profile_image='$newName' WHERE id='$user_id'");
                $user['profile_image'] = $newName;
                $info = "Profiilikuva päivitetty!";
            } else {
                $info = "Tiedoston lataus epäonnistui.";
            }
        }
    }

    // Käyttäjätunnuksen ja sähköpostin päivitys
    if (isset($_POST['update_profile'])) {
        $new_username = mysqli_real_escape_string($conn, $_POST['username']);
        $new_email = mysqli_real_escape_string($conn, $_POST['email']);

        // Tarkistetaan ettei käyttäjätunnus tai sähköposti ole jo käytössä
        $check_user = mysqli_query($conn, "SELECT id FROM users WHERE username='$new_username' AND id!='$user_id'");
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email='$new_email' AND id!='$user_id'");

        if (mysqli_num_rows($check_user) > 0) {
            $info = "Käyttäjätunnus on jo käytössä.";
        } elseif (mysqli_num_rows($check_email) > 0) {
            $info = "Sähköposti on jo käytössä.";
        } else {
            mysqli_query($conn, "UPDATE users SET username='$new_username', email='$new_email' WHERE id='$user_id'");
            $user['username'] = $new_username;
            $user['email'] = $new_email;
            $info = "Profiilitiedot päivitetty!";
        }
    }

    // Ilmoittaudu tapahtumaan
    if (isset($_POST['register']) && !$is_registered) {
        mysqli_query($conn, "INSERT INTO registrations (user_id) VALUES ('$user_id')");
        mysqli_query($conn, "UPDATE users SET attending=1 WHERE id='$user_id'");
        $is_registered = true;
        $info = "Olet ilmoittautunut tapahtumaan!";
    }

    // Peruuta ilmoittautuminen
    if (isset($_POST['cancel']) && $is_registered) {
        mysqli_query($conn, "DELETE FROM registrations WHERE user_id='$user_id'");
        mysqli_query($conn, "UPDATE users SET attending=0 WHERE id='$user_id'");
        $is_registered = false;
        $info = "Ilmoittautuminen peruttu.";
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Profiili</title>
    <?php include "includes/head.php"; ?>
</head>
<body>

<?php include "includes/navbar.php"; ?>

<main class="container">
    <h1 style="text-align:center; margin-top:40px;">Profiili</h1>

    <?php if ($info): ?>
        <div class="info-box"><?php echo $info; ?></div>
    <?php endif; ?>

    <!-- Profiilitiedot ja päivitys -->
    <form method="post" enctype="multipart/form-data" style="max-width:400px; margin:20px auto; padding:20px; background-color:#1f1f1f; border-radius:8px; text-align:center;">
        <img src="images/<?php echo $user['profile_image']; ?>" alt="Profiilikuva" style="width:120px; height:120px; border-radius:50%; object-fit:cover; margin-bottom:15px;">

        <p><strong>Käyttäjätunnus:</strong></p>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required style="width:90%; margin-bottom:10px;">

        <p><strong>Sähköposti:</strong></p>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required style="width:90%; margin-bottom:10px;">

        <p><strong>Profiilikuva:</strong></p>
        <input type="file" name="profile_image">

        <button type="submit" name="update_profile" style="margin-top:10px;">Päivitä profiili</button>
    </form>

    <!-- Tapahtuma-ilmoittautuminen -->
    <form method="post" style="max-width:400px; margin:20px auto; padding:20px; background-color:#1f1f1f; border-radius:8px; text-align:center;">
        <h2>Tapahtuma</h2>

        <?php if ($is_registered): ?>
            <p>Olet ilmoittautunut tapahtumaan!</p>
            <button type="submit" name="cancel">Peruuta ilmoittautuminen</button>
        <?php else: ?>
            <p>Et ole vielä ilmoittautunut tapahtumaan.</p>
            <button type="submit" name="register">Ilmoittaudu tapahtumaan</button>
        <?php endif; ?>
    </form>
</main>

<?php include "includes/footer.php"; ?>
<script src="javascript.js"></script>
</body>
</html>
