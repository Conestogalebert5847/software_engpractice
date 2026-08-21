<?php
class User {
    protected $id;
    protected $username;
    protected $email;
    protected $role = 'user';

    public function __construct($username, $email, $id = null) {
        $this->username = $username;
        $this->email = $email;
        $this->id = $id;
    }

    // ---------- CREATE ----------
    public function save(PDO $db) {
        $stmt = $db->prepare(
            "INSERT INTO users (username, email, role) VALUES (:username, :email, :role)"
        );
        $stmt->execute([
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role
        ]);

        $this->id = $db->lastInsertId(); // store the new ID on the object
        return $this->id;
    }

    // ---------- READ (single record) ----------
    public static function findById(PDO $db, $id) {
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new static($row['username'], $row['email'], $row['id']);
        return $user;
    }

    // ---------- READ (all records) ----------
    public static function findAll(PDO $db) {
        $stmt = $db->query("SELECT * FROM users");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $users = [];
        foreach ($rows as $row) {
            $users[] = new static($row['username'], $row['email'], $row['id']);
        }
        return $users;
    }

    // ---------- UPDATE ----------
    public function update(PDO $db) {
        $stmt = $db->prepare(
            "UPDATE users SET username = :username, email = :email, role = :role WHERE id = :id"
        );
        $stmt->execute([
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            'id' => $this->id
        ]);
    }

    // ---------- DELETE ----------
    public function delete(PDO $db) {
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(['id' => $this->id]);
        $this->id = null;
    }

    // ---------- Helpers ----------
    public function setEmail($email) {
        $this->email = $email;
    }

    public function getUsername() {
        return $this->username;
    }
}

// Put in another file, here for printing
class AdminUser extends User {
    protected $role = 'admin';

    public function __construct($username, $email, $id = null) {
        parent::__construct($username, $email, $id);
    }
}
?>