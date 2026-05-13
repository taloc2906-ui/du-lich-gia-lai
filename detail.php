<?php
include "connect.php";

$id = $_GET['id'];

$sql = "SELECT * FROM places WHERE id=$id";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

    <title>
        <?php echo $row['title']; ?>
    </title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="admin-box">

    <img src="<?php echo $row['image']; ?>"
         width="100%">

    <h1>
        <?php echo $row['title']; ?>
    </h1>

    <p>
        <?php echo $row['description']; ?>
    </p>

    <br>

    <p>
        Khu vực:
        <?php echo $row['location']; ?>
    </p>

    <a class="btn"
       href="index.php">

        Quay lại

    </a>

</div>

</body>
</html>