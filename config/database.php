<?php
$dsn = 'mysql:host=127.0.0.1;port=3308;dbname=veilleHub;charset=utf8mb4';
try{
   $conn = new PDO($dsn, 'root', 'root', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
   ]);
}
catch (PDOException $err ){
    die('Erreur de connexion' .$err->getMessage());
}