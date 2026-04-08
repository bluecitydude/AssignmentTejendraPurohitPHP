<?php
    session_start();
    header('Content-Type: application/json');
    require_once "Users.php";
    require_once "connection.php";

    $email=filter_input(INPUT_POST,'email',FILTER_VALIDATE_EMAIL);

    if(!$email){
        echo json_encode(['status'=>'error','message'=>'invalid email']);
        exit;
    }

    $password=$_POST['password'];

    if(Users::login($pdo,$email,$password)){
        echo json_encode(['status'=>'success',"message"=>'login successful']);
    }
    else{
        echo json_encode(["status"=>'error','message'=>"Invalid Credentials"]);
    }
