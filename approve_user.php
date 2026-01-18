<?php
session_start();
include_once 'config.php';
// 仅限管理员访问
if (!isset($_SESSION['user_id']) || $_SESSION['ugroup'] != 'admin') {
    echo "<script>alert('您没有管理员权限！');location.href='login.php';</script>";
    exit;
}
// 获取用户ID并修改审核状态
$uid = intval($_GET['uid']);
if($uid > 0){
    $sql = "UPDATE users SET is_approved = 1 WHERE uid = {$uid}";
    mysqli_query($conn, $sql);
}
// 审核完成后返回用户列表
echo "<script>alert('用户审核通过！该用户现在可以设置短链接失效时间了');location.href='admin.php';</script>";
exit;
?>
