<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once 'config.php';

// 严格判断管理员权限：必须登录+用户组是admin
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id']) || $_SESSION['ugroup'] != 'admin') {
    echo "<script>alert('您没有管理员权限，请使用管理员账号登录！');location.href='login.php';</script>";
    exit;
}
$site_name = isset($site_name) ? $site_name : '短链接生成系统';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理员后台 - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="https://cdn.staticfile.org/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {background: #f8f9fa;padding: 20px 0;font-family: 'Microsoft YaHei', sans-serif;}
        .container {max-width: 1200px;margin:0 auto;}
        .title {color: #2c3e50;margin-bottom: 20px;font-weight:700;border-bottom:2px solid #3498db;padding-bottom:10px;}
        .logout-btn {margin-bottom:20px;}
        table {margin-bottom:30px;}
        th {background: #3498db;color:white;text-align:center;}
        td {text-align:center;vertical-align:middle;}
    </style>
</head>
<body>
    <div class="container">
        <div class="logout-btn text-right">
            <span class="text-primary me-3"><i class="fas fa-user-shield"></i> 管理员：<?php echo $_SESSION['username']; ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> 退出登录</a>
        </div>

        <h3 class="title"><i class="fas fa-users"></i> 用户管理列表</h3>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>用户ID</th>
                    <th>用户名</th>
                    <th>注册邮箱</th>
                    <th>用户权限</th>
                    <th>审核状态</th>
                    <th>注册时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $user_sql = "SELECT * FROM users ORDER BY uid DESC";
                $user_res = mysqli_query($conn, $user_sql);
                if (mysqli_num_rows($user_res) > 0) {
                    while ($row = mysqli_fetch_assoc($user_res)) {
                        echo "<tr>";
                        echo "<td>{$row['uid']}</td>";
                        echo "<td>{$row['username']}</td>";
                        echo "<td>{$row['email']}</td>";
                        echo "<td>".($row['ugroup']=='admin'?'<span class="badge bg-danger">管理员</span>':'<span class="badge bg-secondary">普通用户</span>')."</td>";
                        echo "<td>".($row['is_approved']==1?'<span class="badge bg-success">已审核</span>':'<span class="badge bg-warning">未审核</span>')."</td>";
                        echo "<td>{$row['reg_time']}</td>";
                        echo "<td>";
                        if($row['is_approved'] == 0 && $row['ugroup'] != 'admin'){
                            echo "<a href='approve_user.php?uid={$row['uid']}' class='btn btn-success btn-sm me-2'>审核通过</a>";
                        }
                        echo "<a href='del_user.php?uid={$row['uid']}' class='btn btn-danger btn-sm' onclick='return confirm(\"确定删除该用户吗？删除后不可恢复！\")'>删除</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-danger'>暂无用户数据</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <h3 class="title"><i class="fas fa-link"></i> 短链接管理列表</h3>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>链接ID</th>
                    <th>短链接码</th>
                    <th>原始长链接</th>
                    <th>生成IP</th>
                    <th>生成时间</th>
                    <th>过期时间</th>
                    <th>点击量</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $link_sql = "SELECT * FROM go_to_url ORDER BY num DESC";
                $link_res = mysqli_query($conn, $link_sql);
                if (mysqli_num_rows($link_res) > 0) {
                    while ($row = mysqli_fetch_assoc($link_res)) {
                        echo "<tr>";
                        echo "<td>{$row['num']}</td>";
                        echo "<td>{$row['short_url']}</td>";
                        echo "<td title='{$row['url']}' style='max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;'>".base64_decode($row['url'])."</td>";
                        echo "<td>{$row['ip']}</td>";
                        echo "<td>{$row['add_date']}</td>";
                        echo "<td>{$row['expire_time']}</td>";
                        echo "<td>{$row['click_count']}</td>";
                        echo "<td><a href='del.php?num={$row['num']}' class='btn btn-danger btn-sm' onclick='return confirm(\"确定删除该链接吗？\")'>删除</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-danger'>暂无短链接数据</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>