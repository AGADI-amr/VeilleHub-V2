<?php
class Database {
  public function connecter(): PDO {
try {
return new PDO('mysql:host=127.0.0.1;port=3308;dbname=veilleHub;charset=utf8mb4',
'root', 'root', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]); 
    }
catch (PDOException $err ){
    die('Erreur de connexion' .$err->getMessage());
    }
  } 
}
