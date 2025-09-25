<?php
    include 'config.php';
    requireAdmin();
    
    // Handle complaint status update
    if (isset($_GET['update_status']) && isset($_GET['complaint_id'])) {
        $status = $_GET['update_status'];
        $complaint_id = (int)$_GET['complaint_id'];
        
        $allowed_statuses = ['Pending', 'In Progress', 'Resolved'];
        if (in_array($status, $allowed_statuses)) {
            $stmt = $conn->prepare("UPDATE complaints SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->bind_param("si", $status, $complaint_id);
            $stmt->execute();
            
            header("Location: admin.php");
            exit();
        }
    }
    
    // Get filter
    $status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
    
    // Build query based on filter
    $where_clause = "";
    if ($status_filter != 'all') {
        $where_clause = "WHERE c.status = '" . $conn->real_escape_string($status_filter) . "'";
    }
    
    // Get statistics
    $stats = [];
    $stats['total'] = $conn->query("SELECT COUNT(*) as count FROM complaints")->fetch_assoc()['count'];
    $stats['pending'] = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'Pending'")->fetch_assoc()['count'];
    $stats['progress'] = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'In Progress'")->fetch_assoc()['count'];
    $stats['resolved'] = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'Resolved'")->fetch_assoc()['count'];
    
    // Get complaints
    $complaints = $conn->query("
        SELECT c.*, u.name, u.house_no 
        FROM complaints c 
        JOIN users u ON c.user_id = u.id 
        $where_clause
        ORDER BY c.created_at DESC
    ");
    
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            color: #333;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-nav {
            display: flex;
            gap: 2rem;
        }
        
        .admin-nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .admin-nav a:hover, .admin-nav a.active {
            background: rgba(255,255,255,0.2);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-pending { color: #ffa726; }
        .stat-progress { color: #42a5f5; }
        .stat-resolved { color: #66bb6a; }
        .stat-total { color: #667eea; }
        
        .section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .section h2 {
            margin-bottom: 2rem;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 0.5rem;
        }
        
        .complaint-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }
        
        .complaint-card:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .complaint-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .complaint-info h4 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .complaint-meta {
            color: #666;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-progress {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-resolved {
            background: #d4edda;
            color: #155724;
        }
        
        .complaint-description {
            margin: 1rem 0;
            color: #555;
            line-height: 1.6;
        }
        
        .complaint-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-progress {
            background: #42a5f5;
            color: white;
        }
        
        .btn-resolve {
            background: #66bb6a;
            color: white;
        }
        
        .btn-view {
            background: #667eea;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .complaint-image {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            margin-top: 1rem;
        }
        
        .filter-controls {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .filter-controls select {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .quick-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .quick-action {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .quick-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .admin-nav {
                flex-wrap: wrap;
            }
            
            .complaint-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .filter-controls, .quick-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
   
    <header class="admin-header">
        <div class="header-content">
            <h1>Admin Dashboard</h1>
            <nav class="admin-nav">
                <a href="admin.php" class="<?php echo $current_page == 'admin.php' ? 'active' : ''; ?>">Dashboard</a>
                <a href="manage_notices.php">Manage Notices</a>
                <a href="manage_events.php">Manage Events</a>
                <a href="index.php">View Portal</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-number stat-total"><?php echo $stats['total']; ?></div>
                <div>Total Complaints</div>
            </div>
            <div class="stat-card">
                <div class="stat-number stat-pending"><?php echo $stats['pending']; ?></div>
                <div>Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-number stat-progress"><?php echo $stats['progress']; ?></div>
                <div>In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-number stat-resolved"><?php echo $stats['resolved']; ?></div>
                <div>Resolved</div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="manage_notices.php" class="quick-action">Add Notice</a>
            <a href="manage_events.php" class="quick-action">Add Event</a>
            <a href="admin_reports.php" class="quick-action">View Reports</a>
        </div>

        <div class="section">
            <h2>Manage Complaints</h2>
            
            <div class="filter-controls">
                <select onchange="window.location.href='?status=' + this.value">
                    <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All Complaints</option>
                    <option value="Pending" <?php echo $status_filter == 'Pending' ? 'selected' : ''; ?>>Pending Only</option>
                    <option value="In Progress" <?php echo $status_filter == 'In Progress' ? 'selected' : ''; ?>>In Progress Only</option>
                    <option value="Resolved" <?php echo $status_filter == 'Resolved' ? 'selected' : ''; ?>>Resolved Only</option>
                </select>
            </div>

            <?php if ($complaints && $complaints->num_rows > 0): ?>
                <?php while ($complaint = $complaints->fetch_assoc()): ?>
                <div class="complaint-card">
                    <div class="complaint-header">
                        <div class="complaint-info">
                            <h4><?php echo htmlspecialchars($complaint['name']); ?> - House <?php echo htmlspecialchars($complaint['house_no']); ?></h4>
                            <div class="complaint-meta">
                                <strong>Category:</strong> <?php echo htmlspecialchars($complaint['category']); ?> | 
                                <strong>Submitted:</strong> <?php echo formatDateTime($complaint['created_at']); ?>
                                <?php if ($complaint['updated_at'] != $complaint['created_at']): ?>
                                    | <strong>Last Updated:</strong> <?php echo formatDateTime($complaint['updated_at']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="status-badge status-<?php echo strtolower(str_replace(' ', '', $complaint['status'])); ?>">
                            <?php echo $complaint['status']; ?>
                        </div>
                    </div>
                    
                    <div class="complaint-description">
                        <?php echo nl2br(htmlspecialchars($complaint['description'])); ?>
                    </div>
                    
                    <?php if ($complaint['photo']): ?>
                        <img src="<?php echo UPLOAD_PATH . $complaint['photo']; ?>" alt="Complaint photo" class="complaint-image">
                    <?php endif; ?>
                    
                    <div class="complaint-actions">
                        <?php if ($complaint['status'] != 'In Progress'): ?>
                            <a href="?update_status=In Progress&complaint_id=<?php echo $complaint['id']; ?>" class="btn btn-progress">Mark In Progress</a>
                        <?php endif; ?>
                        
                        <?php if ($complaint['status'] != 'Resolved'): ?>
                            <a href="?update_status=Resolved&complaint_id=<?php echo $complaint['id']; ?>" class="btn btn-resolve">Mark Resolved</a>
                        <?php endif; ?>
                        
                        <?php if ($complaint['status'] != 'Pending'): ?>
                            <a href="?update_status=Pending&complaint_id=<?php echo $complaint['id']; ?>" class="btn btn-view">Mark Pending</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="complaint-card">
                    <p>No complaints found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>