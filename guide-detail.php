<?php

$title = $_GET['title'];

$content = "";

if($title == "mua-dep"){

    $heading = "Nên đi Gia Lai mùa nào đẹp nhất?";

    $content = "
    Thời điểm đẹp nhất để du lịch Gia Lai là từ tháng 11 đến tháng 3.
    
    Đây là lúc thời tiết mát mẻ, khô ráo và cực kỳ thích hợp để khám phá thiên nhiên.

    Đặc biệt cuối năm có mùa hoa dã quỳ ở Chư Đăng Ya rất đẹp.

    Nếu thích biển Quy Nhơn thì nên đi từ tháng 1 đến tháng 8.
    ";

}

else if($title == "chi-phi"){

    $heading = "Chi phí du lịch Gia Lai";

    $content = "
    Trung bình một chuyến đi Gia Lai 2 ngày 1 đêm sẽ dao động:

    - Sinh viên: 1 - 2 triệu
    - Du lịch thoải mái: 3 - 5 triệu

    Nếu đi nhóm sẽ tiết kiệm hơn rất nhiều.
    ";

}

else if($title == "checklist"){

    $heading = "Checklist đồ dùng cần mang";

    $content = "
    - Áo khoác mỏng
    - Kem chống nắng
    - Giày thể thao
    - Sạc dự phòng
    - Máy ảnh
    - Dép đi biển
    ";

}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

<?php echo $heading; ?>

</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<section class="guide-detail">

<div class="guide-box">

<h1>

<?php echo $heading; ?>

</h1>

<p>

<?php echo nl2br($content); ?>

</p>

<a href="index.php">

← Quay lại

</a>

</div>

</section>

</body>

</html>