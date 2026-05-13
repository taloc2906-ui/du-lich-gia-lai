<?php

include "connect.php";

$sql = "SELECT * FROM places";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Du lịch Gia Lai - Bình Định
    </title>

    <!-- CSS -->

    <link rel="stylesheet"
          href="style.css">

    <!-- GOOGLE FONT -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- ICON -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- HEADER -->

<header>

    <div class="logo">

        <i class="fa-solid fa-mountain-sun"></i>

        Gia Lai Travel

    </div>

    <nav>

        <a href="">
            Trang chủ
        </a>

        <a href="#places">
            Địa điểm
        </a>

        <a href="#guide">
            Cẩm nang
        </a>

        <a href="#booking">
            Booking
        </a>

        <a href="">
            Liên hệ
        </a>

    </nav>

</header>

<!-- HERO -->

<section class="hero">

    <div class="hero-left">

        <span>
            CẨM NANG BẢN ĐỊA
        </span>

        <h1>
            Du lịch Gia Lai - Bình Định
        </h1>

        <p>

            Khám phá vùng đất từ đại ngàn Tây Nguyên
            đến biển xanh Quy Nhơn đầy nắng gió.

        </p>

        <div class="hero-button">

            <button class="btn-green">

                <i class="fa-solid fa-location-dot"></i>

                Khám phá ngay

            </button>

            <button class="btn-white">

                <i class="fa-regular fa-calendar"></i>

                Xem lịch trình

            </button>

        </div>

    </div>

    <div class="hero-right">

        <div class="topic-box">

            <h2>
                Chủ đề nổi bật
            </h2>

            <ul>

                <li>Thiên nhiên</li>

                <li>Biển đảo</li>

                <li>Ẩm thực</li>

                <li>Văn hóa</li>

                <li>Cà phê</li>

            </ul>

        </div>

    </div>

</section>

<!-- PLACES -->

<section id="places">

    <div class="section-header">

        <h1>
            Địa điểm được yêu thích
        </h1>

        <a href="">
            Xem tất cả
        </a>

    </div>

    <div class="card-container">

        <?php
        while($row = mysqli_fetch_assoc($result)){
        ?>

        <div class="card">

            <img src="<?php echo $row['image']; ?>">

            <div class="card-content">

                <h2>
                    <?php echo $row['title']; ?>
                </h2>

                <p>
                    <?php echo $row['description']; ?>
                </p>

                <div class="card-bottom">

                    <span>
                        ⭐ <?php echo $row['rating']; ?>
                    </span>

                    <button>
                        <?php echo $row['location']; ?>
                    </button>

                </div>

            </div>

        </div>

        <?php
        }
        ?>

    </div>

</section>

<!-- GUIDE -->

<section class="guide"
         id="guide">

    <div class="guide-left">

        <h1>
            Cẩm nang du lịch mới
        </h1>

        <div class="guide-item">

            <h2>
                Nên đi Gia Lai mùa nào đẹp nhất?
            </h2>

            <p>
                Gợi ý thời điểm phù hợp theo từng mùa.
            </p>

        </div>

        <div class="guide-item">

            <h2>
                Chi phí du lịch bao nhiêu?
            </h2>

            <p>
                Ước tính chi phí cho từng hành trình.
            </p>

        </div>

        <div class="guide-item">

            <h2>
                Checklist đồ dùng cần mang
            </h2>

            <p>
                Danh sách vật dụng nên chuẩn bị.
            </p>

        </div>

    </div>

    <div class="guide-right">

        <h1>
            Lịch trình gợi ý
        </h1>

        <div class="guide-item">

            <h2>
                Lịch trình 1 ngày Pleiku
            </h2>

            <p>
                Khám phá các địa điểm nổi bật.
            </p>

        </div>

        <div class="guide-item">

            <h2>
                2 ngày 1 đêm Gia Lai
            </h2>

            <p>
                Kết hợp thiên nhiên và ẩm thực.
            </p>

        </div>

        <div class="guide-item">

            <h2>
                Tour biển Quy Nhơn
            </h2>

            <p>
                Trải nghiệm biển xanh tuyệt đẹp.
            </p>

        </div>

    </div>

</section>

<!-- BOOKING -->

<section class="booking"
         id="booking">

    <h1>
        Đặt phòng khách sạn
    </h1>

    <form>

        <input type="text"
               placeholder="Họ và tên">

        <input type="text"
               placeholder="Số điện thoại">

        <select>

            <option>
                Phòng đơn
            </option>

            <option>
                Phòng đôi
            </option>

            <option>
                Villa biển
            </option>

        </select>

        <button>

            Đặt ngay

        </button>

    </form>

</section>

<!-- FOOTER -->

<footer>

    <h2>
        Gia Lai Travel
    </h2>

    <p>
        Website môn Lập trình ứng dụng Web
    </p>

</footer>

<script src="script.js"></script>

</body>

</html>