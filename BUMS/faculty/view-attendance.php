<?php
$conn = new mysqli("localhost", "root", "", "bums");

$result = $conn->query("
  SELECT a.student_id, u.name, a.date, a.status
  FROM attendance a
  JOIN users u ON a.student_id = u.userid
  ORDER BY a.date DESC
");
?>

<h2>Attendance Records</h2>
<table border="1" cellpadding="8">
  <tr>
    <th>Date</th>
    <th>Student ID</th>
    <th>Name</th>
    <th>Status</th>
  </tr>

  <?php while ($row = $result->fetch_assoc()) : ?>
    <tr>
      <td><?= $row['date'] ?></td>
      <td><?= $row['student_id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['status'] ?></td>
    </tr>
  <?php endwhile; ?>
</table>
