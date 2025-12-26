<?php
$successMessage = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $conn = new mysqli("localhost", "root", "", "bums");

  if ($conn->connect_error) {
    $errorMessage = "Connection failed: " . $conn->connect_error;
  } else {
    $userid     = $conn->real_escape_string($_POST['userid']);
    $password   = $_POST['password'];
    $name       = $conn->real_escape_string($_POST['name']);
    $department = $conn->real_escape_string($_POST['department']);
    $semester   = (int)$_POST['semester'];
    $email      = $conn->real_escape_string($_POST['email']);
    $phone      = $conn->real_escape_string($_POST['phone']);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $userInsert = "INSERT INTO users (userid, password, role) VALUES ('$userid', '$hashedPassword', 'student')";
    if ($conn->query($userInsert) === TRUE) {
      $studentInsert = "INSERT INTO students (userid, name, department, semester, email, phone)
                        VALUES ('$userid', '$name', '$department', $semester, '$email', '$phone')";
      if ($conn->query($studentInsert) === TRUE) {
        $successMessage = "Student registered successfully!";
      } else {
        $errorMessage = "Error in students table: " . $conn->error;
      }
    } else {
      $errorMessage = "Error in users table: " . $conn->error;
    }

    $conn->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Student - BUMS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
      --border-radius: 8px;
      --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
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
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .registration-container {
      width: 100%;
      max-width: 800px;
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      overflow: hidden;
    }

    .registration-header {
      background: var(--primary-color);
      color: white;
      padding: 20px;
      text-align: center;
      position: relative;
    }

    .registration-header h2 {
      font-size: 1.8rem;
      font-weight: 600;
    }

    .back-button {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: white;
      text-decoration: none;
      font-size: 1.2rem;
    }

    .registration-form {
      padding: 30px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group.full-width {
      grid-column: span 2;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--dark-color);
    }

    .input-wrapper {
      position: relative;
    }

    input, select {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid var(--gray-color);
      border-radius: var(--border-radius);
      font-size: 1rem;
      transition: var(--transition);
    }

    input:focus, select:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }

    .input-icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-color);
    }

    .password-toggle {
      cursor: pointer;
    }

    .form-actions {
      grid-column: span 2;
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-top: 20px;
    }

    .btn {
      padding: 12px 25px;
      border-radius: var(--border-radius);
      font-size: 1rem;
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

    .form-footer {
      text-align: center;
      margin-top: 20px;
      color: var(--gray-color);
      font-size: 0.9rem;
    }

    .form-footer a {
      color: var(--primary-color);
      text-decoration: none;
    }

    .error-message {
      color: var(--danger-color);
      font-size: 0.8rem;
      margin-top: 5px;
      display: none;
    }

    input:invalid, select:invalid {
      border-color: var(--danger-color);
    }

    input:invalid + .error-message {
      display: block;
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }

      .form-group.full-width {
        grid-column: span 1;
      }

      .form-actions {
        grid-column: span 1;
        flex-direction: column;
      }

      .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="registration-container">
    <div class="registration-header">
      <a href="../dashboard/admin.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
      </a>
      <h2>Register New Student</h2>
    </div>

    <form action="register-student.php" method="POST" class="registration-form" id="studentForm">
      <div class="form-grid">
        <div class="form-group">
          <label for="userid">Student ID</label>
          <div class="input-wrapper">
            <input type="text" id="userid" name="userid" required>
            <i class="fas fa-id-card input-icon"></i>
          </div>
          <div class="error-message">Must be at least 8 alphanumeric characters</div>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <input type="password" id="password" name="password" pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$" required>
            <i class="fas fa-eye password-toggle input-icon" onclick="togglePassword()"></i>
          </div>
          <div class="error-message">Minimum 8 chars with at least 1 letter and 1 number</div>
        </div>

        <div class="form-group full-width">
          <label for="name">Full Name</label>
          <div class="input-wrapper">
            <input type="text" id="name" name="name" required>
            <i class="fas fa-user input-icon"></i>
          </div>
        </div>

        <div class="form-group">
          <label for="department">Department</label>
          <div class="input-wrapper">
            <select id="department" name="department" required>
              <option value="">Select Department</option>
              <option value="Computer Science">Computer Science</option>
              <option value="Electrical Engineering">Electrical Engineering</option>
              <option value="Mechanical Engineering">Mechanical Engineering</option>
              <option value="Business Administration">Business Administration</option>
              <option value="Medicine">Medicine</option>
              <option value="Law">Law</option>
            </select>
            <i class="fas fa-building input-icon"></i>
          </div>
        </div>

        <div class="form-group">
          <label for="semester">Semester</label>
          <div class="input-wrapper">
            <input type="number" id="semester" name="semester" min="1" max="12" required>
            <i class="fas fa-calendar-alt input-icon"></i>
          </div>
          <div class="error-message">Must be between 1 and 12</div>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <div class="input-wrapper">
            <input type="email" id="email" name="email" required>
            <i class="fas fa-envelope input-icon"></i>
          </div>
          <div class="error-message">Please enter a valid email address</div>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <div class="input-wrapper">
            <input type="tel" id="phone" name="phone" pattern="[0-9]{10,15}" required>
            <i class="fas fa-phone input-icon"></i>
          </div>
          <div class="error-message">10-15 digits required</div>
        </div>

        <div class="form-group full-width">
          <label for="address">Address (Optional)</label>
          <div class="input-wrapper">
            <input type="text" id="address" name="address">
            <i class="fas fa-map-marker-alt input-icon"></i>
          </div>
        </div>

        <div class="form-actions">
          <button type="reset" class="btn btn-outline">Clear Form</button>
          <button type="submit" class="btn btn-primary">Register Student</button>
        </div>
      </div>
    </form>

    <div class="form-footer">
      <a href="../dashboard/admin.php">Go to Admin Dashboard</a></p>
    </div>
  </div>

  <script>
    // Toggle password visibility
    function togglePassword() {
      const passwordField = document.getElementById('password');
      const toggleIcon = document.querySelector('.password-toggle');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    // Form validation
    document.getElementById('studentForm').addEventListener('submit', function(e) {
      // Additional validation can be added here
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirmPassword')?.value;
      
      if (confirmPassword && password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
      }
      
      return true;
    });

    // Real-time validation feedback
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
      input.addEventListener('input', () => {
        if (input.checkValidity()) {
          input.style.borderColor = '#28a745';
        } else {
          input.style.borderColor = '#dc3545';
        }
      });
    });
  </script>
</body>
</html>
