<?php

$cookies = new AppCookies();

if(!$cookies->is_logged_in()){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width