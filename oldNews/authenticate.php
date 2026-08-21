<?php

error_reporting(E_ALL); ini_set('display_errors', 1);

session_start();   
// Get data submitted in the form
$username = $_POST['username'];
$password = $_POST['password']; 
$authenticated = FALSE; 


if(TRUE) {
    // Connect to $db
    $db = new PDO(
        'mysql:host=127.0.0.1;dbname=Hoenn',     // Database name
        'leighton',                                 // username
        '196803'                                // Password
    );
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    echo 'We got this far';
    // Query the db to compare to the input username and password
    $query = 'SELECT * FROM Identity'; 
    var_dump($query); //To see what is actually in it
    $rows = $db->query($query); 
    foreach ($rows as $row) { 
        if($username == $row['username'] && $password == $row['password']) {
            $authenticated = TRUE; 
        }
    }
}

// Once a user has been authenticated

if($authenticated) {
    $_SESSION['username'] = $username;   // set some session variables - could set $_SESSION['authenticated'] = true;
    $_SESSION['password'] = $password; 

    echo '<h2>Congrats ' . $username . ' you are authenticated</h2>';
    echo '<p>Please click <a href=\'member.php\'>here</a> to go to the members only page</p>';
} else {
    echo '<p>You are not authenticated</p>'; 
}


?>