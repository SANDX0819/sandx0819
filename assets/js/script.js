/**
 * 前端 JavaScript 脚本
 */

// 页面加载完成后执行
document.addEventListener('DOMContentLoaded', function() {
    console.log('页面加载完成');
    
    // 监听表单提交
    const uploadForm = document.getElementById('uploadForm');
    if (uploadForm) {
        uploadForm.addEventListener('submit', handleFormSubmit);
    }
});

/**
 * 处理表单提交
 */
function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const fileInput = document.getElementById('file');
    const file = fileInput.files[0];
    
    if (!file) {
        showStatus('请选择一个文件', 'error');
        return;
    }
    
    // 检查文件大小
    const minSize = 100 * 1024 * 1024; // 100MB
    const maxSize = 120 * 1024 * 1024; // 120MB
    
    if (file.size < minSize) {
        showStatus('文件太小，最小大小为 100MB', 'error');
        return;
    }
    
    if (file.size > maxSize) {
        showStatus('文件太大，最大大小为 120MB', 'error');
        return;
    }
    
    // 检查文件类型
    if (!file.name.toLowerCase().endsWith('.zip')) {
        showStatus('仅支持 ZIP 格式的文件', 'error');
        return;
    }
    
    // 显示上传进度
    showStatus('正在上传文件... ' + (file.size / 1024 / 1024).toFixed(2) + 'MB', 'info');
    
    // 使用 FormData 提交表单
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showStatus('✓ ' + data.message, 'success');
            form.reset();
            
            // 3 秒后重定向
            setTimeout(() => {
                window.location.href = '/file-share-system/admin/list.php';
            }, 3000);
        } else {
            showStatus('✗ ' + data.message, 'error');
        }
    })
    .catch(error => {
        showStatus('上传失败: ' + error.message, 'error');
        console.error('Error:', error);
    });
}

/**
 * 显示状态信息
 */
function showStatus(message, type = 'info') {
    const statusDiv = document.getElementById('uploadStatus');
    if (statusDiv) {
        statusDiv.textContent = message;
        statusDiv.className = 'upload-status ' + type;
        statusDiv.style.display = 'block';
    }
}

/**
 * 格式化文件大小
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
}

/**
 * 确认删除
 */
function confirmDelete(id) {
    if (confirm('确定要删除这个文件吗？')) {
        // 这里可以添加删除逻辑
        console.log('删除文件 ID: ' + id);
    }
}