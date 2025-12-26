<?php
$conn = new mysqli("localhost", "root", "", "bums");

$sql = "SELECT * FROM materials ORDER BY upload_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Materials | Student Portal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary: #4361ee;
      --secondary: #3f37c9;
      --accent: #4895ef;
      --success: #4cc9f0;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --light-gray: #e9ecef;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7ff;
      color: var(--dark);
      line-height: 1.6;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
    }
    
    header {
      text-align: center;
      margin-bottom: 2.5rem;
    }
    
    .page-title {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
    }
    
    .page-subtitle {
      color: var(--gray);
      font-weight: normal;
      font-size: 1.1rem;
    }
    
    .search-filter {
      display: flex;
      justify-content: space-between;
      margin-bottom: 2rem;
      gap: 1rem;
      flex-wrap: wrap;
    }
    
    .search-box {
      flex: 1;
      min-width: 300px;
      position: relative;
    }
    
    .search-box input {
      width: 100%;
      padding: 0.75rem 1rem 0.75rem 3rem;
      border: 1px solid var(--light-gray);
      border-radius: 50px;
      font-size: 1rem;
      transition: all 0.3s;
    }
    
    .search-box input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(72, 149, 239, 0.2);
    }
    
    .search-box i {
      position: absolute;
      left: 1.25rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray);
    }
    
    .filter-dropdown {
      padding: 0.75rem 1rem;
      border: 1px solid var(--light-gray);
      border-radius: 50px;
      font-size: 1rem;
      background-color: white;
      min-width: 200px;
    }
    
    .materials-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 1.5rem;
    }
    
    .material-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s, box-shadow 0.3s;
      display: flex;
      flex-direction: column;
      height: 100%;
    }
    
    .material-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .card-header {
      padding: 1.5rem 1.5rem 0;
    }
    
    .file-type {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 50px;
      height: 50px;
      background-color: rgba(67, 97, 238, 0.1);
      border-radius: 12px;
      margin-bottom: 1rem;
      color: var(--primary);
      font-size: 1.5rem;
    }
    
    .card-title {
      font-size: 1.25rem;
      margin-bottom: 0.5rem;
      color: var(--dark);
    }
    
    .card-desc {
      color: var(--gray);
      margin-bottom: 1rem;
      font-size: 0.95rem;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    
    .card-body {
      padding: 0 1.5rem 1.5rem;
      flex-grow: 1;
    }
    
    .card-footer {
      padding: 1rem 1.5rem;
      background-color: var(--light);
      border-top: 1px solid var(--light-gray);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .upload-info {
      font-size: 0.85rem;
      color: var(--gray);
    }
    
    .uploader {
      font-weight: 600;
      color: var(--primary);
    }
    
    .download-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1.25rem;
      background-color: var(--primary);
      color: white;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 500;
      transition: background-color 0.3s;
    }
    
    .download-btn:hover {
      background-color: var(--secondary);
    }
    
    .no-materials {
      grid-column: 1 / -1;
      text-align: center;
      padding: 3rem;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .no-materials i {
      font-size: 3rem;
      color: var(--gray);
      margin-bottom: 1rem;
      opacity: 0.5;
    }
    
    .no-materials p {
      color: var(--gray);
      font-size: 1.1rem;
    }
    
    .file-icon {
      color: var(--primary);
    }
    
    @media (max-width: 768px) {
      .container {
        padding: 1.5rem;
      }
      
      .page-title {
        font-size: 2rem;
      }
      
      .materials-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1 class="page-title"><i class="fas fa-book-open"></i> Study Materials</h1>
      <p class="page-subtitle">Access all your learning resources in one place</p>
    </header>
    
    <div class="search-filter">
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search materials..." id="searchInput">
      </div>
      <select class="filter-dropdown" id="filterDropdown">
        <option value="all">All Materials</option>
        <option value="recent">Recently Added</option>
        <option value="lectures">Lecture Notes</option>
        <option value="assignments">Assignments</option>
        <option value="past_papers">Past Papers</option>
      </select>
    </div>
    
    <div class="materials-grid">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): 
          // Determine file type icon
          $file_ext = pathinfo($row['filename'], PATHINFO_EXTENSION);
          $file_icon = "fa-file";
          
          if (in_array($file_ext, ['pdf'])) $file_icon = "fa-file-pdf";
          elseif (in_array($file_ext, ['doc', 'docx'])) $file_icon = "fa-file-word";
          elseif (in_array($file_ext, ['ppt', 'pptx'])) $file_icon = "fa-file-powerpoint";
          elseif (in_array($file_ext, ['xls', 'xlsx'])) $file_icon = "fa-file-excel";
          elseif (in_array($file_ext, ['zip', 'rar'])) $file_icon = "fa-file-archive";
          elseif (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) $file_icon = "fa-file-image";
        ?>
          <div class="material-card">
            <div class="card-header">
              <div class="file-type">
                <i class="fas <?= $file_icon ?> file-icon"></i>
              </div>
              <h3 class="card-title"><?= htmlspecialchars($row['title']) ?></h3>
            </div>
            
            <div class="card-body">
              <p class="card-desc"><?= nl2br(htmlspecialchars($row['description'])) ?></p>
            </div>
            
            <div class="card-footer">
              <div class="upload-info">
                Uploaded by <span class="uploader"><?= htmlspecialchars($row['uploaded_by']) ?></span><br>
                <small><?= date('M d, Y', strtotime($row['upload_date'])) ?></small>
              </div>
              <a href="../faculty/uploads/<?= urlencode($row['filename']) ?>" class="download-btn" download>
                <i class="fas fa-download"></i> Download
              </a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="no-materials">
          <i class="fas fa-folder-open"></i>
          <p>No study materials available yet. Please check back later.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <script>
    // Simple search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const cards = document.querySelectorAll('.material-card');
      
      cards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const desc = card.querySelector('.card-desc').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || desc.includes(searchTerm)) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
    
    // Filter functionality (would need backend implementation for full functionality)
    document.getElementById('filterDropdown').addEventListener('change', function() {
      // This would ideally be handled with AJAX to reload filtered content
      // For now, it just shows all cards
      const cards = document.querySelectorAll('.material-card');
      cards.forEach(card => card.style.display = 'flex');
    });
  </script>
</body>
</html>

<?php $conn->close(); ?>