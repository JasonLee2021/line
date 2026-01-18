<?php
session_start();
include_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['ugroup'] != 'admin') {
    echo "<script>alert('您没有管理员权限！');location.href='login.php';</script>";
    exit;
}
$uid = intval($_GET['uid']);
if($uid > 0){
    $sql = "DELETE FROM users WHERE uid = {$uid}";
    mysqli_query($conn, $sql);
}
echo "<script>alert('用户删除成功');location.href='admin.php';</script>";
exit;
?>