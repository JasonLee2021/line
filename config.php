<?php
// 数据库配置 - 修正后 必成功版本
$db_host = "localhost"; // 固定不变，不用改
$db_user = "你的数据库名"; // 你的数据库用户名，不用改
$db_pass = "你的数据库密码"; // 填写你自己的数据库密码，原样复制，不要改字符
$db_name = "数据库名"; // ✅ 情保持与数据库一致

// 创建数据库连接
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// 检测连接
if (!$conn) {
    die("数据库连接失败: " . mysqli_connect_error());
}

// 网站域名配置 - 必须结尾带 / 
$my_url = "你自己的域名/"; // 改成你自己的域名，比如 http://www.xxx.com/
?>