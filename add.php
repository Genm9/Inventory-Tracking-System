<?php
include 'db.php';
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['item_name']);
    $qty = trim($_POST['quantity']);
    $price = trim($_POST['price']);
    
    // Validation
    if (empty($name) || empty($qty) || empty($price)) {
        $msg = "⚠️ Error: All fields are required.";
        $msgClass = "error";
    } elseif (!is_numeric($qty) || !is_numeric($price)) {
        $msg = "⚠️ Error: Quantity and Price must be valid numbers.";
        $msgClass = "error";
    } else {
        // Database Insertion
        $sql = "INSERT INTO items (item_name, quantity, price) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sid", $name, $qty, $price);

        if ($stmt->execute()) {
            $msg = "✅ Success: Added <strong>" . htmlspecialchars($name) . "</strong> to inventory.";
            $msgClass = "success";
        } else {
            $msg = "❌ Database Error: " . $stmt->error;
            $msgClass = "error";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Device - Logitech Inventory</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        
        <!-- Sidebar (Same as index.php) -->
        <nav class="sidebar">
            <div class="brand">
                <div class="logo-container">
                    <i class="fa-solid fa-cube"></i> 
                    <span class="logo-text">Logi<span style="color:var(--accent-color);">Inventory</span></span>
                </div>
                <i class="fa-solid fa-bars" id="sidebarToggle"></i>
            </div>
            
            <ul class="nav-links">
                <li><a href="index.php"><i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span></a></li>
                <li class="active"><a href="add.php"><i class="fa-solid fa-box"></i> <span>Inventory Items</span></a></li>
                <li><a href="info.php" target="_blank"><i class="fa-solid fa-server"></i> <span>Server Config</span></a></li>
                <li class="spacer"></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="search-box" style="visibility: hidden;">
                    <!-- Placeholder to keep layout consistent -->
                </div>
                <div class="user-profile">
                    <div class="avatar">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=00B8AC&color=fff" alt="Admin">
                        <span>Admin</span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <div class="page-header">
                    <h2>Add New Device</h2>
                    <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
                </div>

                <!-- Form Card -->
                <div class="card" style="max-width: 700px; margin: 0 auto; padding: 40px;">
                    <?php if($msg != ""): ?>
                        <div class="alert <?php echo $msgClass; ?>"><?php echo $msg; ?></div>
                    <?php endif; ?>

                    <form action="add.php" method="POST">
                        <div class="form-group">
                            <label>Device Model / Name</label>
                            <input type="text" name="item_name" placeholder="e.g. Logitech MX Master 3S" required autofocus>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>Stock Quantity</label>
                                <input type="number" name="quantity" placeholder="0" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Unit Price (RM)</label>
                                <input type="text" name="price" placeholder="0.00" required>
                            </div>
                        </div>

                        <div style="margin-top: 25px; text-align: right;">
                            <button type="reset" class="btn btn-secondary" style="margin-right: 10px;">Reset</button>
                            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                                <i class="fa-solid fa-save"></i> Save Device
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <footer class="footer">&copy; 2026 LogiInventory Systems.</footer>
        </main>
    </div>

    <script>
        const toggleBtn = document.getElementById('sidebarToggle');
        const body = document.body;
        toggleBtn.addEventListener('click', () => { body.classList.toggle('sidebar-collapsed'); });
    </script>
</body>
</html>