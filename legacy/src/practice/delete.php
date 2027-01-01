<?php
require __DIR__ .'/database.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $delete_query = 'DELETE FROM devices WHERE id = ?';
    $delete_prepare = mysqli_prepare($db_connect, $delete_query);
    mysqli_stmt_bind_param($delete_prepare,'i',$id);
    mysqli_stmt_execute($delete_prepare);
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
        <label for="id">
            the id
            <input name= "id" type="text">
        </label>
        <button type="submit">send</button>
    </form>
</body>
</html>