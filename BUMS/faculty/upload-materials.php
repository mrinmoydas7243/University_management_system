<?php
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $conn = new mysqli("localhost", "root", "", "bums");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $title         = $conn->real_escape_string($_POST['title']);
    $description   = $conn->real_escape_string($_POST['description']);
    $subject       = $conn->real_escape_string($_POST['subject']);
    $material_type = $conn->real_escape_string($_POST['material_type']);
    $uploaded_by = $_SESSION['userid'];
    $file          = $_FILES['file'];

    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir);

    $fileExtension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $newFilename   = uniqid() . '.' . $fileExtension;
    $targetFile    = $targetDir . $newFilename;

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        $sql = "INSERT INTO materials (title, description, filename, uploaded_by, subject, material_type)
                VALUES ('$title', '$description', '$newFilename', '$uploaded_by', '$subject', '$material_type')";
        if ($conn->query($sql) === TRUE) {
            $success = "Material uploaded successfully!";
        } else {
            $error = "Database error: " . $conn->error;
        }
    } else {
        $error = "Failed to upload file.";
    }

    $conn->close();
}

// Fetch recent uploads
$recentUploads = [];
$conn = new mysqli("localhost", "root", "", "bums");
if (!$conn->connect_error) {
    $result = $conn->query("SELECT * FROM materials ORDER BY upload_date DESC LIMIT 5");
    if ($result) {
        $recentUploads = $result->fetch_all(MYSQLI_ASSOC);
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Study Materials | Faculty Portal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #3498db;
      --secondary-color: #2c3e50;
      --success-color: #2ecc71;
      --warning-color: #f39c12;
      --danger-color: #e74c3c;
      --light-color: #f8f9fa;
      --dark-color: #343a40;
      --card-radius: 10px;
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #f5f7fa;
      color: #333;
      padding: 40px;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
    }

    .upload-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .upload-header h1 {
      color: var(--secondary-color);
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .upload-header p {
      color: #6c757d;
      font-size: 1rem;
    }

    .upload-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }

    .upload-card {
      background: white;
      border-radius: var(--card-radius);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      padding: 30px;
      transition: var(--transition);
    }

    .upload-card:hover {
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .form-header {
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 1px solid #eee;
    }

    .form-header h2 {
      color: var(--secondary-color);
      font-size: 1.5rem;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--secondary-color);
    }

    .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 1rem;
      transition: var(--transition);
    }

    .form-control:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    }

    .select-control {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 15px;
      padding-right: 35px;
    }

    .radio-group {
      display: flex;
      gap: 15px;
      margin-top: 10px;
    }

    .radio-option {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .file-upload {
      position: relative;
      margin-bottom: 20px;
    }

    .file-upload-input {
      width: 100%;
      padding: 40px 20px;
      border: 2px dashed #ddd;
      border-radius: var(--card-radius);
      text-align: center;
      transition: var(--transition);
      cursor: pointer;
    }

    .file-upload-input:hover {
      border-color: var(--primary-color);
      background: rgba(52, 152, 219, 0.05);
    }

    .file-upload-input.has-file {
      border-color: var(--success-color);
      background: rgba(46, 204, 113, 0.05);
    }

    .file-upload-label {
      display: block;
      font-size: 1.1rem;
      color: #555;
      margin-bottom: 10px;
    }

    .file-upload-label i {
      font-size: 2rem;
      color: var(--primary-color);
      margin-bottom: 15px;
      display: block;
    }

    .file-name {
      margin-top: 10px;
      font-size: 0.9rem;
      color: var(--secondary-color);
      font-weight: 500;
    }

    .file-input {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      opacity: 0;
      cursor: pointer;
    }

    .btn {
      padding: 12px 25px;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border: none;
    }

    .btn-primary {
      background: var(--primary-color);
      color: white;
    }

    .btn-primary:hover {
      background: #2980b9;
      transform: translateY(-2px);
    }

    .btn-block {
      display: block;
      width: 100%;
    }

    .alert {
      padding: 15px;
      border-radius: 6px;
      margin-bottom: 25px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .alert-success {
      background: rgba(46, 204, 113, 0.1);
      color: var(--success-color);
      border-left: 4px solid var(--success-color);
    }

    .alert-danger {
      background: rgba(231, 76, 60, 0.1);
      color: var(--danger-color);
      border-left: 4px solid var(--danger-color);
    }

    .recent-uploads {
      margin-top: 20px;
    }

    .recent-uploads h3 {
      color: var(--secondary-color);
      margin-bottom: 20px;
      font-size: 1.3rem;
      position: relative;
      padding-bottom: 10px;
    }

    .recent-uploads h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 3px;
      background: var(--primary-color);
      border-radius: 2px;
    }

    .uploads-list {
      list-style: none;
    }

    .upload-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px;
      border-bottom: 1px solid #eee;
      transition: var(--transition);
    }

    .upload-item:hover {
      background-color: #f8f9fa;
    }

    .upload-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .file-icon {
      width: 40px;
      height: 40px;
      background: var(--light-color);
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary-color);
    }

    .file-details h4 {
      color: var(--secondary-color);
      margin-bottom: 5px;
    }

    .file-meta {
      font-size: 0.85rem;
      color: #6c757d;
    }

    .file-actions {
      display: flex;
      gap: 15px;
    }

    .file-action {
      color: var(--primary-color);
      cursor: pointer;
      transition: var(--transition);
    }

    .file-action:hover {
      color: #2980b9;
    }

    .file-action.delete {
      color: var(--danger-color);
    }

    .file-action.delete:hover {
      color: #c82333;
    }

    @media (max-width: 992px) {
      .upload-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      body {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="upload-header">
      <h1><i class="fas fa-cloud-upload-alt"></i> Upload Study Materials</h1>
      <p>Share educational resources with your students</p>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?php echo $success; ?></span>
      </div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <span><?php echo $error; ?></span>
      </div>
    <?php endif; ?>

    <div class="upload-grid">
      <div class="upload-card">
        <div class="form-header">
        <a href="../dashboard/faculty.php" class="btn btn-primary">Back to Dashboard</a>
          <h2>Upload New Material</h2>
        </div>

        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="title">Material Title</label>
            <input type="text" id="title" name="title" class="form-control" placeholder="Enter material title" required>
          </div>

          <div class="form-group">
            <label for="subject">Subject</label>
            <select id="subject" name="subject" class="form-control select-control" required>
              <option value="">-- Select Subject --</option>
              <option value="MCA-AI">MCA - Artificial Intelligence</option>
              <option value="MCA-DBMS">MCA - Database Management</option>
              <option value="MCA-OS">MCA - Operating Systems</option>
              <option value="MCA-NET">MCA - Computer Networks</option>
              <option value="MCA-PHP">MCA - PHP With Laravel</option>

            </select>
          </div>

          <div class="form-group">
            <label>Material Type</label>
            <div class="radio-group">
              <label class="radio-option">
                <input type="radio" name="material_type" value="lecture" checked> Lecture Notes
              </label>
              <label class="radio-option">
                <input type="radio" name="material_type" value="assignment"> Assignment
              </label>
              <label class="radio-option">
                <input type="radio" name="material_type" value="reference"> Reference
              </label>
            </div>
          </div>

          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" rows="4" placeholder="Brief description of the material"></textarea>
          </div>

          <div class="form-group">
            <label>Upload File</label>
            <div class="file-upload">
              <div class="file-upload-input" id="fileUploadArea">
                <div class="file-upload-label">
                  <i class="fas fa-cloud-upload-alt"></i>
                  <span>Click to browse or drag & drop files here</span>
                  <div class="file-name" id="fileName">No file selected</div>
                </div>
              </div>
              <input type="file" name="file" id="fileInput" class="file-input" required>
            </div>
            <small>Supported formats: PDF, DOCX, PPTX, ZIP (Max 25MB)</small>
          </div>

          <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-upload"></i> Upload Material
          </button>

        </form>
      </div>

      <div class="upload-card">
        <div class="form-header">
          <h2>Recent Uploads</h2>
        </div>

        <div class="recent-uploads">
          <?php if (!empty($recentUploads)): ?>
            <ul class="uploads-list">
              <?php foreach ($recentUploads as $upload): ?>
                <li class="upload-item">
                  <div class="upload-info">
                    <div class="file-icon">
                      <?php 
                        $extension = pathinfo($upload['filename'], PATHINFO_EXTENSION);
                        if ($extension === 'pdf') {
                          echo '<i class="fas fa-file-pdf"></i>';
                        } elseif (in_array($extension, ['doc', 'docx'])) {
                          echo '<i class="fas fa-file-word"></i>';
                        } elseif (in_array($extension, ['ppt', 'pptx'])) {
                          echo '<i class="fas fa-file-powerpoint"></i>';
                        } elseif (in_array($extension, ['xls', 'xlsx'])) {
                          echo '<i class="fas fa-file-excel"></i>';
                        } elseif ($extension === 'zip') {
                          echo '<i class="fas fa-file-archive"></i>';
                        } else {
                          echo '<i class="fas fa-file"></i>';
                        }
                      ?>
                    </div>
                    <div class="file-details">
                      <h4><?php echo htmlspecialchars($upload['title']); ?></h4>
                      <div class="file-meta">
                        <?php echo htmlspecialchars($upload['subject']); ?> • 
                        <?php echo date('M d, Y', strtotime($upload['upload_date'])); ?>
                      </div>
                    </div>
                  </div>
                  <div class="file-actions">
                    <a href="uploads/<?php echo htmlspecialchars($upload['filename']); ?>" download class="file-action" title="Download">
                      <i class="fas fa-download"></i>
                    </a>
                    <a href="#" class="file-action delete" title="Delete">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p>No recent uploads found.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    // File upload interaction
    const fileInput = document.getElementById('fileInput');
    const fileUploadArea = document.getElementById('fileUploadArea');
    const fileName = document.getElementById('fileName');

    fileInput.addEventListener('change', function() {
      if (this.files.length > 0) {
        fileName.textContent = this.files[0].name;
        fileUploadArea.classList.add('has-file');
      } else {
        fileName.textContent = 'No file selected';
        fileUploadArea.classList.remove('has-file');
      }
    });

    // Drag and drop functionality
    fileUploadArea.addEventListener('dragover', (e) => {
      e.preventDefault();
      fileUploadArea.style.borderColor = 'var(--primary-color)';
      fileUploadArea.style.backgroundColor = 'rgba(52, 152, 219, 0.1)';
    });

    fileUploadArea.addEventListener('dragleave', () => {
      fileUploadArea.style.borderColor = '#ddd';
      fileUploadArea.style.backgroundColor = '';
    });

    fileUploadArea.addEventListener('drop', (e) => {
      e.preventDefault();
      fileUploadArea.style.borderColor = '#ddd';
      fileUploadArea.style.backgroundColor = '';
      
      if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
        fileName.textContent = e.dataTransfer.files[0].name;
        fileUploadArea.classList.add('has-file');
      }
    });

    // Delete confirmation
    document.querySelectorAll('.file-action.delete').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this file?')) {
          // In a real application, this would make an AJAX call to delete the file
          alert('File deletion would be implemented here');
        }
      });
    });
  </script>
</body>
</html>