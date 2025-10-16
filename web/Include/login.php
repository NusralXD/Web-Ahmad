<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Asset/CSS/styleHome.css">
</head>
<body>
    <?php
        $user = $_POST ['user'];

        if($user == "admin"){
            echo "welcome admin";
        }
        else {
            echo "tidak terdefinisi";
        }
    ?>
</body>
</html>