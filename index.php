<?php
session_start();
require_once "config/db.php";
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Musiikkitapahtuma</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="homepage">


<?php include "includes/navbar.php"; ?>

<main class="container">

<!-- Tapahtumatiedot ja taustakuva -->
<div class="event-background">
    <div class="container">

    <!-- Tapahtuman otsikko -->
    <h1 class="main-title">Band Night Kulttuuritalo 2026</h1>

    <!-- Intro teksti -->
    <p class="intro">
        Band Night Kulttuuritalo on yhden illan jokavuotinen musiikkitapahtuma, jossa paikalliset artistit
        esiintyvät Helsingin kulttuuritalolla.
    </p>

    <!-- Tapahtuman tiedot + lisätieto yhdistetty, ilman laatikoita -->
   <section class="event-details">
    <h2>Tapahtuman tiedot</h2>
    <p>📅 <strong>Päivämäärä:</strong> 15.6.2026</p>
    <p>🚪 <strong>Ovet auki:</strong> klo 16:00</p>
    <p>⏰ <strong>Esiintyjät:</strong> klo 18:00 – 23:00</p>
    <p>📍 <strong>Paikka:</strong> Kulttuuritalo, Helsinki</p>

    <h2>Lisätietoa tapahtumasta</h2>
    <p>🎸🎤🎧 Tapahtumassa kuullaan rockia, poppia ja elektronista musiikkia. Musiikkia laidasta laitaan. Tervetuloa mukaan!</p>
</section>



    <!-- Etusivun kuva -->
    <div class="event-image">
        <img src="images/kuva.jpg" alt="Tapahtumakuva">
    </div>


<!-- Lisäkuvat -->
<div class="additional-images">
    <img src="images/yleiso.jpg" alt="Lava">
    <img src="images/lava.jpg" alt="Artisti">
    <img src="images/yleiso.jpg" alt="Yleisö">
</div>

<section class="performers">
    <h2>Esiintyjät</h2>
    <div class="performer-cards">
        <!-- Artisti 1 -->
        <div class="performer-card">
            <img src="images/artisti1.jpg" alt="Artistin 1 kuva">
            <h3>James</h3>
            <p>Nuori tulokas, taitava laulaja ja todellinen esiintyjä!</p>
        </div>

        <!-- Artisti 2 -->
        <div class="performer-card">
            <img src="images/artisti2.jpg" alt="Artistin 2 kuva">
            <h3>Anna</h3>
            <p>Pop-artisti, jonka kappaleet ovat soineet radiossa ympäri Suomen.</p>
        </div>
    </div>
</section>


    <!-- Google Maps -->
    <section class="event-info">
        <h2>Kulttuuritalon sijainti</h2>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3967.080584668482!2d24.941712577735743!3d60.18834007504169!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46920980d0e5861b%3A0xbb926c5da74f7763!2sHelsinki%20Hall%20of%20Culture%20Vallikallio!5e0!3m2!1sen!2sfi!4v1770198787721!5m2!1sen!2sfi"
            width="100%"
            height="300"
            style="border:0; border-radius:8px;"
            allowfullscreen=""
            loading="lazy">
        </iframe>
    </section>

</main>

<?php include "includes/footer.php"; ?>
<body class="homepage">
</html>