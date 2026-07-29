<?php  
error_reporting(E_ALL); ini_set('display_errors', 1);
$db = new PDO(
    'mysql:host=127.0.0.1;dbname=animalZoo', //Data source name
    'leighton', //Username
    '196803'
);

//boiler plate stuff
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$rows = $db->query('SELECT * FROM Exhibit_NA ORDER BY name');
foreach ($rows as $row){
    var_dump($row);
    echo "<br/><br/>";
}

?>