<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <!-- Bootstrap 5 (εξωτερικό CSS framework) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <!-- CSS της βιβλιοθήκης Leaflet (χάρτης) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>
    <!-- Μενού πλοήγησης με Bootstrap -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #8b4513;">
        <div class="container-fluid">
            <span class="navbar-brand">Δημοτική Βιβλιοθήκη</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="login.php">Σύνδεση</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Εγγραφή</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="page-container">
        <h1>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h1>

        <p>Η Δημοτική Βιβλιοθήκη λειτουργεί από το 1985 και αποτελεί έναν ανοιχτό χώρο
           γνώσης και μελέτης για όλους τους δημότες. Η συλλογή μας αριθμεί πάνω από
           30.000 τίτλους, από λογοτεχνία και ποίηση μέχρι επιστημονικά συγγράμματα
           και παιδικά βιβλία.</p>

        <p>Η εγγραφή και ο δανεισμός είναι εντελώς δωρεάν. Κάθε μέλος μπορεί να δανειστεί
           έως τρία βιβλία ταυτόχρονα, για διάστημα δύο εβδομάδων, και να κάνει κράτηση
           για τίτλους που είναι προσωρινά δανεισμένοι.</p>

        <img src="pictures/library.jpeg" alt="Η κεντρική αίθουσα της βιβλιοθήκης">

        <h2>Τι προσφέρουμε</h2>

        <ul>
            <li>Δωρεάν δανεισμό βιβλίων για όλα τα εγγεγραμμένα μέλη</li>
            <li>Ηλεκτρονική κράτηση τίτλων μέσα από τον κατάλογο</li>
            <li>Αναγνωστήριο με θέσεις μελέτης και δωρεάν ασύρματο δίκτυο</li>
            <li>Παιδικό τμήμα με δραστηριότητες κάθε Σάββατο πρωί</li>
            <li>Εκδηλώσεις, παρουσιάσεις βιβλίων και λέσχη ανάγνωσης</li>
        </ul>

        <img src="pictures/library.jpg" alt="Το αναγνωστήριο της βιβλιοθήκης">

        <h2>Γίνετε μέλος</h2>

        <p>Η εγγραφή γίνεται ηλεκτρονικά από τη σελίδα <a href="register.php">Εγγραφή</a>.
           Θα χρειαστείτε τον ειδικό κωδικό που χορηγεί η Διεύθυνση της βιβλιοθήκης.
           Μόλις ολοκληρωθεί η εγγραφή σας, μπορείτε να συνδεθείτε και να δείτε τον
           κατάλογο, τις κρατήσεις και τους δανεισμούς σας.</p>

        <h2>Πού βρισκόμαστε</h2>

        <div id="map"></div>

        <h2>Στοιχεία επικοινωνίας</h2>

        <p><strong>Διεύθυνση:</strong> Πανεπιστημίου 10, 106 71 Αθήνα</p>
        <p><strong>Τηλέφωνο:</strong> 210 0000000</p>
        <p><strong>Email:</strong> info@dimotiki-vivliothiki.gr</p>

        <p><strong>Ωράριο λειτουργίας</strong><br>
           Δευτέρα έως Παρασκευή: 09:00 - 20:00<br>
           Σάββατο: 09:00 - 14:00<br>
           Κυριακή: κλειστά</p>
    </main>

    <!-- Bootstrap JS, χρειάζεται για το μενού στο κινητό -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet και ο δικός μας κώδικας του χάρτη -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script src="js/map.js"></script>
</body>
</html>