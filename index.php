<?php 
include 'db.php'; 

// --- 1. Search Logic ---
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM items WHERE item_name LIKE '%$search%' OR id = '$search' ORDER BY created_at DESC";
} else {
    $sql = "SELECT * FROM items ORDER BY created_at DESC";
}

$result = $conn->query($sql);

$total_items = 0;
$total_value = 0;
$inventory_data = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $inventory_data[] = $row; 
        $total_items += $row['quantity'];
        $total_value += ($row['quantity'] * $row['price']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logitech Inventory Hub</title>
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
                <!-- 汉堡菜单切换按钮 -->
                <i class="fa-solid fa-bars" id="sidebarToggle" title="Toggle Sidebar"></i>
            </div>
            
            <ul class="nav-links">
                <!-- 注意：文字被 span 包裹了，用于折叠时隐藏 -->
                <li class="active"><a href="index.php"><i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span></a></li>
                <li><a href="add.php"><i class="fa-solid fa-box"></i> <span>Inventory Items</span></a></li>
                <li><a href="info.php" target="_blank"><i class="fa-solid fa-server"></i> <span>Server Config</span></a></li>
                <li class="spacer"></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            
            <header class="topbar">
                <form action="index.php" method="GET" class="search-box">
                    <button type="submit" style="border:none; background:transparent; cursor:pointer; color:#777;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by model...">
                </form>
                
                <div class="user-profile">
                    <div class="avatar">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=00B8AC&color=fff" alt="Admin">
                        <span>Admin</span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <div class="page-header">
                    <h2>Dashboard Overview</h2>
                    <a href="add.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Device</a>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="icon-box blue"><i class="fa-solid fa-boxes-stacked"></i></div>
                        <div class="stat-info">
                            <h3>Total Stock</h3>
                            <div class="value"><?php echo number_format($total_items); ?> <small>Units</small></div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="icon-box green"><i class="fa-solid fa-money-bill-wave"></i></div>
                        <div class="stat-info">
                            <h3>Inventory Value</h3>
                            <div class="value">RM <?php echo number_format($total_value, 2); ?></div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="icon-box purple"><i class="fa-solid fa-layer-group"></i></div>
                        <div class="stat-info">
                            <h3>Active SKUs</h3>
                            <div class="value"><?php echo count($inventory_data); ?> <small>Types</small></div>
                        </div>
                    </div>
                </div>

                <div class="card table-card">
                    <div class="card-header">
                        <h3>Inventory List <?php echo $search ? "(Searching: '$search')" : ""; ?></h3>
                        <?php if($search): ?>
                            <a href="index.php" class="btn-icon" style="text-decoration:none; font-size:12px;">Clear Search</a>
                        <?php endif; ?>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th width="35%">Device Info</th>
                                <th width="15%">Status</th>
                                <th width="15%">Stock Qty</th>
                                <th width="15%">Price</th>
                                <th width="15%" style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($inventory_data) > 0): ?>
                                <?php foreach($inventory_data as $row): ?>
                                    <?php 
                                        $is_low_stock = $row['quantity'] < 10;
                                        $status_label = $is_low_stock ? 'Low Stock' : 'In Stock';
                                        $status_class = $is_low_stock ? 'badge-warning' : 'badge-success';
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="product-cell">
                                                <div class="product-icon"><i class="fa-solid fa-computer-mouse"></i></div>
                                                <div>
                                                    <div class="product-name"><?php echo htmlspecialchars($row['item_name']); ?></div>
                                                    <div class="product-id">ID: #<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge <?php echo $status_class; ?>"><?php echo $status_label; ?></span></td>
                                        <td style="font-weight: 600;"><?php echo $row['quantity']; ?></td>
                                        <td>RM <?php echo number_format($row['price'], 2); ?></td>
                                        <td style="text-align: right;">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="action-btn edit" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="action-btn delete" title="Delete" onclick="return confirm('Are you sure you want to delete this item?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        No inventory found. <a href="add.php">Add item</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <footer class="footer">&copy; 2026 LogiInventory Systems.</footer>
            </div>
        </main>
    </div>

    <!-- JavaScript for Sidebar Toggle -->
    <script>
        const toggleBtn = document.getElementById('sidebarToggle');
        const body = document.body;

        toggleBtn.addEventListener('click', () => {
            body.classList.toggle('sidebar-collapsed');
        });
    </script>
</body>
</html>