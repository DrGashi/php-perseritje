<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "perseritje";

    try{
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $sql = "CREATE DATABASE perseritje;
                CREATE TABLE table1(
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    name VARCHAR(255),
                    surname VARCHAR(255)
                )";
        $conn->exec($sql);
    }catch(Exception $e){
        echo "Error: ".$e->getMessage();
    }
?>