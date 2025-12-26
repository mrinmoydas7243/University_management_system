<form action="process-announcement.php" method="post">
    <label>Title:</label>
    <input type="text" name="title" required><br>

    <label>Message:</label>
    <textarea name="message" required></textarea><br>

    <label>Target Audience:</label>
    <select name="target" required>
        <option value="faculty">Faculty</option>
        <option value="student">Student</option>
        <option value="both">Both</option>
    </select><br>

    <button type="submit">Post Announcement</button>
</form>
