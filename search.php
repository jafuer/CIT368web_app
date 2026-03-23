<?php

include "./db.php";
$result = null;
if(isset($_GET('keyword'))){
    echo "keyword=" . $_GET('keyword');

    $db = new Database();

    $results = $db->search($_GET('keyword'));

    
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Search</h1>

    <form action="search.php" method="GET">
        <input type="text" name="keyword">
        <input type="submit" value="submit">
    <?php if($result): ?>
        <?php
        if($result->num_rows > 0){
            while ($row = mysqli_fetch_assoc($result)){
                echo "preferred: " . $row['preferred'];
            }
            }else{
            echo "No results for " . $GET['keyword'];
        }
        ?>
        
        
    
    <?php endif; ?>
</body>
</html>
