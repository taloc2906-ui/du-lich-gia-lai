<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "dulich_db"
);

if(!$conn){
    die("Kết nối thất bại");
}

?>