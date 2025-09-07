<?php
require 'Database.php';
require 'Auth.php';


$db = (new Database())->connect();
$auth = new Auth($db);


$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($auth->login($email, $password)) {
        header('Location: home.php');
        exit; 
    } 
    else {
        $message = 'Invalid email or password';
    }
}



?>
<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

    <div class="card">
        <h2>Login</h2>
    <form method="POST">
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit">Login</button><br><br>

</form>

<p> <?php echo $message;?></p>
<a href="register.php">Register Account</a> 
</div>

</body>
</html>

