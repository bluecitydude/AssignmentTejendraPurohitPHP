<?php
/**
 * Database Connection Module
 * 
 * Establishes a PDO connection to the MySQL database using credentials
 * stored in environment-like constants from secretVariable.php
 * 
 * @file connection.php
 * @version 1.0
 * @author tejendra
 * @global PDO $pdo Database connection object
 */

/**
 * storing secrets here for now, otherwise we will use .env and $_ENV and by $dotenv
 */
require_once "../Secrets/secretVariable.php";
$host=DB_HOST;
$db=DB_NAME;
$user=DB_USER;
$pass=DB_PASS;

try{
    $pdo=new PDO("mysql:host=$host;dbname=$db",$user,$pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    die("DB Error:".$e->getMessage());
}