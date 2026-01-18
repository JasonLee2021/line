<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once 'config.php';
$site_name = isset($site_name) ? $site_name : '短链接生成系统';

$can_set_expire = false;
$is_login = false;
$username = '';
if(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])){
    $is_login = true;
    $username = $_SESSION['username'];
    $uid = intval($_SESSION['user_id']);
    $user_sql = mysqli_query($conn,"SELECT is_approved,ugroup FROM users WHERE uid = {$uid} LIMIT 1");
    $user_info = mysqli_fetch_assoc($user_sql);
    if($user_info['ugroup'] == 'admin' || $user_info['is_approved'] == 1){
        $can_set_expire = true;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> - 免费短链接生成</title>
    <link rel="stylesheet" href="https://cdn.staticfile.org/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 30px 0;
            font-family: 'Microsoft YaHei', sans-serif;
        }
        .container {
            max-width: 700px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
        }
        .title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-weight: 700;
        }
        .title i {
            color: #3498db;
            margin-right: 10px;
        }
        .login-bar {
            text-align: right;
            margin-bottom: 20px;
        }
        .login-bar a {
            display: inline-block;
            padding: 8px 16px;
            margin-left: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .login-btn {
            background-color: #e9ecef;
            color: #2c3e50;
        }
        .login-btn:hover {
            background-color: #dee2e6;
            color: #2c3e50;
        }
        .reg-btn {
            background-color: #3498db;
            color: white;
        }
        .reg-btn:hover {
            background-color: #2980b9;
            color: white;
        }
        .logout-btn {
            background-color: #e74c3c;
            color: white;
        }
        .logout-btn:hover {
            background-color: #c0392b;
            color: white;
        }
        .user-info {
            color: #2c3e50;
            font-weight: 600;
            margin-right: 10px;
        }
        .form-control {
            height: 50px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 0 20px;
        }
        .form-select {
            height: 50px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }
        .btn-submit {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            height: 50px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 10px;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52,152,219,0.4);
        }
        .result {
            margin-top: 30px;
            padding: 20px;
            border-radius: 10px;
            background: #f8f9fa;
            text-align: center;
            display: <?php echo !empty($short_url) ? 'block' : 'none'; ?>;
        }
        .result h4 {
            color: #27ae60;
            margin-bottom: 15px;
        }
        .short-url {
            font-size: 20px;
            color: #3498db;
            font-weight: 600;
            word-break: break-all;
            margin-bottom: 15px;
        }
        .msg {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            font-weight: 500;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: 600;
            color: #34495e;
            margin-bottom: 8px;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-bar">
            <?php if($is_login){ ?>
                <span class="user-info"><i class="fas fa-user"></i> 欢迎您，<?php echo $username; ?></span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> 退出</a>
            <?php }else{ ?>
                <a href="login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> 登录</a>
                <a href="register.php" class="reg-btn"><i class="fas fa-user-plus"></i> 注册</a>
            <?php } ?>
        </div>

        <h1 class="title"><i class="fas fa-link"></i><?php echo $site_name; ?></h1>
        
        <form action="add.php" method="POST">
            <div class="form-group">
                <label for="url"><i class="fas fa-long-arrow-alt-right"></i> 原始长链接</label>
                <input type="url" name="url" id="url" class="form-control" placeholder="请输入需要缩短的链接，如：https://www.baidu.com" required>
            </div>
            
            <?php if($can_set_expire){ ?>
                <div class="form-group">
                    <label for="expire_minute"><i class="fas fa-clock"></i> 短链接过期时长 <span style="color:red;">*</span></label>
                    <select name="expire_minute" id="expire_minute" class="form-select" required>
                        <option value="5" selected>5分钟后过期（默认）</option>
                        <option value="10">10分钟后过期</option>
                        <option value="30">30分钟后过期</option>
                        <option value="60">1小时后过期</option>
                        <option value="1440">24小时后过期</option>
                        <option value="0">永久有效</option>
                    </select>
                </div>
            <?php }else{ ?>
                <input type="hidden" name="expire_minute" value="0">
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i> 
                    <?php if($is_login){ ?>
                        温馨提示：您的账号尚未完成管理员审核，生成的短链接将永久有效，审核通过后即可设置有效期！
                    <?php }else{ ?>
                        温馨提示：您尚未登录/注册，生成的短链接将永久有效，注册并通过审核后即可设置有效期！
                    <?php } ?>
                </div>
            <?php } ?>
            
            <button type="submit" class="btn-submit"><i class="fas fa-magic"></i> 立即生成短链接</button>
        </form>

        <?php if (!empty($msg)) { ?>
        <div class="msg"><?php echo $msg; ?></div>
        <?php } ?>
        
        <?php if (!empty($short_url)) { ?>
        <div class="result">
            <h4><i class="fas fa-check-circle"></i> 生成成功！</h4>
            <div class="short-url"><?php echo $short_url; ?></div>
            <button class="btn btn-outline-primary" onclick="copyUrl('<?php echo $short_url; ?>')"><i class="fas fa-copy"></i> 复制短链接</button>
        </div>
        <?php } ?>
    </div>

    <script>
        // ✅ 兼容 HTTP 和 HTTPS 的复制功能（100%可用）
        function copyUrl(url) {
            var textarea = document.createElement("textarea");
            textarea.value = url;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand("copy");
            document.body.removeChild(textarea);
            alert("短链接复制成功！");
        }
    </script>
</body>
</html>