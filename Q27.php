<?php
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['cv'])) {
    $file = $_FILES['cv'];
    $allowedTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword'];
    $maxSize = 1 * 1024 * 1024; // 1 MB in bytes

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "Error uploading file.";
    } elseif (!in_array($file['type'], $allowedTypes)) {
        $message = "Only PDF and DOCX files are allowed.";
    } elseif ($file['size'] > $maxSize) {
        $message = "File size must be less than 1 MB.";
    } else {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $destination = $uploadDir . basename($file['name']);

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $message = "CV uploaded successfully!";
        } else {
            $message = "Failed to move uploaded file.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <h3>Upload CV</h3>
    <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="file" name="cv" accept=".pdf,.doc,.docx">
        <input type="submit" value="Upload">
    </form>
</body>
</html>