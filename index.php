<?php 
session_start();
if(!isset($_SESSION['user'])){
    echo "<script>
        window.location.href='login.html';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <title>Dashboard</title>
</head>
<body>
        <h1 id="greetings"></h1><br>
        <button type="button" id="logout">Logout</button>
</body>
<script>
    $(document).ready(function(){
        $.ajax({
            url:"users/getUser.php",
            type:"GET",
            dataType:"json",
            
            success:function(response){
                if(response.status==="success"){
                    let user=response.data;
                    $("#greetings").text("Welcome "+user.first_name);
                }
                else{
                    window.location.href='login.html';
                }
            },
            error:function(err){
                console.log(err.responseText);
            }
        });
    });

    $("#logout").on('click',function(){
        $.ajax({
            url:'users/logoutUser.php',
            type:"POST",
            dataType:'json',
            success:function(response){
                if(response.status==='success'){
                    window.location.href='login.html';
                }
            }
    })
    });
</script>
</html>