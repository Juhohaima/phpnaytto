<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Yhteystiedot</title>
      <?php include "includes/head.php"; ?>
</head>
<body>

<?php include "includes/navbar.php"; ?>

<main class="contact-page">

    <div class="contact-card">
        <h1>Yhteystiedot</h1>

        <p class="contact-intro">
            Ota meihin yhteyttä – vastaamme mahdollisimman pian.
        </p>

        <div class="contact-info">
            <p>📧 <strong>Sähköposti:</strong> info@musiikkitapahtuma.fi</p>
            <p>📞 <strong>Puhelin:</strong> +358 40 123 4567</p>
            <p>📍 <strong>Osoite:</strong> Helsinki, Suomi</p>
        </div>

        <form>
            <label for="name">Nimi</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Sähköposti</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Viesti</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit">Lähetä viesti</button>
        </form>
    </div>

</main>

<?php include "includes/footer.php"; ?>
<script src="javascript.js"></script>
</body>
</html>
