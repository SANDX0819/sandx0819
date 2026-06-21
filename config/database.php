<?php
/**
 * 数据库连接配置文件
 */

// 数据库配置
define('DB_HOST', '127.0.0.1');      // MySQL 主机
define('DB_USER', 'SANDX');          // MySQL 用户名
define('DB_PASS', 'ab55663378');     // MySQL 密码
define('DB_NAME', 'sandx');          // 数据库名
define('DB_CHARSET', 'utf8mb4');     // 字符集

// 创建数据库连接
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// 检查连接
if ($conn->connect_error) {
    die('数据库连接失败: ' . $conn->connect_error);
}

// 设置字符集
$conn->set_charset(DB_CHARSET);

// 文件配置
define('UPLOAD_DIR', __DIR__ . '/../files/');           // 上传文件存储目录
define('MAX_FILE_SIZE', 120 * 1024 * 1024);             // 最大文件大小 120MB
define('MIN_FILE_SIZE', 100 * 1024 * 1024);             // 最小文件大小 100MB
define('ALLOWED_EXT', array('zip'));                    // 允许的文件类型
define('UPLOAD_URL', '/file-share-system/files/');      // 上传文件访问 URL

// 确保上传目录存在
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

?>