<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "perseritje";

    try{
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    }catch(Exception $e){
        echo "Error: ".$e->getMessage();
    }
?>