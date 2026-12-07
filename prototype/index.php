<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <!-- CSS της βιβλιοθήκης Leaflet (χάρτης) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>
    <header class="site-header">
        <span class="brand">Δημοτική Βιβλιοθήκη</span>
        <nav class="main-nav">
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        </nav>
    </header>

    <main class="page-container">
        <h1>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h1>
        <p>Η βιβλιοθήκη μας προσφέρει δωρεάν δανεισμό και κράτηση βιβλίων για όλους τους δημότες.</p>

        <img src="pictures/library.jpg" alt="Η βιβλιοθήκη">

        <h2>Πληροφορίες</h2>
        <p>Ωράριο: Δευτέρα - Παρασκευή 09:00 - 20:00, Σάββατο 09:00 - 14:00</p>
        <p>Διεύθυνση: Πανεπιστημίου 10, Αθήνα</p>
        <p>Τηλέφωνο: 210 0000000</p>

        <h2>Πού βρισκόμαστε</h2>
        <div id="map"></div>
    </main>

    <!-- JavaScript της βιβλιοθήκης Leaflet και ο δικός μας κώδικας του χάρτη -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script src="js/map.js"></script>
</body>
</html>