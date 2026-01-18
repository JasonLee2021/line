<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// 清空所有session
session_unset();
session_destroy();
echo "<script>alert('退出成功！');location.href='new.php';</script>";
exit;
?>