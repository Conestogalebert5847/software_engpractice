<?php  
error_reporting(E_ALL); ini_set('display_errors', 1);
$db = new PDO(
    'mysql:host=127.0.0.1;dbname=animalZoo', //Data source name
    'leighton', //Username
    '196803'
);

//boiler plate stuff
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$querytime = "SELECT CURRENT_TIME()";
$result = $db->query($querytime);
$curtime = $result->fetch()['CURRENT_TIME()'];
var_dump($curtime); //Pulls current time from data base
echo "<br/>";
$querydate = "SELECT CURRENT_DATE()";
$result = $db->query($querydate);
$curdate = $result->fetch()['CURRENT_DATE()'];
var_dump($curdate);
echo "<br/>"; //Pulls current date from data base

$query = 'INSERT INTO Exhibit_NA (name, type, weight_kg, age, monthlyVisits, startDate) 
            VALUES(:name, :type, :weight_kg, :age, :monthlyVisits, :startDate)';
$statement = $db->prepare($query);
$params = [
    'name' => "Brewster",
    'type' => "Bald Eagle",
    'weight_kg' => 23.2,
    'age' => 3,
    'monthlyVisits' => 0,
    'startDate' => $curdate
];
$result = $statement->execute($params);
var_dump($result);
echo "<br/>";


$rows = $db->query('SELECT * FROM Exhibit_NA ORDER BY name');
foreach ($rows as $row){
    var_dump($row);
    echo "<br/><br/>";
}

?>