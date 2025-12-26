<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bums");

// Check if faculty is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'faculty') {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $recorded_by = $_SESSION['userid']; // From session
    $class_id = $_POST['class_id']; // Added class selection
    $students = $_POST['attendance'];

    foreach ($students as $student_id => $status) {
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status, recorded_by, class_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $student_id, $date, $status, $recorded_by, $class_id);
        $stmt->execute();
    }

    $success = "Attendance recorded successfully for " . count($students) . " students.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mark Attendance | Faculty Portal</title>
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
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }

    .attendance-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 15px;
      border-bottom: 1px solid #eee;
    }

    .attendance-header h1 {
      color: var(--secondary-color);
      font-size: 1.8rem;
    }

    .form-container {
      background: white;
      border-radius: var(--card-radius);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      padding: 30px;
      margin-bottom: 30px;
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

    .attendance-table {
      width: 100%;
      border-collapse: collapse;
      margin: 25px 0;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      border-radius: var(--card-radius);
      overflow: hidden;
    }

    .attendance-table thead tr {
      background-color: var(--secondary-color);
      color: white;
      text-align: left;
    }

    .attendance-table th,
    .attendance-table td {
      padding: 15px;
    }

    .attendance-table tbody tr {
      border-bottom: 1px solid #eee;
      transition: var(--transition);
    }

    .attendance-table tbody tr:nth-of-type(even) {
      background-color: #f9f9f9;
    }

    .attendance-table tbody tr:last-of-type {
      border-bottom: 2px solid var(--secondary-color);
    }

    .attendance-table tbody tr:hover {
      background-color: #f1f1f1;
    }

    .status-select {
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #ddd;
      font-size: 0.9rem;
      cursor: pointer;
      transition: var(--transition);
    }

    .status-select:focus {
      outline: none;
      border-color: var(--primary-color);
    }

    .status-present {
      background-color: rgba(46, 204, 113, 0.1);
      color: var(--success-color);
    }

    .status-absent {
      background-color: rgba(231, 76, 60, 0.1);
      color: var(--danger-color);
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

    .badge {
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .badge-primary {
      background: rgba(52, 152, 219, 0.1);
      color: var(--primary-color);
    }

    .badge-success {
      background: rgba(46, 204, 113, 0.1);
      color: var(--success-color);
    }

    .badge-warning {
      background: rgba(243, 156, 18, 0.1);
      color: var(--warning-color);
    }

    .summary-card {
      background: white;
      border-radius: var(--card-radius);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      padding: 20px;
      margin-bottom: 30px;
    }

    .summary-card h3 {
      color: var(--secondary-color);
      margin-bottom: 15px;
    }

    .summary-stats {
      display: flex;
      gap: 20px;
    }

    .stat-item {
      flex: 1;
      text-align: center;
      padding: 15px;
      border-radius: 6px;
      background: #f8f9fa;
    }

    .stat-value {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 5px;
    }

    .stat-label {
      font-size: 0.9rem;
      color: #6c757d;
    }

    @media (max-width: 768px) {
      .form-container {
        padding: 20px;
      }
      
      .attendance-table {
        display: block;
        overflow-x: auto;
      }
      
      .summary-stats {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="attendance-header">
      <h1><i class="fas fa-calendar-check"></i> Mark Attendance</h1>
      <div class="badge badge-primary">
        Faculty: <?php echo htmlspecialchars($_SESSION['name'] ?? 'Faculty'); ?>
      </div>
    </div>

    <?php if (isset($success)): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?php echo $success; ?></span>
      </div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="faculty_id" value="<?php echo htmlspecialchars($_SESSION['userid'] ?? ''); ?>">

      <div class="form-container">
        <div class="form-group">
          <label for="class_id">Select Class</label>
          <select id="class_id" name="class_id" class="form-control select-control" required>
            <option value="">-- Select Class --</option>
            <?php
            $classes = $conn->query("SELECT * FROM classes WHERE faculty_id = '{$_SESSION['userid']}'");
            while ($class = $classes->fetch_assoc()) {
              echo "<option value='{$class['id']}'>{$class['course_code']} - {$class['class_name']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label for="date">Date</label>
          <input type="date" id="date" name="date" class="form-control" required 
                 value="<?php echo date('Y-m-d'); ?>">
        </div>
      </div>

      <div class="summary-card">
        <h3>Attendance Summary</h3>
        <div class="summary-stats">
          <div class="stat-item">
            <div class="stat-value" id="totalStudents">0</div>
            <div class="stat-label">Total Students</div>
          </div>
          <div class="stat-item">
            <div class="stat-value" id="presentCount">0</div>
            <div class="stat-label">Present</div>
          </div>
          <div class="stat-item">
            <div class="stat-value" id="absentCount">0</div>
            <div class="stat-label">Absent</div>
          </div>
        </div>
      </div>

      <div class="form-container">
        <table class="attendance-table">
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT userid, name FROM users WHERE role='student' ORDER BY name");
            while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>{$row['userid']}</td>";
              echo "<td>{$row['name']}</td>";
              echo "<td>
                      <select name='attendance[{$row['userid']}]' class='status-select' onchange='updateSummary()'>
                        <option value='Present' selected class='status-present'>Present</option>
                        <option value='Absent' class='status-absent'>Absent</option>
                      </select>
                    </td>";
              echo "</tr>";
            }
            ?>
          </tbody>
        </table>

        <button type="submit" class="btn btn-primary btn-block">
          <i class="fas fa-save"></i> Submit Attendance
        </button>
      </div>
    </form>
  </div>

  <script>
    // Update summary statistics
    function updateSummary() {
      const selects = document.querySelectorAll('.status-select');
      let present = 0, absent = 0;
      
      selects.forEach(select => {
        if (select.value === 'Present') present++;
        else absent++;
      });
      
      document.getElementById('totalStudents').textContent = selects.length;
      document.getElementById('presentCount').textContent = present;
      document.getElementById('absentCount').textContent = absent;
    }

    // Initialize summary on page load
    document.addEventListener('DOMContentLoaded', updateSummary);

    // Change select box appearance based on selection
    document.querySelectorAll('.status-select').forEach(select => {
      select.addEventListener('change', function() {
        this.className = 'status-select ' + 
          (this.value === 'Present' ? 'status-present' : 'status-absent');
      });
      
      // Trigger change event to set initial class
      select.dispatchEvent(new Event('change'));
    });

    // Class selection change handler
    document.getElementById('class_id').addEventListener('change', function() {
      // In a real application, this would fetch students for the selected class
      console.log('Would fetch students for class:', this.value);
    });
  </script>
</body>
</html>