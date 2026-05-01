# PHP 相册管理系统

基于 PHP + MySQL 的在线相册管理系统，支持相册的增删改查和图片上传管理。

## 功能特性

- 📸 **相册管理** — 创建、修改、删除相册
- 🖼️ **图片上传** — 支持单张图片上传到相册
- 🔍 **相册搜索** — 按关键词搜索相册
- 🗑️ **图片删除** — 支持删除相册内的图片
- 🎨 **封面展示** — 相册封面自动生成缩略图

## 技术栈

- **后端**: PHP 8.3
- **前端**: HTML + CSS + JavaScript
- **数据库**: MySQL / MariaDB
- **服务器**: Nginx + PHP-FPM

## 安装部署

### 环境要求

- PHP 8.0+
- MySQL / MariaDB 10.0+
- Nginx / Apache
- PHP扩展: `mysqli`, `gd`, `fileinfo`

### 安装步骤

1. 导入数据库
```bash
mysql -u root -p < phpmydb.sql
```

2. 修改数据库配置 `config.php`
```php
define('HOST','localhost');
define('USER','root');
define('PWD','your_password');
define('DBNAME','phpmydb');
```

3. 将项目文件部署到 Web 服务器目录

4. 确保 `upload/` 和 `thumb/` 目录可写

## 项目结构

```
├── index.php          # 首页 - 相册列表展示
├── show_pic.php       # 相册详情 - 查看相册内图片
├── showp.php          # 图片大图查看
├── addAlbum.php       # 修改相册页面
├── do_addAlbum.php    # 修改相册处理
├── submit.php         # 创建相册处理
├── picdel.php         # 删除相册
├── del.php            # 删除图片
├── do_addupload.php   # 上传图片处理
├── upload.php         # 上传函数
├── daaupload.php      # 多图上传函数
├── function.php       # 公共函数库
├── config.php         # 数据库配置
├── cha.php            # 相册查询
├── select.php         # 相册搜索
├── selectbaidu.php    # 百度搜索
├── phpmydb.sql        # 数据库结构
└── logo.jpg           # Logo
```

## 作者

yango罗

## 许可证

MIT License
