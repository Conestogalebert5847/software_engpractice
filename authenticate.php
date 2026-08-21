<?php
error_reporting(E_ALL); ini_set('display_errors', 1);

// var_dump($_POST);
session_start();   
// Get data submitted in the form
$username = $_POST['userName'];
$password = $_POST['passWord']; 
$authenticated = FALSE; 

// Connect to $db
$db = new PDO(
    'mysql:host=127.0.0.1;dbname=Banking',     // Database name
    'leighton',                                 // username
    '196803'                                // Password
);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

echo 'We got this far'. '<br/>' ;
// Query the db to compare to the input username and password
$query = 'SELECT * FROM Users'; 
var_dump($query); //To see what is actually in it
$rows = $db->query($query); 
foreach ($rows as $row) { 
    if($username == $row['userName'] && $password == $row['passWord']) {
        $authenticated = TRUE; 
    }
}

if ($authenticated){
    $_SESSION['USER'] = $username;   // set some session variables - could set $_SESSION['authenticated'] = true;
    $_SESSION['PASS'] = $password;   // May need to switch to a different flag to make sure that password isn't being passed around. 

    echo '<h2>Congrats ' . $username . ' you are authenticated</h2>';
    echo '<p>Please click <a href=\'member.php\'>here</a> to go to the members only page</p>';
} else {
    echo '<p>You are not authenticated</p><br/>'; 
    echo '<p>If you would like to create an account, click <a href=\'userCreate.php\'> here.</a> ref';
}

?>