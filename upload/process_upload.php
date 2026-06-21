<?php
/**
 * 处理文件上传
 */

include __DIR__ . '/../config/database.php';

// 接收表单数据
$file = $_FILES['file'] ?? null;
$description = $_POST['description'] ?? '';
$author = $_POST['author'] ?? '';

$response = array(
    'success' => false,
    'message' => ''
);

// 验证文件
if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
    $response['message'] = '文件上传失败，请重试';
    echo json_encode($response);
    exit;
}

// 获取文件信息
$fileName = basename($file['name']);
$fileSize = $file['size'];
$fileTmp = $file['tmp_name'];
$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

// 验证文件大小
if ($fileSize < MIN_FILE_SIZE || $fileSize > MAX_FILE_SIZE) {
    $response['message'] = '文件大小必须在 100MB 到 120MB 之间';
    echo json_encode($response);
    exit;
}

// 验证文件类型
if (!in_array($fileExt, ALLOWED_EXT)) {
    $response['message'] = '不支持的文件类型，仅支持 ZIP 格式';
    echo json_encode($response);
    exit;
}

// 生成唯一文件名
$newFileName = time() . '_' . md5($fileName) . '.' . $fileExt;
$uploadPath = UPLOAD_DIR . $newFileName;

// 移动上传的文件
if (!move_uploaded_file($fileTmp, $uploadPath)) {
    $response['message'] = '文件移动失败，请检查服务器权限';
    echo json_encode($response);
    exit;
}

// 将文件信息保存到数据库
$sql = "INSERT INTO files (original_name, stored_name, file_size, description, author, upload_time) 
        VALUES (?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    // 删除已上传的文件
    unlink($uploadPath);
    $response['message'] = '数据库错误: ' . $conn->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param('ssiss', $fileName, $newFileName, $fileSize, $description, $author);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = '文件上传成功！';
    $response['file_id'] = $conn->insert_id;
} else {
    // 删除已上传的文件
    unlink($uploadPath);
    $response['message'] = '保存文件信息失败: ' . $stmt->error;
}

$stmt->close();
$conn->close();

// 返回 JSON 响应
header('Content-Type: application/json');
echo json_encode($response);

// 如果成功，��定向到成功页面
if ($response['success']) {
    // 这里可以重定向或显示成功信息
    // header('Location: /file-share-system/upload/success.php?id=' . $response['file_id']);
}
?>