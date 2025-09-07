<?php

require 'Database.php';
require 'Auth.php';


$db = (new Database())->connect();
$auth = new Auth($db);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$message = "You are successfully logged in.";

?>
<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <div class="card">
        <h2>Welcome <?php echo htmlspecialchars($auth->getUserEmail()); ?></h2>
        <p><?php echo $message; ?></p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>