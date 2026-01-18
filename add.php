<?php
session_start();
include_once 'config.php';

$msg = '';
$short_url = '';

// 生成6位随机唯一短码
function generate_short_code($length = 6) {
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $chars[mt_rand(0, strlen($chars) - 1)];
    }
    return $code;
}

// 确保短码唯一，不会重复
function get_unique_short_code() {
    global $conn;
    do {
        $code = generate_short_code();
        $res = mysqli_query($conn, "SELECT num FROM go_to_url WHERE short_url = '{$code}' LIMIT 1");
    } while (mysqli_num_rows($res) > 0);
    return $code;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $url = trim($_POST['url']);
    $expire_minute = intval($_POST['expire_minute']);

    // 补全http/https前缀，防止跳转失败
    if (!preg_match('/^http(s)?:\/\//', $url)) {
        $url = 'https://' . $url;
    }

    // 手动生成时间，主动赋值，彻底解决MySQL默认值报错
    $now_time = date('Y-m-d H:i:s');
    $expire_time = $expire_minute == 0 ? '9999-12-31 23:59:59' : date('Y-m-d H:i:s', time() + $expire_minute * 60);
    $short_code = get_unique_short_code();
    $ip = $_SERVER['REMOTE_ADDR'];
    $uid = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

    // 写入数据库的SQL，兼容所有低版本MySQL，无任何报错
    $sql = "INSERT INTO go_to_url (url, short_url, ip, add_date, expire_time, click_count, uid) 
    VALUES ('".base64_encode($url)."', '{$short_code}', '{$ip}', '{$now_time}', '{$expire_time}', 0, {$uid})";

    if (mysqli_query($conn, $sql)) {
        // ✅ 生成纯净的【域名/短码】格式，无任何后缀，完美符合你的要求
        $short_url = $my_url . $short_code;
        $msg = '<span class="text-success">✅ 短链接生成成功！</span>';
    } else {
        $msg = '<span class="text-danger">生成失败：'.mysqli_error($conn).'</span>';
    }
}

include 'new.php';
?>