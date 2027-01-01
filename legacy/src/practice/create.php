<?php
require __DIR__ .'/database.php';

$sql_location = 'select locations.id, locations.name from locations;';
$query_result = mysqli_query($db_connect,$sql_location);
$result_location = mysqli_fetch_all($query_result,MYSQLI_ASSOC);
$status = ['online', 'offline', 'maintenance'];
echo '<pre>';
var_dump($result_location);
echo '</pre>';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $insert_name = $_POST['name'];
    $insert_serial_num = $_POST['serial_number'];
    $insert_location = $_POST['location'];
    
    $status_var = $_POST['status'];
    $sql_status = 'INSERT INTO devices (name, serial_number, status, location_id) VALUES (?, ?, ?, ?)';
    $sql_prepare = mysqli_prepare($db_connect, $sql_status);
    mysqli_stmt_bind_param($sql_prepare,'sssi',$insert_name,$insert_serial_num,$status_var,$insert_location);
    mysqli_stmt_execute($sql_prepare);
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
    <form action="" method="post">
        <label for="name">
            name
            <input name= "name" type="text">
        </label>
        <label for="Serial number">
            <input name = "serial_number" type="text">
        </label>
        <label for="location">
        </label>
        <select name="location">
            <?php 
            foreach($result_location as $result) {
                echo '<option value ="';
                echo $result['id'];
                echo '">';
                echo $result['name'];
                echo '</option>';
            }
            ?>
        </select>

        <select name="status">
            <?php 
            foreach($status as $result) {
                echo '<option value ="';
                echo $result;
                echo '">';
                echo $result;
                echo '</option>';
            }
            ?>
        </select>

        <button type="submit">send</button>
    </form>
</body>
</html>