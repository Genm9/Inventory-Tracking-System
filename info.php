<?php
// 此文件用于作业 Part A 和 Part C 的验证
phpinfo();
?>
```

---

### 第三步：完成作业 Part C (配置与验证)

这是作业中最技术性的部分，你需要修改 `php.ini`。

#### 1. 找到 `php.ini`
1.  打开 XAMPP Control Panel。
2.  点击 Apache 这一行右侧的 **Config** 按钮。
3.  选择 **PHP (php.ini)**。这会打开一个文本文件。

#### 2. 修改 `upload_max_filesize` (上传大小限制)
* **目的**：默认 PHP 只允许上传 2MB 的文件。你需要把它改大（例如 20MB），并截图证明。
* **操作**：
    1.  在文本文件中按 `Ctrl+F` 搜索 `upload_max_filesize`。
    2.  将其值从 `2M` 改为 `20M`。
    ```ini
    ; Maximum allowed size for uploaded files.
    ; http://php.net/upload-max-filesize
    upload_max_filesize=20M
    ```

#### 3. 修改 `display_errors` (错误显示)
* **目的**：开发时开启错误提示，方便调试。
* **操作**：
    1.  搜索 `display_errors`。
    2.  确保它是 `On`。
    ```ini
    display_errors=On