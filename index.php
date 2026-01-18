<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once 'config.php';

// 兼容锚点形式的短码：域名/#短码
$short_code = '';
if(!empty($_GET['dest'])){
    $short_code = trim($_GET['dest']);
}else if(!empty($_SERVER['REQUEST_URI'])){
    $uri = trim($_SERVER['REQUEST_URI'], '/');
    if(strpos($uri, '#') !== false){
        $short_code = substr($uri, strpos($uri, '#')+1);
    }else{
        $short_code = $uri;
    }
}

// 无短码参数，跳转首页
if (empty($short_code)) {
    echo "<script>alert('短链接参数不能为空！');location.href='new.php';</script>";
    exit;
}

$short_code = trim($short_code);
// 查询短链接信息
$sql = "SELECT num, url, expire_time FROM go_to_url WHERE short_url = '{$short_code}' LIMIT 1";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    
    // PHP时间戳判断过期，兼容所有低版本MySQL
    $expire_time = strtotime($row['expire_time']);
    $now_time    = time();
    
    if ($expire_time < $now_time) {
        echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>链接失效</title><link rel="stylesheet" href="https://cdn.staticfile.org/bootstrap/5.3.0/css/bootstrap.min.css"></head><body><div class="container mt-5 text-center"><h2 class="text-danger"><i class="fas fa-exclamation-circle"></i> 该短链接已过期！</h2><a href="new.php" class="btn btn-primary mt-3">返回生成新链接</a></div></body></html>';
        exit;
    }

    // 解码原始链接并强制跳转，解决所有跳转异常
    $original_url = @base64_decode($row['url']);
    if(empty($original_url) || !preg_match('/^http(s)?:\/\//', $original_url)){
        echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>链接无效</title><link rel="stylesheet" href="https://cdn.staticfile.org/bootstrap/5.3.0/css/bootstrap.min.css"></head><body><div class="container mt-5 text-center"><h2 class="text-danger"><i class="fas fa-exclamation-circle"></i> 原始链接无效！</h2><a href="new.php" class="btn btn-primary mt-3">返回生成新链接</a></div></body></html>';
        exit;
    }
    // 更新点击量
    mysqli_query($conn, "UPDATE go_to_url SET click_count = click_count + 1 WHERE num = {$row['num']}");
    // 立即跳转，无缓存，兼容所有浏览器
    header("Location: {$original_url}", true, 302);
    exit;
} else {
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>链接不存在</title><link rel="stylesheet" href="https://cdn.staticfile.org/bootstrap/5.3.0/css/bootstrap.min.css"></head><body><div class="container mt-5 text-center"><h2 class="text-danger"><i class="fas fa-exclamation-circle"></i> 该短链接不存在！</h2><a href="new.php" class="btn btn-primary mt-3">返回生成新链接</a></div></body></html>';
    exit;
}
?>