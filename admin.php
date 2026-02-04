<?php
session_start();
require_once "config/db.php";

// Tarkistetaan että käyttäjä on admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Muutokset käyttäjille
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = intval($_POST['user_id']);

    // Haetaan käyttäjä tietokannasta
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        $error = "Käyttäjää ei löytynyt!";
    } elseif ($user['role'] === 'admin' && $user['id'] == $_SESSION['user_id']) {
        $error = "Et voi muokata omaa admin-tiliäsi!";
    } else {
        // Käyttäjänimi
        if (isset($_POST['username'])) {
            $new_name = mysqli_real_escape_string($conn, $_POST['username']);
            mysqli_query($conn, "UPDATE users SET username='$new_name' WHERE id=$user_id");
        }

        // Osallistuminen
        if (isset($_POST['attending'])) {
            $attending = $_POST['attending'] == "1" ? 1 : 0;
            mysqli_query($conn, "UPDATE users SET attending=$attending WHERE id=$user_id");
        }

        // Poista käyttäjä
        if (isset($_POST['delete']) && $_POST['delete'] == "1") {
            mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
        }

        $success = "Käyttäjätiedot päivitetty!";
    }
}

// Haetaan kaikki käyttäjät
$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Admin - Käyttäjähallinta</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include "includes/navbar.php"; ?>

<main class="container">
    <h1 style="text-align:center; margin-top:40px;">Admin - Käyttäjähallinta</h1>

    <?php if (!empty($error)): ?>
        <div class="info-box" style="border-color:#ff6b6b;"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="info-box" style="border-color:#4caf50;"><?php echo $success; ?></div>
    <?php endif; ?>

    <table style="width:100%; border-collapse: collapse; margin-top:30px;">
        <thead>
            <tr style="border-bottom:2px solid #3f51b5;">
                <th>ID</th>
                <th>Käyttäjänimi</th>
                <th>Sähköposti</th>
                <th>Rooli</th>
                <th>Osallistuu</th>
                <th>Toiminnot</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
            <tr style="border-bottom:1px solid #444;">
                <form method="POST">
                    <td><?php echo $user['id']; ?></td>
                    <td>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" style="width:120px;">
                    </td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['role']; ?></td>
                    <td>
                        <select name="attending">
                            <option value="1" <?php echo (isset($user['attending']) && $user['attending'] == 1) ? 'selected' : ''; ?>>Kyllä</option>
                            <option value="0" <?php echo (!isset($user['attending']) || $user['attending'] == 0) ? 'selected' : ''; ?>>Ei</option>
                        </select>
                    </td>
                    <td>
                        <?php if (!($user['role'] === 'admin' && $user['id'] == $_SESSION['user_id'])): ?>
                            <button type="submit" style="background-color:#4caf50; color:#fff; border:none; padding:5px 10px; border-radius:4px;">Tallenna</button>
                            <button type="submit" name="delete" value="1" style="background-color:#f44336; color:#fff; border:none; padding:5px 10px; border-radius:4px;">Poista</button>
                        <?php else: ?>
                            <em>Admin</em>
                        <?php endif; ?>
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</main>

<?php include "includes/footer.php"; ?>
</body>
</html>
