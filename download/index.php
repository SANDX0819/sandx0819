<?php
/**
 * 文件下载处理
 */

include __DIR__ . '/../config/database.php';

// 获取文件 ID
$fileId = $_GET['id'] ?? 0;

if (!$fileId) {
    die('错误：文件不存在');
}

// 从数据库查询文件
$sql = "SELECT * FROM files WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die('数据库错误: ' . $conn->error);
}

$stmt->bind_param('i', $fileId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('错误：文件不存在');
}

$file = $result->fetch_assoc();
$filePath = UPLOAD_DIR . $file['stored_name'];

// 检查文件是否存在
if (!file_exists($filePath)) {
    die('错误：文件已被删除');
}

// 更新下载次数
$updateSql = "UPDATE files SET download_count = download_count + 1 WHERE id = ?";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param('i', $fileId);
$updateStmt->execute();
$updateStmt->close();

// 设置下载响应头
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $file['original_name'] . '"');
header('Content-Length: ' . $file['file_size']);
header('Pragma: public');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');

// 读取文件并输出
readfile($filePath);

$stmt->close();
$conn->close();
exit;
?>