<?php
    include 'config.php';
    requireLogin();
    
    $user_id = $_SESSION['user_id'];
    $success = '';
    $error = '';
    
    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $category = sanitizeInput($_POST['category']);
        $description = sanitizeInput($_POST['description']);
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
            $stmt = $conn->prepare("INSERT INTO complaints (user_id, category, description, photo) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $user_id, $category, $description, $photo);
            
            if ($stmt->execute()) {
                $success = "Your complaint has been submitted successfully! You can track its progress in 'My Complaints' section.";
            } else {
                $error = "Failed to submit complaint. Please try again.";
            }
        }
    }
    
    // Get user info
    $user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
    $user = $user_result->fetch_assoc();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint - <?php echo SITE_NAME; ?></title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .header p {
            color: #666;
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
        
        .file-preview {
            margin-top: 1rem;
            max-width: 300px;
            border-radius: 10px;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            margin-right: 1rem;
            width: auto;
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
    </style>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    var preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</head>
<body>
   

    <div class="navigation">
        <a href="index.php">← Back to Home</a>
        <a href="complaints.php">View My Complaints</a>
    </div>

    <div class="container">
        <div class="form-container">
            <div class="header">
                <h1>Submit a Complaint</h1>
                <p>Report any issues or concerns regarding our community</p>
            </div>
            
            <?php if ($success): ?>
            <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">Select a category</option>
                        <option value="Maintenance">Maintenance Issue</option>
                        <option value="Security">Security Concern</option>
                        <option value="Cleanliness">Cleanliness Issue</option>
                        <option value="Noise">Noise Complaint</option>
                        <option value="Parking">Parking Issue</option>
                        <option value="Common Area">Common Area Issue</option>
                        <option value="Water Supply">Water Supply Problem</option>
                        <option value="Electricity">Electrical Issue</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required placeholder="Please provide detailed description of the issue, including location, time, and any relevant details..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="photo">Attach Photo (Optional)</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="photo" name="photo" accept="image/*" class="file-input" onchange="previewImage(this)">
                        <label for="photo" class="file-input-label">
                            <strong>Choose a file</strong> or drag it here<br>
                            <small>Supported formats: JPG, PNG, GIF (Max 5MB)</small>
                        </label>
                    </div>
                    <img id="imagePreview" class="file-preview" style="display: none;">
                </div>
                
                <button type="submit" class="btn">Submit Complaint</button>
            </form>
        </div>
    </div>
</body>
</html>

