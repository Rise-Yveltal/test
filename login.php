<?php
include("connect.php");
session_start();

if (isset($_SESSION["mySession"])) {
    header("Location: index.php");
    exit();
}

if(isset($_POST["btLog"])){
    $user = $_POST["user"];
    $pass = $_POST["pass"];
    

    $sql = "select * from User where username = '$user' and matkhau = '$pass'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['mySession'] = $row['tendaydu'];
        header('Location: index.php');
        exit();
    }
    else{
        echo "<script>alert('Tài khoản hoặc mật khẩu không đúng')</script>";     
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

    <title>Login</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(135deg, blue, white);
            display: flex;
            justify-items: center;
            align-items: center;
        }
        
    </style>
</head>
<body>
    
    <div class="container d-flex justify-content-center">
    <div class="card shadow p-4" style="width: 450px;">
        <h5 class="text-center mb-4">Đăng nhập</h5>
        <form action="login.php" method="post">
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="user">Tên đăng nhập</label>
                <div class="col-8">
                    <input type="text" class="form-control" name="user" id="user">
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-4 col-form-label" for="pass">Mật khẩu</label>
                <div class="col-8">
                    <input type="text" class="form-control" name="pass" id="pass">
                </div>
            </div>
            
            <div class="text-center">
                <button type="submit" name="btLog" class="btn btn-primary px-4">Đăng nhập</button>
            </div>
        </form>
    </div>
    </div>

</body>
</html>