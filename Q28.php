<?php
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_image'])) {
    $file = $_FILES['profile_image'];
    $allowedTypes = ['image/png', 'image/jpeg'];
    $maxSize = 500 * 1024; // 500 KB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "Error uploading file.";
    } elseif (!in_array($file['type'], $allowedTypes)) {
        $message = "Only PNG and JPEG images are allowed.";
    } elseif ($file['size'] > $maxSize) {
        $message = "Image size must be less than 500 KB.";
    } elseif (!getimagesize($file['tmp_name'])) {
        $message = "Uploaded file is not a valid image.";
    } else {
        $uploadDir = "uploads/profile/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = uniqid('profile_', true) . '.' . $ext;
        $destination = $uploadDir . $newName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $message = "Profile image uploaded successfully!";
        } else {
            $message = "Failed to move uploaded file.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <h3>Upload Profile Image</h3>
    <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="file" name="profile_image" accept=".png,.jpg,.jpeg">
        <input type="submit" value="Upload">
    </form>
</body>
</html>