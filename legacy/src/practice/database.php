<?php
$db_host = getenv('DB_HOST');
$db_name = getenv('DB_NAME');
$db_user = getenv('DB_USER');
$db_password = getenv('DB_PASSWORD');

$db_connect = mysqli_connect($db_host,$db_user,$db_password,$db_name);

