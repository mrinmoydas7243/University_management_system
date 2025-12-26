<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'faculty') {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Faculty Dashboard | University Portal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --accent-color: #e74c3c;
      --success-color: #2ecc71;
      --warning-color: #f39c12;
      --light-color: #ecf0f1;
      --dark-color: #2c3e50;
      --sidebar-width: 240px;
      --header-height: 70px;
      --card-radius: 10px;
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background-color: #f8fafc;
      color: #333;
      line-height: 1.6;
    }
    
    .container {
      display: flex;
      min-height: 100vh;
    }
    
    /* Sidebar Styles */
    .sidebar {
      width: var(--sidebar-width);
      background: var(--primary-color);
      color: white;
      padding: 25px 0;
      position: fixed;
      height: 100%;
      transition: var(--transition);
      z-index: 1000;
      box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
    }
    
    .sidebar-header {
      text-align: center;
      margin-bottom: 30px;
      padding: 0 20px;
    }
    
    .sidebar-header img {
      width: 120px;
      height: auto;
      margin-bottom: 10px;
    }
    
    .sidebar ul {
      list-style: none;
    }
    
    .sidebar li {
      margin-bottom: 5px;
    }
    
    .sidebar a {
      display: flex;
      align-items: center;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      padding: 12px 25px;
      transition: var(--transition);
      font-size: 0.95rem;
      font-weight: 400;
      border-left: 4px solid transparent;
    }
    
    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      padding-left: 30px;
      border-left: 4px solid var(--secondary-color);
    }
    
    .sidebar a i {
      margin-right: 12px;
      width: 20px;
      text-align: center;
      font-size: 1.1rem;
    }
    
    .sidebar .active a {
      background: linear-gradient(90deg, rgba(52, 152, 219, 0.2) 0%, rgba(52, 152, 219, 0.05) 100%);
      color: white;
      font-weight: 500;
      border-left: 4px solid var(--secondary-color);
    }
    
    /* Main Content Styles */
    .main {
      flex: 1;
      margin-left: var(--sidebar-width);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
    }
    
    .header {
      background: white;
      padding: 0 30px;
      height: var(--header-height);
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    
    .header h1 {
      font-size: 1.4rem;
      color: var(--primary-color);
      font-weight: 600;
    }
    
    .profile {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .profile-info {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
    }
    
    .profile-name {
      font-weight: 500;
      color: var(--primary-color);
      font-size: 0.95rem;
    }
    
    .profile-role {
      font-size: 0.8rem;
      color: #7f8c8d;
      margin-top: 2px;
    }
    
    .profile img {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--light-color);
      transition: var(--transition);
    }
    
    .profile:hover img {
      border-color: var(--secondary-color);
    }
    
    /* Dashboard Cards */
    .dashboard {
      flex: 1;
      padding: 30px;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 25px;
    }
    
    .card {
      background: white;
      border-radius: var(--card-radius);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      padding: 25px;
      transition: var(--transition);
      cursor: pointer;
      border: 1px solid rgba(0, 0, 0, 0.03);
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      border-color: rgba(52, 152, 219, 0.2);
    }
    
    .card h3 {
      color: var(--primary-color);
      margin-bottom: 18px;
      font-size: 1.2rem;
      font-weight: 600;
      padding-bottom: 12px;
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    
    .card h3 i {
      color: var(--secondary-color);
    }
    
    .card p {
      margin-bottom: 12px;
      color: #555;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .card p i {
      width: 20px;
      color: var(--secondary-color);
    }
    
    .card .card-footer {
      margin-top: 15px;
      padding-top: 10px;
      border-top: 1px solid rgba(0, 0, 0, 0.05);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .card .badge {
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 500;
    }
    
    .badge-primary {
      background: rgba(52, 152, 219, 0.1);
      color: var(--secondary-color);
    }
    
    .badge-warning {
      background: rgba(243, 156, 18, 0.1);
      color: var(--warning-color);
    }
    
    .badge-danger {
      background: rgba(231, 76, 60, 0.1);
      color: var(--accent-color);
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
      .sidebar {
        width: 80px;
        overflow: hidden;
      }
      
      .sidebar-header img {
        width: 50px;
      }
      
      .sidebar-header h2,
      .sidebar a span {
        display: none;
      }
      
      .sidebar a {
        justify-content: center;
        padding: 15px 0;
      }
      
      .sidebar a i {
        margin-right: 0;
        font-size: 1.2rem;
      }
      
      .main {
        margin-left: 80px;
      }
    }
    
    @media (max-width: 768px) {
      .dashboard {
        grid-template-columns: 1fr;
      }
      
      .header {
        padding: 0 20px;
      }
      
      .profile-name,
      .profile-role {
        display: none;
      }
    }
    
    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .card {
      animation: fadeIn 0.5s ease-out forwards;
    }
    
    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }
    .card:nth-child(4) { animation-delay: 0.4s; }
  </style>
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <nav class="sidebar">
      <div class="sidebar-header">
        <img src="../assets/logo.png" alt="University Logo" />
      </div>
      <ul>
        <li class="active"><a href="../dashboard/faculty.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
        <li><a href="manage-classes.php"><i class="fas fa-chalkboard-teacher"></i><span>My Classes</span></a></li>
        <li><a href="../faculty/mark-attendance.php"><i class="fas fa-calendar-check"></i><span>Attendance</span></a></li>
        <li><a href="student-performance.php"><i class="fas fa-chart-bar"></i><span>Student Details</span></a></li>
        <li><a href="../faculty/upload-materials.php"><i class="fas fa-upload"></i><span>Upload Materials</span></a></li>
        <li><a href="change-password.php"><i class="fas fa-cog"></i><span>Settings</span></a></li>
        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
      </ul>      
    </nav>

    <!-- Main Content -->
    <main class="main">
      <header class="header">
        <h1>Faculty Dashboard</h1>
        <div class="profile">
          <div class="profile-info">
            <span class="profile-name"><?php echo htmlspecialchars($_SESSION['name'] ?? 'Faculty'); ?></span>
            <span class="profile-role">Faculty ID: <?php echo htmlspecialchars($_SESSION['userid'] ?? ''); ?></span>
          </div>
          <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['name'] ?? 'Faculty'); ?>&background=3498db&color=fff" alt="Profile" />
        </div>
      </header>

      <section class="dashboard">
        <!-- Today's Classes Card -->
        <div class="card" onclick="window.location.href='manage-classes.php'">
          <h3>Today's Classes <i class="fas fa-calendar-day"></i></h3>
          <p><i class="fas fa-clock"></i> 10:00 AM - MCA Sem 2 (DBMS)</p>
          <p><i class="fas fa-clock"></i> 1:00 PM - BCA Sem 4 (OOP)</p>
          <div class="card-footer">
            <span class="badge badge-primary">2 classes</span>
            <a href="#" style="color: var(--secondary-color); font-size: 0.85rem;">View schedule</a>
          </div>
        </div>
        
        <!-- Pending Attendance Card -->
        <div class="card" onclick="window.location.href='mark-attendance.php'">
          <h3>Pending Attendance <i class="fas fa-clipboard-list"></i></h3>
          <p><i class="fas fa-exclamation-circle" style="color: var(--warning-color);"></i> 2 classes to mark</p>
          <p><i class="fas fa-history"></i> Last marked: 2 days ago</p>
          <div class="card-footer">
            <span class="badge badge-warning">Pending</span>
            <a href="#" style="color: var(--secondary-color); font-size: 0.85rem;">Mark now</a>
          </div>
        </div>
        
        <!-- Student Queries Card -->
        <div class="card" onclick="window.location.href='student-queries.php'">
          <h3>Student Queries <i class="fas fa-question-circle"></i></h3>
          <p><i class="fas fa-envelope" style="color: var(--accent-color);"></i> 3 new messages</p>
          <p><i class="fas fa-check" style="color: var(--success-color);"></i> 5 resolved this week</p>
          <div class="card-footer">
            <span class="badge badge-primary">Unread</span>
            <a href="#" style="color: var(--secondary-color); font-size: 0.85rem;">View messages</a>
          </div>
        </div>
        
        <!-- Upcoming Meetings Card -->
        <div class="card" onclick="window.location.href='meetings.php'">
          <h3>Upcoming Meetings <i class="fas fa-users"></i></h3>
          <p><i class="fas fa-calendar-check" style="color: var(--secondary-color);"></i> Department Review – 5th May</p>
          <p><i class="fas fa-clock" style="color: var(--warning-color);"></i> Starts in 3 days</p>
          <div class="card-footer">
            <span class="badge badge-primary">Scheduled</span>
            <a href="#" style="color: var(--secondary-color); font-size: 0.85rem;">View calendar</a>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script>
    // Make all cards clickable
    document.querySelectorAll('.card').forEach(card => {
      card.addEventListener('click', function() {
        if(this.getAttribute('onclick')) {
          const clickAction = this.getAttribute('onclick');
          if(clickAction) eval(clickAction);
        }
      });
    });
    
    // Add hover effect to profile image
    const profileImg = document.querySelector('.profile img');
    profileImg.addEventListener('mouseenter', () => {
      profileImg.style.transform = 'scale(1.1)';
      profileImg.style.boxShadow = '0 0 0 3px rgba(52, 152, 219, 0.3)';
    });
    profileImg.addEventListener('mouseleave', () => {
      profileImg.style.transform = 'scale(1)';
      profileImg.style.boxShadow = 'none';
    });
  </script>
</body>
</html>