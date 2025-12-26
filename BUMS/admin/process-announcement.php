<?php
$conn = new mysqli("localhost", "root", "", "bums");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$title = $_POST['title'];
$message = $_POST['message'];
$target = $_POST['target'];

$stmt = $conn->prepare("INSERT INTO announcements (title, message, target) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $title, $message, $target);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Announcement posted successfully.";
} else {
    echo "Failed to post announcement.";
}

$stmt->close();
$conn->close();
?>
