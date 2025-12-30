<?php
include 'db.php';

$id = $_GET['id'] ?? null;
$msg = "";
$msgClass = "";

if (!$id) {
    header("Location: index.php");
    exit;
}

// Fetch existing data
$sql = "SELECT * FROM items WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    die("Item not found!");
}

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['item_name']);
    $qty = trim($_POST['quantity']);
    $price = trim($_POST['price']);

    if (empty($name) || empty($qty) || empty($price)) {
        $msg = "All fields are required.";
        $msgClass = "error";
    } else {
        $updateSql = "UPDATE items SET item_name=?, quantity=?, price=? WHERE id=?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("sidi", $name, $qty, $price, $id);

        if ($updateStmt->execute()) {
            $msg = "✅ Item updated successfully!";
            $msgClass = "success";
            $item['item_name'] = $name;
            $item['quantity'] = $qty;
            $item['price'] = $price;
        } else {
            $msg = "❌ Error updating record: " . $conn->error;
            $msgClass = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item - Logitech Inventory</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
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
                <li class="active"><a href="#"><i class="fa-solid fa-pen-to-square"></i> <span>Edit Item</span></a></li>
                <li><a href="info.php" target="_blank"><i class="fa-solid fa-server"></i> <span>Server Config</span></a></li>
            </ul>
        </nav>

        <main class="main-content">
            <header class="topbar">
                <div class="search-box" style="visibility: hidden;"></div>
                <div class="user-profile">
                    <div class="avatar">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=00B8AC&color=fff" alt="Admin">
                        <span>Admin</span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <div class="page-header">
                    <h2>Edit Device Details</h2>
                    <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Cancel</a>
                </div>

                <div class="card" style="max-width: 700px; margin: 0 auto; padding: 40px;">
                    <?php if($msg != ""): ?>
                        <div class="alert <?php echo $msgClass; ?>"><?php echo $msg; ?></div>
                    <?php endif; ?>

                    <form action="edit.php?id=<?php echo $id; ?>" method="POST">
                        <div class="form-group">
                            <label>Device Name</label>
                            <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Price (RM)</label>
                                <input type="text" name="price" value="<?php echo htmlspecialchars($item['price']); ?>" required>
                            </div>
                        </div>

                        <div style="margin-top: 25px;">
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px;">
                                <i class="fa-solid fa-check"></i> Update Changes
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