<?php
/**
 * Αποσύνδεση: καταστρέφει το session και επιστρέφει στη δημόσια σελίδα.
 */
session_start();

$_SESSION = [];          // καθαρίζει τα δεδομένα του session
session_destroy();       // καταστρέφει το session

header('Location: index.php');
exit;