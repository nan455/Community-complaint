<?php
include 'config.php';
requireLogin();

// Fetch notices
$notices = $conn->query("SELECT n.*, u.name as admin_name FROM notices n JOIN users u ON n.created_by = u.id ORDER BY n.created_at DESC LIMIT 6");

// Fetch events
$events = $conn->query("SELECT e.*, u.name as admin_name FROM events e JOIN users u ON e.created_by = u.id ORDER BY e.event_date DESC LIMIT 4");

// Get user info
$user_id = $_SESSION['user_id'];
$user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY AREA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #667eea;
        }
        
        .hero {
            text-align: center;
            padding: 4rem 0;
            color: white;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #ff6b6b;
            color: white;
        }
        
        .btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .content {
            background: white;
            margin-top: -50px;
            border-radius: 30px 30px 0 0;
            padding: 3rem 0;
            position: relative;
            z-index: 10;
        }
        
        .section {
            padding: 3rem 0;
        }
        
        .section h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #333;
        }
        
        .notices-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .notice-card {
            background: linear-gradient(145deg, #f8f9ff, #e8ecff);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .notice-card:hover {
            transform: translateY(-5px);
        }
        
        .notice-priority-high {
            border-left: 5px solid #ff6b6b;
        }
        
        .notice-priority-medium {
            border-left: 5px solid #ffa726;
        }
        
        .notice-priority-low {
            border-left: 5px solid #66bb6a;
        }
        
        .notice-card h3 {
            color: #333;
            margin-bottom: 1rem;
        }
        
        .notice-meta {
            font-size: 0.9rem;
            color: #666;
            margin-top: 1rem;
        }
        
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .event-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
        }
        
        .event-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .event-content {
            padding: 1.5rem;
        }
        
        .event-date {
            background: #667eea;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .quick-actions {
            background: linear-gradient(145deg, #667eea, #764ba2);
            color: white;
            padding: 3rem 0;
            text-align: center;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .action-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .action-card:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-5px);
        }
        
        .action-card h3 {
            margin-bottom: 1rem;
        }
        
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem 0;
        }
        
        .user-info {
            background: rgba(255,255,255,0.1);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .nav-links {
                flex-direction: column;
                gap: 1rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
   

    <header>
        <nav class="container">
            <div class="logo"><?php echo SITE_NAME; ?></div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="complaints.php">My Complaints</a></li>
                <li><a href="submit_complaint.php">File Complaint</a></li>
                <?php if (isAdmin()): ?>
                <li><a href="admin.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="user-info" style="color:#333;">
                Welcome, <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['house_no']); ?>)
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h1><?php echo AREA_NAME; ?></h1>
                <p><?php echo AREA_DESCRIPTION; ?></p>
                <div class="cta-buttons">
                    <a href="submit_complaint.php" class="btn btn-primary">File a Complaint</a>
                    <a href="complaints.php" class="btn btn-secondary">View My Complaints</a>
                </div>
            </div>
        </section>

        <div class="content">
            <section class="section">
                <div class="container">
                    <h2>Important Notices</h2>
                    <div class="notices-grid">
                        <?php if ($notices && $notices->num_rows > 0): ?>
                            <?php while ($notice = $notices->fetch_assoc()): ?>
                            <div class="notice-card notice-priority-<?php echo $notice['priority']; ?>">
                                <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                                <p><?php echo nl2br(htmlspecialchars($notice['content'])); ?></p>
                                <div class="notice-meta">
                                    Posted by <?php echo htmlspecialchars($notice['admin_name']); ?> on <?php echo formatDate($notice['created_at']); ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="notice-card">
                                <h3>Welcome to the Community Portal</h3>
                                <p>Stay tuned for important announcements and updates from the community management.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="section" style="background: #f8f9fa;">
                <div class="container">
                    <h2>Recent Community Events</h2>
                    <div class="events-grid">
                        <?php if ($events && $events->num_rows > 0): ?>
                            <?php while ($event = $events->fetch_assoc()): ?>
                            <div class="event-card">
                                <?php if ($event['photo']): ?>
                                    <img src="<?php echo UPLOAD_PATH . $event['photo']; ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-image">
                                <?php else: ?>
                                    <div class="event-image" style="background: linear-gradient(45deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                        Community Event
                                    </div>
                                <?php endif; ?>
                                <div class="event-content">
                                    <span class="event-date"><?php echo formatDate($event['event_date']); ?></span>
                                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($event['description']); ?></p>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="event-card">
                                <div class="event-image" style="background: linear-gradient(45deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                    Coming Soon
                                </div>
                                <div class="event-content">
                                    <span class="event-date">TBA</span>
                                    <h3>Community Events Coming Soon</h3>
                                    <p>Stay tuned for exciting community events and activities!</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="quick-actions">
                <div class="container">
                    <h2>Quick Actions</h2>
                    <div class="actions-grid">
                        <div class="action-card">
                            <h3>File a Complaint</h3>
                            <p>Report issues like maintenance problems, security concerns, or other community matters.</p>
                            <a href="submit_complaint.php" class="btn btn-primary" style="margin-top: 1rem;">Submit Complaint</a>
                        </div>
                        <div class="action-card">
                            <h3>Track Complaints</h3>
                            <p>View the status of your submitted complaints and get updates on resolution progress.</p>
                            <a href="complaints.php" class="btn btn-primary" style="margin-top: 1rem;">View Status</a>
                        </div>
                        <div class="action-card">
                            <h3>Community Guidelines</h3>
                            <p>Learn about our community rules, policies, and guidelines for a harmonious living.</p>
                            <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Learn More</a>
                        </div>
                        <div class="action-card">
                            <h3>Contact Management</h3>
                            <p>Get in touch with the community management team for urgent matters or inquiries.</p>
                            <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Contact Us</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 <?php echo AREA_NAME; ?>. All rights reserved. | Powered by Community Portal</p>
        </div>
    </footer>
</body>
</html>