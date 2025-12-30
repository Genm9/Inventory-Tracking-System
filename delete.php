<?php
include 'db.php';

$error_msg = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 使用预处理语句删除
    $stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // 删除成功，直接跳转回主页
        header("Location: index.php"); 
        exit;
    } else {
        $error_msg = "Error deleting record: " . $conn->error;
    }
    $stmt->close();
} else {
    header("Location: index.php");
    exit;
}
?>

<!-- 只有在删除出错时，下面的 HTML 才会显示 -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Error</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="app-container" style="justify-content: center; align-items: center; background: #f5f8fa;">
        <div class="card" style="text-align: center; padding: 50px; max-width: 400px;">
            <div style="font-size: 50px; color: #f1416c; margin-bottom: 20px;">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <h2 style="margin-top: 0;">Operation Failed</h2>
            <p style="color: #777; margin-bottom: 30px;"><?php echo $error_msg; ?></p>
            <a href="index.php" class="btn btn-primary">Return to Dashboard</a>
        </div>
    </div>
</body>
</html>