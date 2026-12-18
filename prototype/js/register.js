/**
 * Έλεγχος εγκυρότητας της φόρμας εγγραφής (client side).
 * Ο έλεγχος αυτός διευκολύνει τον χρήστη, αλλά ο πραγματικός
 * έλεγχος γίνεται ξανά στον server (PHP).
 */

const form = document.getElementById('registerForm');

/**
 * Εμφανίζει ή καθαρίζει ένα μήνυμα σφάλματος.
 * @param {string} id Το id του στοιχείου μηνύματος
 * @param {string} message Το μήνυμα (κενό = χωρίς σφάλμα)
 */
function showError(id, message) {
    document.getElementById(id).textContent = message;
}

/**
 * Ελέγχει όλα τα πεδία της φόρμας.
 * @returns {boolean} true αν όλα είναι έγκυρα
 */
function validateForm() {
    let valid = true;

    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const role = document.getElementById('role').value;
    const code = document.getElementById('reg_code').value.trim();

    // Username: 3-20 χαρακτήρες, γράμματα/αριθμοί/underscore
    if (!/^[A-Za-z0-9_]{3,20}$/.test(username)) {
        showError('usernameError', 'Το όνομα χρήστη πρέπει να έχει 3-20 χαρακτήρες (γράμματα, αριθμούς ή _).');
        valid = false;
    } else {
        showError('usernameError', '');
    }

    // Email: βασική μορφή
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showError('emailError', 'Εισάγετε ένα έγκυρο email.');
        valid = false;
    } else {
        showError('emailError', '');
    }

    // Password: τουλάχιστον 8 χαρακτήρες, ένα γράμμα και ένας αριθμός
    if (password.length < 8 || !/[A-Za-z]/.test(password) || !/[0-9]/.test(password)) {
        showError('passwordError', 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες, με γράμμα και αριθμό.');
        valid = false;
    } else {
        showError('passwordError', '');
    }

    // Ρόλος: πρέπει να έχει επιλεγεί
    if (role === '') {
        showError('roleError', 'Επιλέξτε ρόλο.');
        valid = false;
    } else {
        showError('roleError', '');
    }

    // Ειδικός κωδικός: δεν πρέπει να είναι κενός
    if (code === '') {
        showError('codeError', 'Εισάγετε τον ειδικό κωδικό εγγραφής.');
        valid = false;
    } else {
        showError('codeError', '');
    }

    return valid;
}

// Στην υποβολή: αν υπάρχει σφάλμα, η φόρμα δεν στέλνεται
form.addEventListener('submit', function (event) {
    if (!validateForm()) {
        event.preventDefault();
    }
});