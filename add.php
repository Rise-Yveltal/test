<?php
include("connect.php");

if(isset($_POST["btThem"])){
    $id = $_POST["id"];
    $khachhang = $_POST["khachhang"];
    $trangthai = $_POST["trangthai"];
    $khuyenmai = $_POST["khuyenmai"];
    $ngayban = $_POST["ngayban"];
    $ngaygiaohang   = $_POST["ngaygiaohang"];
    $ghichu = $_POST["ghichu"];

    $sql = "insert into DonHang(id, khachhang_id, trangthai, khuyenmai, ngayban, ngaygiaohang, ghichu)
            values($id, $khachhang, $trangthai, $khuyenmai, $ngayban, $ngaygiaohang, $ghichu)";

    if(mysqli_query($conn, $sql)){
        header("Location: index.php");
        exit();
    }else{
        
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

    <title>Main</title>
    <style>
        html, body{
            margin: 0;
            padding: 0;
            height: 100%;
        }
        header{
            padding: 10px;
            background-color: blue;
            color: white;
            text-align: center;
        }
        footer{
            position: fixed;
            bottom: 0;
            width: 100%;
            padding: 10px;
            background-color: blue;
            color: white;
            text-align: center;
        }
        nav{
            background-color: black;
        }
        nav a{
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            display: inline-block;
        }
        nav a: hover{
            background-color: red;
        }
        .table{
            width: 80%;
        }
        form {
            width: 500px;
            box-shadow: 0;
        }
    </style>
</head>
<body>
    <header>
        Quan Ly Don Hang
    </header>
    
    <nav>
        <a href="index.php">Trang chu</a>
        <a href="cau1.php">Anh Cau 1</a>
        <a href="logout.php" style="float: right">Dang Xuat</a>
    </nav>
    
    <center>
    <div class="container mt-4 d-flex justify-content-center">
    <div class="card shadow p-4" style="width: 600px;">
        <h5 class="text-center mb-4">Thêm Đơn Hàng Mới</h5>
        <form action="add.php" method="post">
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="id">ID</label>
                <div class="col-8">
                    <input type="text" class="form-control" name="id" id="id">
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="khachhang">Khách Hàng</label>
                <div class="col-8">
                    <input type="text" class="form-control" name="khachhang" id="khachhang">
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="trangthai">Trạng Thái</label>
                <div class="col-8">
                    <input type="text" class="form-control" name="trangthai" id="trangthai">
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="khuyenmai">Khuyến Mãi</label>
                <div class="col-8">
                    <input type="text" class="form-control" name="khuyenmai" id="khuyenmai">
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="ngayban">Ngày Bán</label>
                <div class="col-8">
                    <input type="date" class="form-control" name="ngayban" id="ngayban">
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="ngaygiaohang">Ngày Giao Hàng</label>
                <div class="col-8">
                    <input type="date" class="form-control" name="ngaygiaohang" id="ngaygiaohang">
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="ghichu">Ghi Chú</label>
                <div class="col-8">
                    <input type="text" class="form-control" name="ghichu" id="ghichu">
                </div>
            </div>
            <div class="text-center">
                <button type="submit" name="btThem" class="btn btn-primary px-4">Thêm</button>
            </div>
        </form>
    </div>
</div>

    </center>
    <footer>
        <p>96126 - Nguyen Quoc Hung - N01</p>
        <p></p>
    </footer>
</body>
</html>