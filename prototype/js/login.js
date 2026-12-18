/**
 * Έλεγχος της φόρμας σύνδεσης στον browser (JavaScript).
 * Ο πραγματικός έλεγχος γίνεται ξανά στον server (PHP).
 */
const form = document.getElementById('loginForm');

form.addEventListener('submit', function (event) {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    let valid = true;

    // Έλεγχος email: πρέπει να έχει τη μορφή κάτι@κάτι.κάτι
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById('emailError').textContent = 'Εισάγετε ένα έγκυρο email.';
        valid = false;
    } else {
        document.getElementById('emailError').textContent = '';
    }

    // Έλεγχος κωδικού: δεν πρέπει να είναι κενός
    if (password === '') {
        document.getElementById('passwordError').textContent = 'Εισάγετε τον κωδικό σας.';
        valid = false;
    } else {
        document.getElementById('passwordError').textContent = '';
    }

    // Αν υπάρχει σφάλμα, η φόρμα δεν στέλνεται
    if (!valid) {
        event.preventDefault();
    }
});