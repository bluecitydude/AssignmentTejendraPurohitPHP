<?php
    session_start();
    require_once "Users.php";
    require_once "connection.php";
    header('Content-Type: application/json');

    $user=Users::getUser($pdo);
    if($user){
        echo json_encode(["status"=>'success','data'=>$user]);
    }
    else{
        echo json_encode(["status"=>"failed","message"=>"not logged in"]);
    }