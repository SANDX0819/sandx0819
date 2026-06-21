<?php
/**
 * 主页面
 */
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h2>欢迎使用文件上传下载系统</h2>
        <p>轻松上传和分享你的 ZIP 文件</p>
        <div class="hero-buttons">
            <a href="/file-share-system/upload/index.php" class="btn btn-primary">📤 上传文件</a>
            <a href="/file-share-system/admin/list.php" class="btn btn-secondary">📋 查看文件</a>
        </div>
    </div>
</section>

<section class="info">
    <div class="info-card">
        <h3>✨ 功能特性</h3>
        <ul>
            <li>✅ 支持上传 ZIP 文件（100-120MB）</li>
            <li>✅ 公开文件下载</li>
            <li>✅ 文件信息完整记录</li>
            <li>✅ 简洁易用的界面</li>
        </ul>
    </div>
    <div class="info-card">
        <h3>🚀 快速开始</h3>
        <ol>
            <li>点击「上传文件」按钮</li>
            <li>选择你的 ZIP 文件</li>
            <li>填写文件描述</li>
            <li>点击上传</li>
            <li>分享下载链接给其他人</li>
        </ol>
    </div>
</section>

<?php
include __DIR__ . '/includes/footer.php';
?>