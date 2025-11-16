<?php 

try {
    $con = new PDO("mysql:host=localhost;dbname=pharmacie;charset=utf8", "root", "");
} catch (PDOException $e) {
    die("Error : ".$e->getMessage());
}

?>