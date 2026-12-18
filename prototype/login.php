<?php
/**
 * Σελίδα σύνδεσης χρήστη.
 * Ελέγχει email και κωδικό και δημιουργεί session.
 */
session_start();

require_once 'includes/config.php';
require_once 'includes/Database.php';
require_once 'includes/User.php';

// Αν ο χρήστης είναι ήδη συνδεδεμένος, πάει κατευθείαν στο dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Συμπληρώστε email και κωδικό.';
    } else {
        $userModel = new User(Database::getConnection());
        $user = $userModel->authenticate($email, $password);

        if ($user !== null) {
            // Νέο session id για ασφάλεια
            session_regenerate_id(true);

            // Αποθήκευση στοιχείων στο session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];

            header('Location: dashboard.php');
            exit;
        }
        // Ίδιο μήνυμα για λάθος email ή κωδικό
        $error = 'Λάθος email ή κωδικός.';
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body class="auth-page">
        <p class="site-link"><a href="index.php">Δημοτική Βιβλιοθήκη</a></p>
    <main class="form-container">
        <h1>Σύνδεση</h1>

        <?php if (isset($_GET['registered'])): ?>
            <div class="success-message">Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.</div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="server-errors">
                <p><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="post" action="login.php" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            <span class="error" id="emailError"></span>

            <label for="password">Κωδικός</label>
            <input type="password" id="password" name="password" required>
            <span class="error" id="passwordError"></span>

            <button type="submit">Σύνδεση</button>
        </form>

        <p>Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>
        
    </main>

    <script src="js/login.js"></script>
</body>
</html>