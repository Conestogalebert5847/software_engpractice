<?php
$db = new PDO('mysql:host=localhost;dbname=myapp', 'dbuser', 'dbpass');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// CREATE
$user = new User('jsmith', 'jsmith@example.com');
$id = $user->save($db);
echo "Created user with ID: $id\n";

// READ (one)
$foundUser = User::findById($db, $id);
echo "Found: " . $foundUser->getUsername() . "\n";

// READ (all)
$allUsers = User::findAll($db);
foreach ($allUsers as $u) {
    echo $u->getUsername() . "\n";
}

// UPDATE
$foundUser->setEmail('newemail@example.com');
$foundUser->update($db);

// DELETE
$foundUser->delete($db);
?>