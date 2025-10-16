<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Asset/CSS/styleHome.css">
</head>
<body>
<header><h1>HEADER</h1></header>
<div class="konten">
    <aside>
        <ul>
            <li><a href="dashboard.php?page=user">USER</a></li>
        </ul>
    </aside>
    <main>
        <?php
        $page = $_GET['page'] ?? 'dash';
        if ($page == "dash") {
            include "dash.php";
        } else if ($page == "user") {
            include "user.php";
        }
        ?>

       
    </main>
</div>
</body>
</html>