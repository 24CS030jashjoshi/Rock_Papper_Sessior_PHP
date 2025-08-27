<?php
session_start();

$salt = 'XyZzy12*_';
$storedHash = '1a52e17fa899cf40fb04cfc42e6352f1'; // md5 of 'XyZzy12*_php123'

$failure = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['who']) || empty($_POST['pass'])) {
        $failure = "User name and password are required";
    } else {
        $check = hash('md5', $salt . $_POST['pass']);
        if ($check == $storedHash) {
            // Store user in session
            $_SESSION['who'] = $_POST['who'];
            header("Location: game.php?name=" . urlencode($_POST['who']));
            exit();
        } else {
            $failure = "Incorrect password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title> 407c23e5 Login - RPS</title>
</head>
<body>
    <h1>Please Log In</h1>
    <?php
    if ($failure !== false) {
        echo('<p style="color:red;">'.htmlentities($failure)."</p>\n");
    }
    ?>
    <form method="POST">
        <label for="who">User Name</label>
        <input type="text" name="who" id="who"><br/>
        <label for="pass">Password</label>
        <input type="password" name="pass" id="pass"><br/>
        <input type="submit" value="Log In">
    </form>
</body>
</html>
