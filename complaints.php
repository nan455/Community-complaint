<?php
    include 'config.php';
    requireLogin();
    
    $user_id = $_SESSION['user_id'];
    
    // Get user complaints
    $complaints = $conn->query("
        SELECT * FROM complaints 
        WHERE user_id = $user_id 
        ORDER BY created_at DESC
    ");
    
    // Get user info
    $user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
    $user = $user_result->fetch_assoc();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints - <?php echo SITE_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .complaints-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .complaint-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            transition: all 0.3s;
        }
        
        .complaint-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .complaint-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .complaint-info h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .complaint-meta {
            color: #666;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-inprogress {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-resolved {
            background: #d4edda;
            color: #155724;
        }
        
        .complaint-description {
            margin: 1.5rem 0;
            color: #555;
            line-height: 1.6;
        }
        
        .complaint-image {
            max-width: 300px;
            max-height: 200px;
            border-radius: 10px;
            margin-top: 1rem;
        }
        
        .no-complaints {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .no-complaints h3 {
            margin-bottom: 1rem;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .navigation {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .navigation a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            margin: 0 0.5rem;
            transition: all 0.3s;
        }
        
        .navigation a:hover {
            background: rgba(255,255,255,0.3);
        }
        
        @media (max-width: 768px) {
            .complaint-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .complaints-container {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
   

    <div class="navigation">
        <a href="index.php">← Back to Home</a>
        <a href="submit_complaint.php">Submit New Complaint</a>
    </div>

    <div class="container">
        <div class="complaints-container">
            <div class="header">
                <h1>My Complaints</h1>
                <p>Track the status of your submitted complaints</p>
            </div>
            
            <?php if ($complaints && $complaints->num_rows > 0): ?>
                <?php while ($complaint = $complaints->fetch_assoc()): ?>
                <div class="complaint-card">
                    <div class="complaint-header">
                        <div class="complaint-info">
                            <h3><?php echo htmlspecialchars($complaint['category']); ?></h3>
                            <div class="complaint-meta">
                                <strong>Submitted:</strong> <?php echo formatDateTime($complaint['created_at']); ?>
                                <?php if ($complaint['updated_at'] != $complaint['created_at']): ?>
                                    <br><strong>Last Updated:</strong> <?php echo formatDateTime($complaint['updated_at']); ?>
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
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-complaints">
                    <h3>No Complaints Submitted</h3>
                    <p>You haven't submitted any complaints yet.</p>
                    <br>
                    <a href="submit_complaint.php" class="btn">Submit Your First Complaint</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>