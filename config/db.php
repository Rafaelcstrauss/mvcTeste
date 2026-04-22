<?php
$host = "localhost";
$user = "root";
$banco = "testemvc";
$pass = "";


try{
    $pdo = new PDO("mysql:host=$host; dbname=$banco", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    die("erro ao conectar". $e->getMessage());
}


?>