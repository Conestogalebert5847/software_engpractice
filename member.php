<html>
<head><title>Member View Screen</title></head>
<body> 

    <h1>Members Dashboard</h1> 
    <p>Exclusive content for members only</p>
    <?php
        error_reporting(E_ALL); ini_set('display_errors', 1);
        session_start();
        if(isset($_SESSION['USER']) && isset($_SESSION['PASS'])) {
            // User is authenticated
            echo 'Welcome ' . $_SESSION['USER'];
            echo '<p>Members ONLY content </p>';
            echo '<p>Please click <a href=\'logout.php\'>here</a> to log out</p>';

            
            require '../software_engpractice/dbForm.html';          // Insert to database form 

            // Get data from database
            // Connect to $db
            $db = new PDO(
                'mysql:host=127.0.0.1;dbname=Hoenn',     // Database name
                'leighton',                                 // username
                '196803'                                // Password
            );
            $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            $submitted = !empty($_POST);                    // You may want to prevent form resubmission           
            if($submitted) {
                //echo "You submitted the form<br/>"; 
                // INSERT shown here (you can use a different string query for DELETE and UPDATE)
                $query = 'INSERT INTO Pokemon (Name, Type) 
                         VALUES(:Name, :Type)';
                
                $statement = $db->prepare($query); 
                // $curr_date_query = $db->query('SELECT CURRENT_DATE()'); 
                // $curr_date = $curr_date_query->fetch(PDO::FETCH_ASSOC); 
                // $curr_date_time = $db->query('SELECT CURRENT_TIME()'); 
                // $curr_time = $curr_date_time->fetch(PDO::FETCH_ASSOC); 
                $name = $_POST['Name'];
                $type = $_POST['Type'];

                $params = [
                    // 'date' => $curr_date['CURRENT_DATE()'],
                    // 'time' => $curr_time['CURRENT_TIME()'], 
                    'Name' => $name,
                    'Type' => $type, 
                ];
                if (empty($iD) || empty($name) || empty($type)) {
                    echo "Please fill in all fields.";
                } else {
                    $result = $statement->execute($params);
                }
            }
        } else {
            echo "Quit digging around the root files dangit!\n";
        } 
    ?>
</body>
</html>