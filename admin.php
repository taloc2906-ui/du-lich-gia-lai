<?php
session_start();

if(!isset($_SESSION['username'])){

    header("Location: login.php");

}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="admin-box">

    <h1>

        Xin chào
        <?php echo $_SESSION['username']; ?>

    </h1>

    <a href="logout.php">

        Đăng xuất

    </a>

</div>

</body>
</html>