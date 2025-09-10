<?php
require 'db.php';

// Fetch uploaded files
$result = $conn->query("SELECT * FROM uploads ORDER BY uploaded_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Uploaded Files</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        a { text-decoration: none; color: blue; }
    </style>
</head>
<body>
    <h2>📂 Uploaded Files</h2>
    <a href="index.php">⬅️ Upload New File</a>
    <br><br>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>File</th>
                <th>Uploaded At</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                    <td>
                        <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank">📥 Download</a>
                    </td>
                    <td><?= htmlspecialchars($row['uploaded_at']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>❌ No files uploaded yet.</p>
    <?php endif; ?>
</body>
</html>
