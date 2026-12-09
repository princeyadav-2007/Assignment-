<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="GET">
    <input type="text" name="name">
    <button type="submit" name="submit">submit</button>
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD']=="GET"&&isset($_GET['submit'])){
        $name=$_GET['name'];
        echo"Your name is ".$name;
    }
    ?>
</body>
</html>