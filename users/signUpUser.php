<?php
/**
 * User Sign-Up Handler
 * 
 * Processes user registration requests via POST
 * Validates and sanitizes user input
 * Creates new user account with hashed password
 * Returns JSON response with status and messages
 * 
 * @file signUpUser.php
 * @version 1.0
 * @author tejendra
 * @method POST
 * @param string first_name User's first name
 * @param string last_name User's last name
 * @param string country_code Country code
 * @param string phone Phone number
 * @param string email User's email address
 * @param string password User's password (will be hashed)
 * @returns JSON {"status": "success"} or {"status": "error", "message": "..."}
 */

use Exception as GlobalException;

header('Content-Type: application/json');
    require_once "Users.php";
    require_once "connection.php";
    
    $first_name=filter_input(INPUT_POST,'first_name',FILTER_SANITIZE_SPECIAL_CHARS);
    $last_name=filter_input(INPUT_POST,'last_name',FILTER_SANITIZE_SPECIAL_CHARS);
    $country_code=$_POST['country_code'];

    $phone=$_POST['phone'];

    $email=filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL);
   $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if(!$email){
    echo json_encode(["status"=>"error","message"=>"Invalid email"]);
    exit;
}

    $password=filter_input(INPUT_POST,'password',FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password=filter_input(INPUT_POST,'password');

    $password=password_hash($password,PASSWORD_ARGON2I);

    $user=new Users($pdo,$first_name,$last_name,$email,$country_code,$phone,$password);
    
    try{
        if($user->insertUser()){
            echo json_encode(["status"=>"success"]);
        }
        else{
            echo json_encode(["error"=>"error"]);
        }
    }
    catch(GlobalException $e){
            echo json_encode(["error"=>"{$e}"]);
    }
    