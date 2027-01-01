<?php
require __DIR__ . '/database.php';

$sql_query = 'SELECT * FROM devices;';
$result = mysqli_query($db_connect, $sql_query);
$prepared_result = mysqli_fetch_all($result , MYSQLI_ASSOC);
echo '<pre>'; 
var_dump($prepared_result);
echo '</pre>';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        foreach($prepared_result as $p_result) {
            echo '<div>';
            echo $p_result['id'];
            echo $p_result['name'];
            echo $p_result['serial_number'];
            echo $p_result['status'];
            echo '<a href = "create.php';
            echo '"> add</a>';
            echo '<a href = "delete.php?id=' .$p_result['id'];
            echo '"> delete</a>';
            echo '</div>';
        } 
    ?>
</body>
</html>