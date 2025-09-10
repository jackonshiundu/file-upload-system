<?php
require 'db.php';


// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $file_path   = '';

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = [
            'image/jpeg', 'image/png', 'image/gif', 'image/webp'        ];
        $maxFileSize  = 5 * 1024 * 1024; // 5 MB

        $fileTmpPath  = $_FILES['file']['tmp_name'];
        $fileName     = basename($_FILES['file']['name']);
        $fileSize     = $_FILES['file']['size'];
        $fileType     = mime_content_type($fileTmpPath);

        // Validate type
        if (!in_array($fileType, $allowedTypes)) {
            echo "❌ Invalid file type. Only images (JPG, PNG, GIF, WEBP) <br>";
        }
        // Validate size
        elseif ($fileSize > $maxFileSize) {
            echo "❌ File too large. Max size is 5 MB.<br>";
        } else {
            // Sanitize and create unique filename
            $uploadDir   = 'uploads/';
            $extension   = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = uniqid('file_', true) . '.' . $extension;
            $targetFile  = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $targetFile)) {
                $file_path = $targetFile;

                // Save file info in DB
                $stmt = $conn->prepare("INSERT INTO uploads (title, description, file_path) VALUES (?, ?, ?)");
                if (!$stmt) {
                    die("SQL Error: " . $conn->error);
                }

                $stmt->bind_param("sss", $title, $description, $file_path);

                if ($stmt->execute()) {
                    echo "<script>alert('✅ File uploaded successfully!'); window.location.href='uploads_list.php';</script>";
                    exit;
                } else {
                    echo "❌ Database insert failed: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "❌ Failed to move uploaded file.<br>";
            }
        }
    } else {
        echo "❌ Please select a file.<br>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure File Upload</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        input, textarea { margin-bottom: 10px; width: 300px; padding: 5px; }
        button { padding: 8px 15px; }
    </style>
</head>
<body>
    <h2>Upload File (Secure)</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="File Title" required><br>
        <textarea name="description" rows="4" placeholder="Description"></textarea><br>
        <input type="file" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.txt" required><br>
        <button type="submit">Upload</button>
    </form>
    <br>
    <a href="uploads_list.php">📂 View Uploaded Files</a>
</body>
</html>
