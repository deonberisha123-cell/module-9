<?php
    $server = "localhost";
    $user = "root";
    $dbname = "orik";
    $pass = "";

    try{
        $conn = New PDO("mysql:host=$server;dbname=$dbname",$user,$pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOExeption $e){
        echo "error:" .$e->getMessage();
    }


?>