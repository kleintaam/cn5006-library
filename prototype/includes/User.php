<?php
/**
 * Κλάση για τις λειτουργίες των χρηστών στη βάση δεδομένων.
 */
class User
{
    private PDO $pdo;

    /**
     * @param PDO $pdo Η σύνδεση με τη βάση
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Ελέγχει αν υπάρχει ήδη το username.
     *
     * @param string $username
     * @return bool
     */
    public function usernameExists(string $username): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        return $stmt->fetch() !== false;
    }

    /**
     * Ελέγχει αν υπάρχει ήδη το email.
     *
     * @param string $email
     * @return bool
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }

    /**
     * Δημιουργεί νέο χρήστη. Ο κωδικός αποθηκεύεται hashed.
     *
     * @param string $username
     * @param string $email
     * @param string $password Ο κωδικός σε απλό κείμενο (θα γίνει hash)
     * @param int $roleId Το id του ρόλου
     * @return bool true αν η εγγραφή πέτυχε
     */
    public function create(string $username, string $email, string $password, int $roleId): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([$username, $email, $hash, $roleId]);
    }

    /**
     * Ελέγχει τα διαπιστευτήρια σύνδεσης.
     *
     * @param string $email
     * @param string $password Ο κωδικός σε απλό κείμενο
     * @return array|null Τα στοιχεία του χρήστη αν είναι σωστά, αλλιώς null
     */
    public function authenticate(string $email, string $password): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, username, password_hash, role_id FROM users WHERE email = ?'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // password_verify συγκρίνει τον κωδικό με το hash
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return null;
    }
}