<?php 
$host = 'db';
$dbname = getenv('MYSQL_DATABASE') ?: 'db_restaurante';
$user = getenv('MYSQL_USER') ?: 'admin';
$pass = getenv('MYSQL_PASSWORD') ?: 'admin';

try{
$conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);

$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    die("Error de base de datos: " .  $e->getMessage());
}