<?php
session_start();
include('config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userid = $_POST['userid'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE userid = ? AND role = ?");
    $stmt->bind_param("ss", $userid, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['userid'] = $user['userid'];
            $_SESSION['role'] = $user['role'];

            if ($role == 'admin') header('Location: dashboard/admin.php');
            elseif ($role == 'faculty') header('Location: dashboard/faculty.php');
            else header('Location: dashboard/student.php');
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>University Portal - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    :root {
      --primary: #3498db;
      --secondary: #2c3e50;
      --success: #2ecc71;
      --danger: #e74c3c;
      --light: #ecf0f1;
      --dark: #34495e;
      --gray: #95a5a6;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
  background-color: #f5f7fa;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  /* Multiple backgrounds - image first, then gradient */
  background-image: 
    url('../assets/images.jpeg'),
    linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  background-blend-mode: overlay; /* Adjust blend mode as needed */
  background-size: cover; /* Cover the entire viewport */
  background-position: center; /* Center the image */
  background-repeat: no-repeat; /* Prevent image repeating */
  background-attachment: fixed; /* Optional: fixed background */
}
    .login-container {
      width: 100%;
      max-width: 420px;
      padding: 2rem;
    }

    .login-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .card-header {
      background: var(--secondary);
      color: white;
      padding: 1.5rem;
      text-align: center;
      position: relative;
    }

    .card-header h2 {
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .card-header p {
      opacity: 0.8;
      font-size: 0.9rem;
    }

    .logo {
      width: 70px;
      height: 70px;
      margin: 0 auto 1rem;
      display: block;
      background: white;
      border-radius: 50%;
      padding: 10px;
    }

    .card-body {
      padding: 2rem;
    }

    .form-group {
      margin-bottom: 1.25rem;
      position: relative;
    }

    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: var(--dark);
    }

    .input-group {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray);
    }

    .form-control {
      width: 100%;
      padding: 12px 15px 12px 40px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 15px;
      transition: all 0.3s;
    }

    .form-control:focus {
      outline: none;
      border-color: var(--primary);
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

    .btn {
      width: 100%;
      padding: 12px;
      border-radius: 6px;
      border: none;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn-primary {
      background: var(--primary);
      color: white;
    }

    .btn-primary:hover {
      background: #2980b9;
    }

    .forgot-link {
      display: block;
      text-align: right;
      margin-top: -10px;
      margin-bottom: 1.5rem;
      font-size: 0.85rem;
      color: var(--gray);
      text-decoration: none;
    }

    .forgot-link:hover {
      color: var(--primary);
    }

    .alert {
      padding: 12px 15px;
      border-radius: 6px;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .alert-danger {
      background: #fadbd8;
      color: var(--danger);
      border-left: 4px solid var(--danger);
    }

    .footer-links {
      margin-top: 1.5rem;
      text-align: center;
      font-size: 0.9rem;
      color: var(--gray);
    }

    .footer-links a {
      color: var(--primary);
      text-decoration: none;
    }

    .footer-links a:hover {
      text-decoration: underline;
    }

    .divider {
      display: flex;
      align-items: center;
      margin: 1.5rem 0;
      color: var(--gray);
      font-size: 0.85rem;
    }

    .divider::before, .divider::after {
      content: "";
      flex: 1;
      border-bottom: 1px solid #ddd;
    }

    .divider::before {
      margin-right: 1rem;
    }

    .divider::after {
      margin-left: 1rem;
    }

    .social-login {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .social-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 18px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .social-btn:hover {
      transform: translateY(-3px);
    }

    .google {
      background: #db4437;
    }

    .microsoft {
      background: #0078d4;
    }

    .facebook {
      background: #4267b2;
    }

    @media (max-width: 480px) {
      .login-container {
        padding: 1rem;
      }
      
      .login-card {
        border-radius: 8px;
      }
      
      .card-body {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <div class="card-header">
        <img src="assets\logo.png" alt="University Logo" class="logo">
        <h2>University Portal</h2>
        <p>Sign in to access your account</p>
      </div>
      
      <div class="card-body">
        <?php if (isset($error)): ?>
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo $error; ?></span>
          </div>
        <?php endif; ?>
        
        <form method="post">
          <div class="form-group">
            <label class="form-label">User ID</label>
            <div class="input-group">
              <i class="fas fa-user input-icon"></i>
              <input type="text" name="userid" class="form-control" placeholder="Enter your user ID" required>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-group">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role" class="form-control select-control" required>
              <option value="" disabled selected>Select your role</option>
              <option value="admin">Administrator</option>
              <option value="faculty">Faculty Member</option>
              <option value="student">Student</option>
            </select>
          </div>
          
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-sign-in-alt"></i> Login
          </button>
          
          <div class="divider">OR</div>
          
          <div class="social-login">
            <div class="social-btn google">
              <i class="fab fa-google"></i>
            </div>
            <div class="social-btn microsoft">
              <i class="fab fa-microsoft"></i>
            </div>
            <div class="social-btn facebook">
              <i class="fab fa-facebook-f"></i>
            </div>
          </div>
          
          <div class="footer-links">
            Don't have an account? <a href="register.php">Contact administrator</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Simple animation for social buttons
    document.querySelectorAll('.social-btn').forEach(btn => {
      btn.addEventListener('mouseover', () => {
        btn.style.transform = 'translateY(-3px)';
      });
      btn.addEventListener('mouseout', () => {
        btn.style.transform = 'translateY(0)';
      });
    });
  </script>
</body>
</html>
