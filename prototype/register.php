<?php
/**
 * Σελίδα εγγραφής χρήστη.
 * Εμφανίζει τη φόρμα και επεξεργάζεται την υποβολή (έλεγχος στον server).
 */
require_once 'includes/config.php';
require_once 'includes/Database.php';
require_once 'includes/User.php';

$errors = [];
$username = '';
$email = '';
$roleId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Παίρνουμε τα δεδομένα της φόρμας
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId = (int) ($_POST['role_id'] ?? 0);
    $code = trim($_POST['reg_code'] ?? '');

    // Έλεγχος εγκυρότητας (ίδιοι κανόνες με τη JavaScript)
    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
        $errors[] = 'Το όνομα χρήστη πρέπει να έχει 3-20 χαρακτήρες (γράμματα, αριθμούς ή _).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Εισάγετε ένα έγκυρο email.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες, με γράμμα και αριθμό.';
    }
    if ($roleId !== ROLE_MEMBER && $roleId !== ROLE_LIBRARIAN) {
        $errors[] = 'Επιλέξτε έγκυρο ρόλο.';
    }

    // Έλεγχος του ειδικού κωδικού ανάλογα με τον ρόλο
    if ($roleId === ROLE_MEMBER && $code !== MEMBER_CODE) {
        $errors[] = 'Λάθος ειδικός κωδικός εγγραφής.';
    } elseif ($roleId === ROLE_LIBRARIAN && $code !== LIBRARIAN_CODE) {
        $errors[] = 'Λάθος ειδικός κωδικός εγγραφής.';
    }

    // Αν δεν υπάρχουν σφάλματα μέχρι εδώ, ελέγχουμε τη βάση
    if (empty($errors)) {
        $user = new User(Database::getConnection());

        if ($user->usernameExists($username)) {
            $errors[] = 'Το όνομα χρήστη χρησιμοποιείται ήδη.';
        }
        if ($user->emailExists($email)) {
            $errors[] = 'Το email χρησιμοποιείται ήδη.';
        }

        // Δημιουργία χρήστη
        if (empty($errors)) {
            $user->create($username, $email, $password, $roleId);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body class="auth-page">
        <p class="site-link"><a href="index.php">Δημοτική Βιβλιοθήκη</a></p>
    <main class="form-container">
        <h1>Εγγραφή</h1>

        <?php if (!empty($errors)): ?>
            <div class="server-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="registerForm" method="post" action="register.php" novalidate>
            <label for="username">Όνομα χρήστη</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>
            <span class="error" id="usernameError"></span>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            <span class="error" id="emailError"></span>

            <label for="password">Κωδικός</label>
            <input type="password" id="password" name="password" required>
            <span class="error" id="passwordError"></span>

            <label for="role">Ρόλος</label>
            <select id="role" name="role_id" required>
                <option value="">-- Επιλέξτε --</option>
                <option value="1" <?= $roleId === 1 ? 'selected' : '' ?>>Μέλος</option>
                <option value="2" <?= $roleId === 2 ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
            </select>
            <span class="error" id="roleError"></span>

            <label for="reg_code">Ειδικός κωδικός εγγραφής</label>
            <input type="text" id="reg_code" name="reg_code" required>
            <span class="error" id="codeError"></span>

            <button type="submit">Εγγραφή</button>
        </form>

        <p>Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
    </main>

    <script src="js/register.js"></script>
</body>
</html>