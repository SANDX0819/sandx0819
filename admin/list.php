<?php
/**
 * 文件列表页面
 */

include __DIR__ . '/../config/database.php';
include __DIR__ . '/../includes/header.php';

// 获取所有文件
$sql = "SELECT id, original_name, file_size, description, author, upload_time, download_count 
        FROM files 
        ORDER BY upload_time DESC";

$result = $conn->query($sql);

if (!$result) {
    die('数据库查询失败: ' . $conn->error);
}

$files = $result->fetch_all(MYSQLI_ASSOC);
?>

<section class="files-section">
    <h2>📋 文件列表</h2>
    
    <?php if (empty($files)): ?>
        <div class="empty-state">
            <p>还没有文件上传</p>
            <a href="/file-share-system/upload/index.php" class="btn btn-primary">上传第一个文件</a>
        </div>
    <?php else: ?>
        <div class="files-table-container">
            <table class="files-table">
                <thead>
                    <tr>
                        <th>文件名</th>
                        <th>文件大小</th>
                        <th>作者</th>
                        <th>上传时间</th>
                        <th>下载次数</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($files as $file): ?>
                        <tr>
                            <td class="file-name" title="<?php echo htmlspecialchars($file['description']); ?>">
                                <?php echo htmlspecialchars($file['original_name']); ?>
                            </td>
                            <td class="file-size">
                                <?php echo number_format($file['file_size'] / 1024 / 1024, 2); ?> MB
                            </td>
                            <td class="file-author">
                                <?php echo htmlspecialchars($file['author']); ?>
                            </td>
                            <td class="upload-time">
                                <?php echo date('Y-m-d H:i', strtotime($file['upload_time'])); ?>
                            </td>
                            <td class="download-count">
                                <?php echo $file['download_count']; ?> 次
                            </td>
                            <td class="actions">
                                <a href="/file-share-system/download/index.php?id=<?php echo $file['id']; ?>" class="btn btn-small btn-primary">
                                    📥 下载
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php
$conn->close();
include __DIR__ . '/../includes/footer.php';
?>