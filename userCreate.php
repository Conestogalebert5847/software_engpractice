<html>
<head><title>Sign Up Page</title></head>
<body> 

    <h1>Please Enter a username/password!</h1> 
    <?php
        error_reporting(E_ALL); ini_set('display_errors', 1);
        require '../software_engpractice/signUpForm.html';

        $db = new PDO(
            'mysql:host=127.0.0.1;dbname=Banking',
            'leighton',
            '196803'
        );
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $submitted = !empty($_POST);
        if($submitted) {
            echo "Thank you for signing up! <br/>";
            $query = 'INSERT INTO Users (userName, passWord)
                    VALUES(:User, :Pass)';

            $statement = $db->prepare($query);
            $User = $_POST['User'];
            $Pass = $_POST['Pass'];

            $params = [
                'User' => $User,
                'Pass' => $Pass,
            ];
            if (empty($User) || empty($Pass)){
                echo "Please fill in all fields. <br/>";
            } else {
                $result = $statement->execute($params);
                echo "You have created an account! <br/>";
                echo 'Please log in again to set up your account: <a href=\'./index.html\'>here</a>';
            }
        }
    ?>
</body>
</html>