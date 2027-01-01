<?php
class Database {
    private $connection;

    public function __construct()
    {
       $host = getenv('DB_HOST');
       $port = getenv('DB_PORT');
       $db_name = getenv('DB_NAME');
       $db_user = getenv('DB_USER');
       $db_password = getenv('DB_PASSWORD');

       $this-> connection = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db_name",$db_user,$db_password
       );
    }

    public function get_connection() {
        return $this -> connection;
    }
} 
?>