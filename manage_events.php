<?php
    include 'config.php';
    requireAdmin();
    
    $success = '';
    $error = '';
    
    // Handle event creation
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_event') {
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        $event_date = sanitizeInput($_POST['event_date']);
        $admin_id = $_SESSION['user_id'];
        $photo = '';
        
        // Handle file upload
        if (!empty($_FILES['photo']['name'])) {
            $uploaded_file = uploadFile($_FILES['photo'], ['jpg', 'jpeg', 'png', 'gif']);
            if ($uploaded_file) {
                $photo = $uploaded_file;
            } else {
                $error = "Failed to upload image. Please ensure it's a valid image file under 5MB.";
            }
        }
        
        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, photo, created_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $title, $description, $event_date, $photo, $admin_id);
            
            if ($stmt->execute()) {
                $success = "Event added successfully!";
            } else {
                $error = "Failed to add event.";
            }
        }
    }
    
    // Handle event deletion
    if (isset($_GET['delete_event']) && is_numeric($_GET['delete_event'])) {
        $event_id = (int)$_GET['delete_event'];
        
        // Get photo to delete from filesystem
        $event_result = $conn->query("SELECT photo FROM events WHERE id = $event_id");
        if ($event_result && $event_result->num_rows > 0) {
            $event = $event_result->fetch_assoc();
            if ($event['photo'] && file_exists(UPLOAD_PATH . $event['photo'])) {
                unlink(UPLOAD_PATH . $event['photo']);
            }
        }
        
        $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
        $stmt->bind_param("i", $event_id);
        
        if ($stmt->execute()) {
            $success = "Event deleted successfully!";
        } else {
            $error = "Failed to delete event.";
        }
    }
    
    // Get all events
    $events = $conn->query("SELECT e.*, u.name as admin_name FROM events e JOIN users u ON e.created_by = u.id ORDER BY e.event_date DESC");
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - <?php echo SITE_NAME; ?></title>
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
        
        .form-group {
            margin-bottom: 2rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-danger {
            background: #dc3545;
        }
        
        .btn-danger:hover {
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }
        
        .notice-card, .event-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }
        
        .notice-card:hover, .event-card:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .card-title {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .card-meta {
            color: #666;
            font-size: 0.9rem;
        }
        
        .priority-badge {
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .priority-high {
            background: #ffe6e6;
            color: #d63031;
        }
        
        .priority-medium {
            background: #fff3cd;
            color: #856404;
        }
        
        .priority-low {
            background: #d4edda;
            color: #155724;
        }
        
        .card-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #28a745;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #dc3545;
        }
        
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-input {
            position: absolute;
            left: -9999px;
        }
        
        .file-input-label {
            background: #f8f9fa;
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
        }
        
        .file-input-label:hover {
            background: #e9ecef;
            border-color: #667eea;
        }
        
        .event-image {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            margin-top: 1rem;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .admin-nav {
                flex-wrap: wrap;
            }
            
            .card-header {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
    
</head>
<body>
   

    <header class="admin-header">
        <div class="header-content">
            <h1>Manage Events</h1>
            <nav class="admin-nav">
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="manage_notices.php">Manage Notices</a>
                <a href="manage_events.php" class="active">Manage Events</a>
                <a href="index.php">View Portal</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php if ($success): ?>
        <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="section">
            <h2>Add New Event</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_event">
                
                <div class="form-group">
                    <label for="title">Event Title</label>
                    <input type="text" id="title" name="title" required placeholder="Enter event title">
                </div>
                
                <div class="form-group">
                    <label for="description">Event Description</label>
                    <textarea id="description" name="description" required placeholder="Enter event description..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="event_date">Event Date</label>
                    <input type="date" id="event_date" name="event_date" required>
                </div>
                
                <div class="form-group">
                    <label for="photo">Event Photo (Optional)</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="photo" name="photo" accept="image/*" class="file-input">
                        <label for="photo" class="file-input-label">
                            <strong>Choose a file</strong> or drag it here<br>
                            <small>Supported formats: JPG, PNG, GIF (Max 5MB)</small>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn">Add Event</button>
            </form>
        </div>

        <div class="section">
            <h2>Existing Events</h2>
            <?php if ($events && $events->num_rows > 0): ?>
                <?php while ($event = $events->fetch_assoc()): ?>
                <div class="event-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <div class="card-meta">
                                Event Date: <?php echo formatDate($event['event_date']); ?> | 
                                Posted by <?php echo htmlspecialchars($event['admin_name']); ?> on <?php echo formatDateTime($event['created_at']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin: 1rem 0; color: #555; line-height: 1.6;">
                        <?php echo nl2br(htmlspecialchars($event['description'])); ?>
                    </div>
                    
                    <?php if ($event['photo']): ?>
                        <img src="<?php echo UPLOAD_PATH . $event['photo']; ?>" alt="Event photo" class="event-image">
                    <?php endif; ?>
                    
                    <div class="card-actions">
                        <a href="?delete_event=<?php echo $event['id']; ?>" class="btn btn-danger btn-small" 
                           onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="event-card">
                    <p>No events found. Add your first event above.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>