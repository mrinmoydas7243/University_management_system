<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Dashboard | University Portal</title>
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
      justify-content: flex-end;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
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
    
    /* Student Profile Section */
    .student-details {
      padding: 0 30px 30px;
    }
    
    .student-details h2 {
      margin-bottom: 25px;
      color: var(--primary-color);
      font-weight: 600;
      font-size: 1.5rem;
      position: relative;
      padding-bottom: 10px;
    }
    
    .student-details h2::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background: var(--secondary-color);
      border-radius: 3px;
    }
    
    .profile-card {
      background: white;
      border-radius: var(--card-radius);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      padding: 30px;
      transition: var(--transition);
      border: 1px solid rgba(0, 0, 0, 0.03);
    }
    
    .profile-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
    }
    
    .profile-info-item {
      margin-bottom: 15px;
    }
    
    .profile-info-item strong {
      display: block;
      color: var(--primary-color);
      font-weight: 500;
      margin-bottom: 5px;
      font-size: 0.9rem;
    }
    
    .profile-info-item span {
      display: block;
      background: #f8f9fa;
      padding: 10px 15px;
      border-radius: 6px;
      color: #555;
      font-size: 0.95rem;
    }
    
    .edit-profile-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--secondary-color);
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      margin-top: 20px;
      transition: var(--transition);
      border: none;
      cursor: pointer;
    }
    
    .edit-profile-btn:hover {
      background: #2980b9;
      transform: translateY(-2px);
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
    .card:nth-child(5) { animation-delay: 0.5s; }
    .card:nth-child(6) { animation-delay: 0.6s; }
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
        <li class="active"><a href="student.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
        <li><a href="../student/attendance.html"><i class="fas fa-calendar-check"></i><span>Attendance</span></a></li>
        <li><a href="hostel.html"><i class="fas fa-bed"></i><span>Hostel</span></a></li>
        <li><a href="canteen.html"><i class="fas fa-utensils"></i><span>Canteen</span></a></li>
        <li><a href="../student/view-materials.php"><i class="fas fa-book"></i><span>Library</span></a></li>
        <li><a href="change-password.html"><i class="fas fa-cog"></i><span>Settings</span></a></li>
        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
      </ul>      
    </nav>

    <!-- Main Content -->
    <main class="main">
      <header class="header">
        <div class="profile">
          <div class="profile-info">
            <span class="profile-role"><?php echo "Welcome: {$_SESSION['userid']}";?>
            </span>
          </div>
          <img src="../assets/logo.png" alt="Profile" />
        </div>
      </header>

      <section class="dashboard">
        <!-- Dashboard Cards -->
        <div class="card" onclick="window.location.href='classes.html'">
          <h3>Today's Classes <i class="fas fa-chalkboard-teacher"></i></h3>
          <p><i class="fas fa-clock"></i> DBMS - 10:00 AM (Room A12)</p>
          <p><i class="fas fa-clock"></i> AI - 12:00 PM (Lab B05)</p>
          <div class="badge badge-primary" style="margin-top: 10px;">2 classes today</div>
        </div>
        
        <div class="card" onclick="window.location.href='../student/attendance.html'">
          <h3>Attendance <i class="fas fa-clipboard-check"></i></h3>
          <p><i class="fas fa-check-circle" style="color: var(--success-color);"></i> Current: 92% Present</p>
          <p><i class="fas fa-exclamation-triangle" style="color: var(--warning-color);"></i> 2 Absences this month</p>
          <div class="badge badge-primary" style="margin-top: 10px;">Good Standing</div>
        </div>
        
        <div class="card" onclick="window.location.href='notices.html'">
          <h3>Latest Notice <i class="fas fa-bullhorn"></i></h3>
          <p><i class="fas fa-calendar-day"></i> Midterm exams from 8th May</p>
          <p><i class="fas fa-book"></i> Syllabus updated for DBMS course</p>
          <div class="badge badge-primary" style="margin-top: 10px;">Important</div>
        </div>
        
        <div class="card" onclick="window.location.href='../student/events.html'">
          <h3>Upcoming Events <i class="fas fa-calendar-alt"></i></h3>
          <p><i class="fas fa-graduation-cap"></i> Tech Fest - 12th May</p>
          <p><i class="fas fa-users"></i> Career Fair - 18th May</p>
          <div class="badge badge-primary" style="margin-top: 10px;">2 events</div>
        </div>
        
        <div class="card" onclick="window.location.href='grades.html'">
          <h3>Academic Progress <i class="fas fa-chart-line"></i></h3>
          <p><i class="fas fa-percentage"></i> Overall: 88% (A)</p>
          <p><i class="fas fa-book-open"></i> DBMS: 92% | AI: 85%</p>
          <div class="badge badge-primary" style="margin-top: 10px;">Excellent</div>
        </div>
        
        <div class="card" onclick="window.location.href='resources.html'">
          <h3>Quick Actions <i class="fas fa-bolt"></i></h3>
          <p><i class="fas fa-download"></i> Download Timetable</p>
          <p><i class="fas fa-upload"></i> Submit Assignment</p>
          <div class="badge badge-primary" style="margin-top: 10px;">Resources</div>
        </div>
      </section>
      
      <!-- Student Profile Section -->
      <div class="student-details">
        <h2>Student Profile</h2>
        <div class="profile-card">
          <div class="profile-grid">
            <!-- Left Column -->
            <div>
              <div class="profile-info-item">
                <strong>Full Name</strong>
                <span id="student-name">Mrinmoy Das</span>
              </div>
              <div class="profile-info-item">
                <strong>Roll Number</strong>
                <span id="roll-no">22010301269</span>
              </div>
              <div class="profile-info-item">
                <strong>Course</strong>
                <span id="course">Master of Computer Applications (MCA)</span>
              </div>
              <div class="profile-info-item">
                <strong>Academic Details</strong>
                <span id="academic-info">2024-25 | Semester 2 | Section B</span>
              </div>
            </div>
            
            <!-- Right Column -->
            <div>
              <div class="profile-info-item">
                <strong>Date of Birth</strong>
                <span id="dob">17th May, 2002</span>
              </div>
              <div class="profile-info-item">
                <strong>Contact Email</strong>
                <span id="email">mrinmoydas@university.edu</span>
              </div>
              <div class="profile-info-item">
                <strong>Phone Number</strong>
                <span id="phone">+91 98765 43210</span>
              </div>
              <div class="profile-info-item">
                <strong>University ID</strong>
                <span id="abc-id">UNI2025XYZ</span>
              </div>
            </div>
            
            <!-- Full Width Row -->
            <div style="grid-column: 1 / -1;">
              <div class="profile-info-item">
                <strong>Permanent Address</strong>
                <span id="address">123 College Road, Kolkata, West Bengal, India - 700001</span>
              </div>
            </div>
          </div>
          
          <button class="edit-profile-btn">
            <i class="fas fa-user-edit"></i> Edit Profile Information
          </button>
        </div>
      </div>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Make all cards clickable
      document.querySelectorAll('.card').forEach(card => {
        card.style.cursor = 'pointer';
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
    });
  </script>
</body>
</html>