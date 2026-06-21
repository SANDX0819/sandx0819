# 文件上传下载系统

这是一个基于 PHP + MySQL 的文件上传和下载系统。

## 功能特性

- ✅ 支持上传 ZIP 文件（100-120MB）
- ✅ 公开文件下载（无需登录）
- ✅ 文件存储在本地服务器
- ✅ 文件信息记录在 MySQL 数据库

## 项目结构

```
├── config/                   # 配置文件
│   └── database.php          # 数据库连接配置
├── includes/                 # 公共文件
│   ├── header.php            # 页面头部
│   └── footer.php            # 页面底部
├── upload/                   # 上传功能
│   ├── index.php             # 上传页面
│   └── process_upload.php    # 上传处理
├── download/                 # 下载功能
│   └── index.php             # 下载处理
├── files/                    # 上传文件存储目录
├─��� assets/                   # 静态资源
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── admin/                    # 管理界面
│   └── list.php              # 文件列表
├── index.php                 # 主页面
└── README.md                 # 项目说明
```

## 快速开始

1. 克隆仓库
2. 导入数据库脚本
3. 配置 MySQL 连接信息
4. 部署到服务器
5. 访问网站

## 技术栈

- PHP 7.0+
- MySQL 5.7+
- HTML5 + CSS3 + JavaScript

## 作者

SANDX0819