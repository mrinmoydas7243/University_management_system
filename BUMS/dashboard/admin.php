<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - BUMS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #4361ee;
      --primary-dark: #3a56d4;
      --secondary-color: #3f37c9;
      --accent-color: #f72585;
      --success-color: #4cc9f0;
      --warning-color: #f8961e;
      --danger-color: #ef233c;
      --light-color: #f8f9fa;
      --dark-color: #212529;
      --gray-color: #adb5bd;
      --bg-color: #f1f5f9;
      --sidebar-width: 280px;
      --topbar-height: 70px;
      --transition: all 0.3s ease;
      --border-radius: 12px;
      --box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: var(--bg-color);
      color: var(--dark-color);
      overflow-x: hidden;
    }

    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      height: 100vh;
      width: var(--sidebar-width);
      background: var(--primary-color);
      padding: 20px 0;
      color: white;
      transition: var(--transition);
      z-index: 1000;
      overflow-y: auto;
    }

    .sidebar-header {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 20px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-header img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 10px;
    }

    .sidebar-header h2 {
      font-size: 1.2rem;
      font-weight: 600;
    }

    .sidebar-menu {
      padding: 20px;
    }

    .sidebar-menu a {
      display: flex;
      align-items: center;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      padding: 12px 15px;
      margin: 5px 0;
      border-radius: 8px;
      transition: var(--transition);
      font-size: 0.95rem;
    }

    .sidebar-menu a:hover, .sidebar-menu a.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .sidebar-menu a i {
      margin-right: 12px;
      font-size: 1.1rem;
      width: 20px;
      text-align: center;
    }

    .sidebar-menu .menu-title {
      color: rgba(255, 255, 255, 0.6);
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin: 20px 0 10px;
      padding-left: 15px;
    }

    .sidebar-footer {
      position: absolute;
      bottom: 0;
      width: 100%;
      padding: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .user-profile {
      display: flex;
      align-items: center;
    }

    .user-profile img {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      margin-right: 10px;
    }

    .user-info h4 {
      font-size: 0.9rem;
      margin-bottom: 2px;
    }

    .user-info p {
      font-size: 0.75rem;
      color: rgba(255, 255, 255, 0.6);
    }

    .main {
      margin-left: var(--sidebar-width);
      padding: 30px;
      min-height: 100vh;
      transition: var(--transition);
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      background: white;
      padding: 15px 25px;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
    }

    .topbar-left h1 {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--dark-color);
    }

    .topbar-right {
      display: flex;
      align-items: center;
    }

    .search-bar {
      position: relative;
      margin-right: 20px;
    }

    .search-bar input {
      padding: 8px 15px 8px 35px;
      border-radius: 20px;
      border: 1px solid var(--gray-color);
      outline: none;
      width: 200px;
      transition: var(--transition);
    }

    .search-bar input:focus {
      border-color: var(--primary-color);
      width: 250px;
    }

    .search-bar i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-color);
    }

    .notifications {
      position: relative;
      margin-right: 20px;
    }

    .notification-icon {
      font-size: 1.2rem;
      color: var(--dark-color);
      cursor: pointer;
      position: relative;
    }

    .notification-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background: var(--accent-color);
      color: white;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.6rem;
      font-weight: 600;
    }

    .user-actions {
      display: flex;
      align-items: center;
    }

    .user-actions img {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      margin-right: 10px;
      cursor: pointer;
    }

    .user-actions .dropdown {
      position: relative;
    }

    .dropdown-toggle {
      display: flex;
      align-items: center;
      cursor: pointer;
    }

    .dropdown-toggle i {
      margin-left: 5px;
      font-size: 0.8rem;
    }

    .dropdown-menu {
      position: absolute;
      right: 0;
      top: 50px;
      background: white;
      min-width: 180px;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 10px 0;
      opacity: 0;
      visibility: hidden;
      transition: var(--transition);
      z-index: 100;
    }

    .dropdown-menu.show {
      opacity: 1;
      visibility: visible;
      top: 45px;
    }

    .dropdown-menu a {
      display: block;
      padding: 8px 20px;
      color: var(--dark-color);
      text-decoration: none;
      font-size: 0.9rem;
      transition: var(--transition);
    }

    .dropdown-menu a:hover {
      background: var(--light-color);
      color: var(--primary-color);
    }

    .dropdown-divider {
      height: 1px;
      background: var(--light-color);
      margin: 5px 0;
    }

    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      border-radius: var(--border-radius);
      padding: 25px;
      box-shadow: var(--box-shadow);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .card-icon {
      position: absolute;
      right: 20px;
      top: 20px;
      font-size: 2.5rem;
      opacity: 0.2;
      color: var(--primary-color);
    }

    .card-stats {
      display: flex;
      align-items: flex-end;
      margin-top: 10px;
    }

    .card-stats h3 {
      font-size: 2rem;
      font-weight: 600;
      margin-right: 10px;
      line-height: 1;
    }

    .card-stats span {
      font-size: 0.9rem;
      color: var(--gray-color);
      margin-bottom: 5px;
    }

    .card-footer {
      margin-top: 15px;
      padding-top: 15px;
      border-top: 1px solid var(--light-color);
      font-size: 0.85rem;
      color: var(--gray-color);
    }

    .card-footer i {
      margin-right: 5px;
    }

    .card-success .card-icon {
      color: var(--success-color);
    }

    .card-warning .card-icon {
      color: var(--warning-color);
    }

    .card-danger .card-icon {
      color: var(--danger-color);
    }

    .card-primary .card-icon {
      color: var(--primary-color);
    }

    .content-section {
      background: white;
      border-radius: var(--border-radius);
      padding: 25px;
      box-shadow: var(--box-shadow);
      margin-bottom: 30px;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .section-header h2 {
      font-size: 1.3rem;
      font-weight: 600;
    }

    .section-header a {
      color: var(--primary-color);
      text-decoration: none;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
    }

    .section-header a i {
      margin-left: 5px;
      font-size: 0.8rem;
    }

    .table-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid var(--light-color);
    }

    th {
      font-weight: 500;
      color: var(--dark-color);
      background: rgba(67, 97, 238, 0.05);
    }

    tr:hover {
      background: rgba(67, 97, 238, 0.02);
    }

    .status {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .status-active {
      background: rgba(76, 201, 240, 0.1);
      color: var(--success-color);
    }

    .status-pending {
      background: rgba(248, 150, 30, 0.1);
      color: var(--warning-color);
    }

    .status-inactive {
      background: rgba(239, 35, 60, 0.1);
      color: var(--danger-color);
    }

    .btn {
      display: inline-block;
      padding: 8px 15px;
      border-radius: 6px;
      font-size: 0.85rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      border: none;
    }

    .btn-primary {
      background: var(--primary-color);
      color: white;
    }

    .btn-primary:hover {
      background: var(--primary-dark);
    }

    .btn-outline {
      background: transparent;
      border: 1px solid var(--primary-color);
      color: var(--primary-color);
    }

    .btn-outline:hover {
      background: var(--primary-color);
      color: white;
    }

    .btn-sm {
      padding: 5px 10px;
      font-size: 0.75rem;
    }

    .chart-container {
      height: 300px;
      margin-top: 20px;
    }

    .footer {
      text-align: center;
      padding: 20px;
      color: var(--gray-color);
      font-size: 0.85rem;
    }

    /* Toggle sidebar */
    .sidebar-toggle {
      display: none;
      position: fixed;
      right: 20px;
      top: 20px;
      background: var(--primary-color);
      color: white;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 1001;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    /* Responsive */
    @media (max-width: 992px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .main {
        margin-left: 0;
      }

      .sidebar-toggle {
        display: flex;
      }
    }

    @media (max-width: 768px) {
      .topbar {
        flex-direction: column;
        align-items: flex-start;
      }

      .topbar-right {
        margin-top: 15px;
        width: 100%;
        justify-content: space-between;
      }

      .search-bar input {
        width: 150px;
      }

      .search-bar input:focus {
        width: 180px;
      }
    }

    @media (max-width: 576px) {
      .card-container {
        grid-template-columns: 1fr;
      }

      .search-bar {
        margin-right: 10px;
      }

      .notifications {
        margin-right: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="sidebar-toggle">
    <i class="fas fa-bars"></i>
  </div>

  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../assets/logo.png" alt="BUMS Logo">
      <h2>BUMS Admin</h2>
    </div>

    <div class="sidebar-menu">
      <div class="menu-title">Main</div>
      <a href="#" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      
      <div class="menu-title">Management</div>
      <a href="#"><i class="fas fa-users-cog"></i> Manage Users</a>
      <a href="../admin/register-faculty.php"><i class="fas fa-chalkboard-teacher"></i> Faculty</a>
      <a href="../admin/register-student.php"><i class="fas fa-user-graduate"></i> Students</a>
      
      <div class="menu-title">Content</div>
      <a href="#"><i class="fas fa-newspaper"></i> Announcements</a>
    </div>

    <div class="sidebar-footer">
      <div class="user-profile">
        <div class="user-info">
          <p>Super Admin</p>
        </div>
      </div>
    </div>
  </div>

  <div class="main">
    <div class="topbar">
      <div class="topbar-left">
        <h1>Dashboard Overview</h1>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <i class="fas fa-search"></i>
          <input type="text" placeholder="Search...">
        </div>
        <div class="notifications">
          <div class="notification-icon">
            <i class="fas fa-bell"></i>
            <span class="notification-badge">5</span>
          </div>
        </div>
        <div class="user-actions">
          <div class="dropdown">
            <div class="dropdown-toggle">
              <img src="../assets/logo.png" alt="User Profile">
              <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-menu">
              <a href="#"><i class="fas fa-user"></i> My Profile</a>
              <a href="#"><i class="fas fa-cog"></i> Settings</a>
              <div class="dropdown-divider"></div>
              <a href="../logout.php?logout=true"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card-container">
      <div class="card card-primary">
        <i class="fas fa-user-graduate card-icon"></i>
        <h3>Total Students</h3>
        <div class="card-stats">
          <h3>1,248</h3>
          <span>+12% from last month</span>
        </div>
        <div class="card-footer">
          <i class="fas fa-calendar"></i> Updated today
        </div>
      </div>
      <div class="card card-success">
        <i class="fas fa-chalkboard-teacher card-icon"></i>
        <h3>Faculty Members</h3>
        <div class="card-stats">
          <h3>87</h3>
          <span>+3 new this month</span>
        </div>
        <div class="card-footer">
          <i class="fas fa-calendar"></i> Updated today
        </div>
      </div>
    </div>

    <div class="content-section">
      <div class="section-header">
        <h2>Quick Actions</h2>
      </div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
        <button class="btn btn-primary" onclick="window.location.href='../admin/register-student.php'"style="padding: 12px; display: flex; flex-direction: column; align-items: center;">
          <i class="fas fa-user-plus" style="font-size: 1.5rem; margin-bottom: 8px;"></i>
          Add New Student
        </button>
        <button class="btn btn-primary" onclick="window.location.href='../admin/register-faculty.php'" style="padding: 12px; display: flex; flex-direction: column; align-items: center;">
          <i class="fas fa-chalkboard-teacher" style="font-size: 1.5rem; margin-bottom: 8px;"></i>
          Add Faculty
        </button>
        <button class="btn btn-primary" style="padding: 12px; display: flex; flex-direction: column; align-items: center;">
          <i class="fas fa-book" style="font-size: 1.5rem; margin-bottom: 8px;"></i>
          Upload Material
        </button>
        <button class="btn btn-primary" style="padding: 12px; display: flex; flex-direction: column; align-items: center;">
          <i class="fas fa-bullhorn" style="font-size: 1.5rem; margin-bottom: 8px;"></i>
          Send Announcement
        </button>
      </div>
    </div>

    <div class="footer">
      <p>© 2023 BUMS Admin Dashboard. All rights reserved.</p>
    </div>
  </div>

  <script>
    // Toggle sidebar on mobile
    document.querySelector('.sidebar-toggle').addEventListener('click', function() {
      document.querySelector('.sidebar').classList.toggle('show');
    });

    // Toggle dropdown menu
    document.querySelector('.dropdown-toggle').addEventListener('click', function() {
      document.querySelector('.dropdown-menu').classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
      if (!event.target.closest('.dropdown')) {
        document.querySelector('.dropdown-menu').classList.remove('show');
      }
    });

    // Update current date
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.querySelector('.current-date').textContent = new Date().toLocaleDateString('en-US', options);
  </script>
</body>
</html>