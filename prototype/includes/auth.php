<?php
/**
 * Έλεγχος σύνδεσης και ρόλων (RBAC) και κοινό layout των σελίδων.
 */
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Επιτρέπει πρόσβαση μόνο σε συνδεδεμένους χρήστες (αλλιώς πάει στο login).
 */
function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Επιτρέπει πρόσβαση μόνο στον ρόλο που ζητείται, αλλιώς "Forbidden Action".
 *
 * @param int $roleId ROLE_MEMBER ή ROLE_LIBRARIAN
 */
function requireRole(int $roleId): void
{
    requireLogin();
    if ((int) $_SESSION['role_id'] !== $roleId) {
        http_response_code(403);
        pageStart('Forbidden Action');
        echo '<div class="server-errors"><p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p></div>';
        pageEnd();
        exit;
    }
}

/**
 * Εκτυπώνει την αρχή της σελίδας με μενού ανάλογα με τον ρόλο.
 *
 * @param string $title Ο τίτλος της σελίδας
 */
function pageStart(string $title): void
{
    $links = ((int) $_SESSION['role_id'] === ROLE_LIBRARIAN)
        ? ['librarian_books.php' => 'Διαχείριση βιβλίων',
           'librarian_reservations.php' => 'Κρατήσεις',
           'librarian_loans.php' => 'Δανεισμοί']
        : ['member_catalog.php' => 'Κατάλογος βιβλίων',
           'member_reservations.php' => 'Οι κρατήσεις μου',
           'member_loans.php' => 'Οι δανεισμοί μου'];
    ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - Δημοτική Βιβλιοθήκη</title>
            <!-- Bootstrap 5 (εξωτερικό CSS framework) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
       <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body>
        <!-- Μενού πλοήγησης με Bootstrap, διαφορετικό ανά ρόλο -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #8b4513;">
        <div class="container-fluid">
            <span class="navbar-brand">Δημοτική Βιβλιοθήκη</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Αρχική</a></li>
                    <?php foreach ($links as $url => $label): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $url ?>"><?= $label ?></a></li>
                    <?php endforeach; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Αποσύνδεση (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="page-container">
        <h1><?= htmlspecialchars($title) ?></h1>
    <?php
}

/**
 * Εκτυπώνει το τέλος της σελίδας.
 */
function pageEnd(): void
{
    echo "\n    </main>\n"
       . '<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>'
       . "\n</body>\n</html>";
}