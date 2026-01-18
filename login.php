<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once 'config.php';
$msg = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $msg = '<span class="text-danger">用户名和密码不能为空！</span>';
    }else{
        $sql = "SELECT * FROM users WHERE username = '{$username}' LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if(mysqli_num_rows($res) > 0){
            $row = mysqli_fetch_assoc($res);
            if($password == $row['password']){
                $_SESSION['user_id'] = $row['uid'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['ugroup'] = $row['ugroup'];
                
                if($row['ugroup'] == 'admin'){
                    echo "<script>alert('管理员登录成功！');location.href='admin.php';</script>";
                }else{
                    echo "<script>alert('登录成功！');location.href='new.php';</script>";
                }
                exit;
            }else{
                $msg = '<span class="text-danger">密码错误，请重试！</span>';
            }
        }else{
            $msg = '<span class="text-danger">用户名不存在！</span>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户登录 - 短链接生成系统</title>
    <link rel="stylesheet" href="https://cdn.staticfile.org/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);padding: 50px 0;}
        .login-box {max-width: 400px;background: white;padding: 30px;border-radius: 12px;box-shadow: 0 5px 20px rgba(0,0,0,0.1);margin: 0 auto;}
        .title {text-align: center;color: #2c3e50;margin-bottom: 25px;font-weight:700;}
        .form-control {height: 45px;margin-bottom:20px;}
        .btn-login {width:100%;height:45px;background: #3498db;color:white;border:none;border-radius:8px;font-size:16px;font-weight:600;}
        .btn-login:hover {background: #2980b9;}
        .reg-link {text-align:center;margin-top:20px;}
        .reg-link a {color:#3498db;text-decoration:none;}
        .reg-link a:hover {text-decoration:underline;}
        .msg {text-align:center;margin-bottom:20px;font-size:16px;}
    </style>
</head>
<body>
    <div class="login-box">
        <h3 class="title"><i class="fas fa-sign-in-alt"></i> 用户登录</h3>
        <div class="msg"><?php echo $msg; ?></div>
        <form method="POST">
            <input type="text" name="username" class="form-control" placeholder="请输入用户名" required>
            <input type="password" name="password" class="form-control" placeholder="请输入密码" required>
            <button type="submit" class="btn-login">立即登录</button>
        </form>
        <div class="reg-link">还没有账号？<a href="register.php">点击注册</a></div>
    </div>
</body>
</html>