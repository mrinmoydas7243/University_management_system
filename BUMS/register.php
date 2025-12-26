<?php
$host = 'localhost';
$db = 'bums';
$user = 'root';
$pass = ''; // default XAMPP password

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userid = trim($_POST['userid']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($userid) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } else {
        // Check if userid already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE userid = ?");
        $stmt->bind_param("s", $userid);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "User ID already exists.";
        } else {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert into database
            $stmt = $conn->prepare("INSERT INTO users (userid, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $userid, $hashedPassword, $role);

            if ($stmt->execute()) {
                $success = "User registered successfully!";
            } else {
                $error = "Error: " . $stmt->error;
            }
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - BUMS</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 50px; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; }
        .btn { width: 100%; padding: 12px; background: #3498db; color: #fff; border: none; cursor: pointer; }
        .btn:hover { background: #2980b9; }
        .message { text-align: center; margin-top: 15px; }
        .error { color: red; }
        .success { color: green; }
        .button-container {
    margin: 20px 0;
    text-align: center; /* Center the button */
}

.styled-button {
    display: inline-block;
    padding: 12px 24px;
    background-color: #3498db; /* Primary blue color */
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    font-size: 16px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    text-align: center;
}

.styled-button:hover {
    background-color: #2980b9; /* Darker blue on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.styled-button:active {
    transform: translateY(0);
    box-shadow: 0 2px 3px rgba(0,0,0,0.1);
}

/* Optional: Add an icon */
.styled-button::before {
    content: "→";
    margin-right: 8px;
    transition: transform 0.3s;
}

.styled-button:hover::before {
    transform: translateX(3px);
}
    </style>
</head>
<body>
    <div class="container">
        <h2>Register User</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="userid">User ID:</label>
                <input type="text" name="userid" id="userid" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select name="role" id="role" required>
                    <option value="">Select role</option>
                    <option value="admin">Admin</option>
                    <option value="faculty">Faculty</option>
                    <option value="student">Student</option>
                </select>
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
        <div class="message">
            <?php if ($success) echo "<p class='success'>$success</p>"; ?>
            <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        </div>
        <div class="button-container">
            <a href="login.php" class="styled-button">Go to Login Page</a>
        </div>
    </div>
</body>
</html>
