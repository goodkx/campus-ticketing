# 校园活动报名与电子票务系统

使用原生 PHP 和 MySQL 开发的课程项目，覆盖活动发布、报名、电子票和现场签到。

| 角色 | 主要功能 |
| --- | --- |
| 学生 | 搜索活动、报名或取消、下载条形码、提交评价 |
| 主办方 | 编辑活动、上传海报、导出报名名单、识别条形码和签到 |
| 管理员 | 审核活动、维护用户和场地、管理公告、查看操作日志 |

## 运行环境

开发环境使用 PHP 7.3、MySQL 5.7 和 Apache 2.4。PHP 需启用 mysqli、mysqlnd、mbstring、GD、fileinfo 和 session。启动前确认 PHP 命令行与网站使用的 PHP 均已启用这些扩展。

## 本地安装

1. 准备一个空的 MySQL 数据库 `campus_ticketing`，使用 utf8mb4 字符集。为项目单独创建数据库用户，授予该库的建表、创建视图和读写权限。
2. 在运行 PHP 的环境中设置 `TICKET_DB_USER` 和 `TICKET_DB_PASS`。本机默认使用 3306 端口，其他环境可设置 `TICKET_DB_HOST` 和 `TICKET_DB_PORT`。Apache 运行环境也需要能读取这些变量。
3. 在项目根目录执行 `php database/install.php`。安装器依次生成表结构、示例账号和活动，配置活动海报。已有数据表时会停止。不要单独导入含密码占位符的 seed.sql。
4. 保存终端输出的四个随机密码。管理员为 `admin`，主办方为 `organizer`，学生为 `student` 和 `student2`。这些账号仅用于本地演示。
5. 本地调试可在同一终端执行 `php -S 127.0.0.1:8081 -t public public/router.php`。使用 Apache 时，将网站根目录设为 `public`，启用 mod_rewrite 并允许读取 .htaccess。给 PHP 进程授予 `storage` 和 `public/uploads` 的写入权限。

示例活动使用固定日期。若活动已截止，可由主办方创建新的活动，管理员审核通过后再体验报名和签到。

## 代码导览

- `app/Models/Registration.php` 在事务内检查名额，通过条件更新避免重复签到。
- `app/Core/Barcode.php` 生成电子票条形码，`public/assets/js/admission.js` 在浏览器本地识别图片并查询票据状态。
- `app/Controllers/AdminController.php` 处理活动审核和后台管理，`app/Core/Audit.php` 写入日志。
- `app/Views` 保存页面模板，`routes/web.php` 定义路由，`database` 保存建表脚本与示例数据。

