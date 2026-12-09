<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
    <input type="Password" name="password" placeholder="password">
    <input type="password" name="confirm" placeholder="confirm-password">
    <button type="submit" name="submit"> Submit</button>
</form>
<?php
if($_SERVER['REQUEST_METHOD']=="POST"&&isset($_POST['submit'])){
    $password=$_POST['password'];
    $confirm=$_POST['confirm'];
    if(empty($password) || empty($confirm)){
        echo"error";
    }
    elseif(strlen($password)<6){
        echo"password atleat 6 character";
    }
    elseif($password != $confirm){
        echo"password doesn't match";
    }else{
        echo"password accepted susseccfully";
    }
}
?>
</body>
</html>
