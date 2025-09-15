<?php
include("connect.php");
session_start();

if (!isset($_SESSION["mySession"])) {
    header("Location: login.php");
    exit();
}

$tukhoa = "";
if(isset($_POST["btTim"])){
    $tukhoa = $_POST["tukhoa"];
}

$sql = "select DonHang.id, KhachHang.hovaten, trangthai, khuyenmai, ngayban, ngaygiaohang, ghichu
        from DonHang
        inner join KhachHang on DonHang.khachhang_id = KhachHang.id
        where khachhang.hovaten like '%$tukhoa%'";

$result = mysqli_query($conn, $sql);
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
            color: white;
            text-align: center;
        }
        footer{
            position: fixed;
            bottom: 0;
            width: 100%;
            padding: 10px;
            color: white;
            text-align: center;
        }
        nav{
            background-color: gray;
        }
        nav a{
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            display: inline-block;
        }
        nav a:hover{
            background-color: black;
        }
    </style>
</head>
<body>
    <header class = "bg-primary">
        <h2>Quản Lý Đơn Hàng</h2>
    </header>
    
    <nav>
        <a href="index.php">Trang chu</a>
        <a href="Cau1.png">Anh Cau 1</a>
        <a href="logout.php" style="float: right">Dang Xuat</a>
    </nav>
    
    <center>
    <div class="row mt-4 justify-content-center" style="width: 600px">
    <form action="index.php" method="post" class="d-flex align-items-center">
        <label for="tukhoa" class="col-form-label me-2">Tìm kiếm khách hàng</label>
        <input type="text" class="form-control me-2" style="width: 250px;" name="tukhoa">
        <button type="submit" class="btn btn-primary" name="btTim">Tìm kiếm</button>
    </form>
    </div>


    <div class = "m-4">
        <a href="add.php"><button type = "submit" class = "btn btn-success" name = "btThem">Thêm đơn hàng</button></a>
    </div>

    <div class = "mt-4 card shadow p-3" style = "width: 80%">
        
        <table class = "table">
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Khach Hang</td>
                    <td>Trang Thai</td>
                    <td>Khuyen Mai</td>
                    <td>Ngay Ban</td>
                    <td>Ngay Giao Hang</td>
                    <td>Ghi Chu</td>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($result) > 0) :
                    while($row = mysqli_fetch_assoc($result)) {?>
                        <tr>
                            <td><?php echo $row['id']?></td>
                            <td><?php echo $row['hovaten']?></td>
                            <td><?php echo $row['trangthai']?></td>
                            <td><?php echo $row['khuyenmai']?></td>
                            <td><?php echo $row['ngayban']?></td>
                            <td><?php echo $row['ngaygiaohang']?></td>
                            <td><?php echo $row['ghichu']?></td>
                        </tr>
                    <?php }?>
                <?php else:?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Khong tim thay don hang nao</td>
                    </tr>
                <?php endif;?>
            </tbody>
        </table>
    </div>
    </center>
    <footer class = "bg-primary">
        <h5>96126- Nguyễn Quốc Hùng - N01 | Người đăng nhập : <?php echo $_SESSION['mySession']?></h5>
    </footer>
</body>
</html>