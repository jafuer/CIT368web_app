<?php

include("db.php"); 

$username = $_POST['username'];
$password = $_POST['password'];
//echo $username . ":" . $password . "<br -->";


if(strlen($username) > 0 && strlen($password) > 0){
    include("db.php");

    $db = new Database();

    $is_valid_user = $db->login($username, $password);
    $failure = false;
    if($is_valid_user){
    echo "success";
    setcookie("user", $username."logged_in", time() + 84600 * 30, "/");
    header("Location: backend.php");
    }else{
        $failure = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <?php echo "test" ?>
    <?php if($failure): ?>
        <p> That is not a user...Try again</p>
        <?php endif; ?>
    <form action="login.php" method="GET">
        <input type="text" name="username">
        <input type="password" name="password">
        <input type="submit" name="submit">
    </form>
</body>
</html>
