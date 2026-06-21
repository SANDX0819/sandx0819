<?php
/**
 * 文件上传页���
 */
include __DIR__ . '/../includes/header.php';
?>

<section class="upload-section">
    <h2>上传文件</h2>
    
    <div class="upload-form-container">
        <form id="uploadForm" action="process_upload.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="file">选择 ZIP 文件：</label>
                <input type="file" id="file" name="file" accept=".zip" required>
                <small>文件大小：100-120MB，仅支持 ZIP 格式</small>
            </div>
            
            <div class="form-group">
                <label for="description">文件描述：</label>
                <textarea id="description" name="description" rows="4" placeholder="请输入文件描述..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="author">作者名称：</label>
                <input type="text" id="author" name="author" placeholder="请输入你的名称" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">📤 上传文件</button>
                <a href="/file-share-system/index.php" class="btn btn-secondary">取消</a>
            </div>
        </form>
        
        <div id="uploadStatus" class="upload-status" style="display: none;"></div>
    </div>
</section>

<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('file');
    const file = fileInput.files[0];
    
    if (file) {
        // 检查文件大小
        const minSize = 100 * 1024 * 1024; // 100MB
        const maxSize = 120 * 1024 * 1024; // 120MB
        
        if (file.size < minSize || file.size > maxSize) {
            e.preventDefault();
            alert('文件大小必须在 100MB 到 120MB 之间！\n当前文件大小: ' + (file.size / 1024 / 1024).toFixed(2) + 'MB');
        }
        
        // 检查文件类型
        if (!file.name.endsWith('.zip')) {
            e.preventDefault();
            alert('仅支持 ZIP 格式的文件！');
        }
    }
});
</script>

<?php
include __DIR__ . '/../includes/footer.php';
?>