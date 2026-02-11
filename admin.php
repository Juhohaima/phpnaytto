<?php
session_start();
require_once "config/db.php";

// Tarkistetaan admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Muutokset käyttäjille
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = intval($_POST['user_id']);

    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        $error = "Käyttäjää ei löytynyt!";
    } elseif ($user['role'] === 'admin' && $user['id'] == $_SESSION['user_id']) {
        $error = "Et voi muokata omaa admin-tiliäsi!";
    } else {
        if (isset($_POST['username'])) {
            $new_name = mysqli_real_escape_string($conn, $_POST['username']);
            mysqli_query($conn, "UPDATE users SET username='$new_name' WHERE id=$user_id");
        }

        if (isset($_POST['attending'])) {
            $attending = $_POST['attending'] == "1" ? 1 : 0;
            mysqli_query($conn, "UPDATE users SET attending=$attending WHERE id=$user_id");
        }

        if (isset($_POST['delete']) && $_POST['delete'] == "1") {
            mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
        }

        $success = "Käyttäjätiedot päivitetty!";
    }
}

$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Admin - Käyttäjähallinta</title>
    <?php include "includes/head.php"; ?>
</head>
<body>
<?php include "includes/navbar.php"; ?>

<main class="container admin-page">
    <h1 class="page-title">Admin - Käyttäjähallinta</h1>

    <?php if (!empty($error)): ?>
        <div class="info-box error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="info-box success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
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
                <tr>
                    <form method="POST">
                        <td data-label="ID"><?php echo $user['id']; ?></td>
                        <td data-label="Käyttäjänimi">
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" class="input-small">
                        </td>
                        <td data-label="Sähköposti"><?php echo $user['email']; ?></td>
                        <td data-label="Rooli"><?php echo $user['role']; ?></td>
                        <td data-label="Osallistuu">
                            <select name="attending">
                                <option value="1" <?php echo (isset($user['attending']) && $user['attending'] == 1) ? 'selected' : ''; ?>>Kyllä</option>
                                <option value="0" <?php echo (!isset($user['attending']) || $user['attending'] == 0) ? 'selected' : ''; ?>>Ei</option>
                            </select>
                        </td>
                        <td data-label="Toiminnot" class="actions">
                            <?php if (!($user['role'] === 'admin' && $user['id'] == $_SESSION['user_id'])): ?>
                                <button type="submit" class="btn-save">Tallenna</button>
                                <button type="submit" name="delete" value="1" class="btn-delete">Poista</button>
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
    </div>
</main>

<?php include "includes/footer.php"; ?>
<script src="javascript.js"></script>
</body>
</html>
