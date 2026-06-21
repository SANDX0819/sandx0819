-- 创建文件表
CREATE TABLE IF NOT EXISTS `files` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `original_name` VARCHAR(255) NOT NULL COMMENT '原始文件名',
  `stored_name` VARCHAR(255) NOT NULL COMMENT '存储文件名',
  `file_size` BIGINT NOT NULL COMMENT '文件大小（字节）',
  `description` TEXT COMMENT '文件描述',
  `author` VARCHAR(100) NOT NULL COMMENT '上传者名称',
  `upload_time` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '上传时间',
  `download_count` INT DEFAULT 0 COMMENT '下载次数',
  `is_active` BOOLEAN DEFAULT TRUE COMMENT '是否激活',
  INDEX idx_upload_time (upload_time),
  INDEX idx_author (author)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='文件信息表';

-- 插入测试数据（可选）
-- INSERT INTO `files` (`original_name`, `stored_name`, `file_size`, `description`, `author`, `upload_time`, `download_count`) 
-- VALUES ('test.zip', '1234567890_abc123.zip', 115000000, '测试文件', 'Admin', NOW(), 0);