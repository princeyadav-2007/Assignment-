<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
    <input type="text" name="name">
    <button type="submit" name="submit">submit</button>
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD']=="POST"&&isset($_POST['submit'])){
        $name=$_POST['name'];
        echo"Your name is ".$name;
    }
    ?>
</body>
</html>