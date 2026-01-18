<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once 'config.php';
$msg = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email    = trim($_POST['email']);
    
    if(empty($username) || empty($password) || empty($email)){
        $msg = '<span class="text-danger">用户名、密码、邮箱不能为空！</span>';
    }else{
        $check_sql = "SELECT * FROM users WHERE username = '{$username}' LIMIT 1";
        $check_res = mysqli_query($conn, $check_sql);
        
        if(mysqli_num_rows($check_res) > 0){
            $msg = '<span class="text-danger">用户名已存在，请更换！</span>';
        }else{
            // ✅✅✅ 终极修复：手动给reg_time传值，绕开数据库默认值限制，兼容所有低版本MySQL
            $now_time = date('Y-m-d H:i:s');
            $sql = "INSERT INTO users (username, password, email, ugroup, is_approved, reg_time) 
            VALUES ('{$username}', '{$password}', '{$email}', 'user', 0, '{$now_time}')";
            
            if(mysqli_query($conn, $sql)){
                $msg = '<span class="text-success">✅ 注册成功！请登录，等待管理员审核后可设置有效期</span>';
                $_POST = [];
            }else{
                $msg = '<span class="text-danger">注册失败：'.mysqli_error($conn).'</span>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户注册 - 短链接生成系统</title>
    <link rel="stylesheet" href="https://cdn.staticfile.org/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);padding: 50px 0;}
        .reg-box {max-width: 400px;background: white;padding: 30px;border-radius: 12px;box-shadow: 0 5px 20px rgba(0,0,0,0.1);margin: 0 auto;}
        .title {text-align: center;color: #2c3e50;margin-bottom: 25px;font-weight:700;}
        .form-control {height: 45px;margin-bottom:20px;}
        .btn-reg {width:100%;height:45px;background: #3498db;color:white;border:none;border-radius:8px;font-size:16px;font-weight:600;}
        .btn-reg:hover {background: #2980b9;}
        .login-link {text-align:center;margin-top:20px;}
        .login-link a {color:#3498db;text-decoration:none;}
        .login-link a:hover {text-decoration:underline;}
        .msg {text-align:center;margin-bottom:20px;font-size:16px;}
    </style>
</head>
<body>
    <div class="reg-box">
        <h3 class="title"><i class="fas fa-user-plus"></i> 用户注册</h3>
        <div class="msg"><?php echo $msg; ?></div>
        <form method="POST">
            <input type="text" name="username" class="form-control" placeholder="请输入用户名" required value="<?php echo isset($_POST['username'])?$_POST['username']:'';?>">
            <input type="password" name="password" class="form-control" placeholder="请输入密码" required>
            <input type="email" name="email" class="form-control" placeholder="请输入邮箱" required value="<?php echo isset($_POST['email'])?$_POST['email']:'';?>">
            <button type="submit" class="btn-reg">立即注册</button>
        </form>
        <div class="login-link">已有账号？<a href="login.php">点击登录</a></div>
    </div>
</body>
</html>