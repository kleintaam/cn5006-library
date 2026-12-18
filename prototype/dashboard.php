<?php
/**
 * Κοινό dashboard για όλους τους συνδεδεμένους χρήστες.
 */
require_once 'includes/auth.php';
requireLogin();

$role = ((int) $_SESSION['role_id'] === ROLE_LIBRARIAN) ? 'Βιβλιοθηκονόμος' : 'Μέλος';
pageStart('Αρχική');
?>
<p>Καλώς ήρθες, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>.</p>
<p>Ρόλος: <?= $role ?></p>
<?php pageEnd();