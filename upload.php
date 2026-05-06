<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_name = trim($_POST["student_name"]);
    $file_title = trim($_POST["file_title"]);
    $file_category = trim($_POST["file_category"]);

    if (empty($student_name) || empty($file_title) || empty($file_category)) {
        header("Location: index.php?status=error&msg=Please fill all details");
        exit;
    }

    if (!isset($_FILES["uploaded_file"]) || $_FILES["uploaded_file"]["error"] !== UPLOAD_ERR_OK) {
        header("Location: index.php?status=error&msg=Please select a valid file");
        exit;
    }

    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $originalFileName = basename($_FILES["uploaded_file"]["name"]);
    $fileTmpPath = $_FILES["uploaded_file"]["tmp_name"];
    $fileSize = $_FILES["uploaded_file"]["size"];
    $fileType = $_FILES["uploaded_file"]["type"];
    $fileExtension = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));

    $allowedExtensions = ["pdf", "doc", "docx", "ppt", "pptx", "txt", "jpg", "jpeg", "png", "zip"];
    $maxFileSize = 10 * 1024 * 1024;

    if (!in_array($fileExtension, $allowedExtensions)) {
        header("Location: index.php?status=error&msg=File type not allowed");
        exit;
    }

    if ($fileSize > $maxFileSize) {
        header("Location: index.php?status=error&msg=File size should be below 10 MB");
        exit;
    }

    $storedFileName = time() . "_" . uniqid() . "." . $fileExtension;
    $destination = $uploadDir . $storedFileName;

    if (move_uploaded_file($fileTmpPath, $destination)) {
        $stmt = $conn->prepare(
            "INSERT INTO files (student_name, file_title, file_category, original_file_name, stored_file_name, file_type, file_size)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssssi",
            $student_name,
            $file_title,
            $file_category,
            $originalFileName,
            $storedFileName,
            $fileType,
            $fileSize
        );

        if ($stmt->execute()) {
            header("Location: index.php?status=success");
            exit;
        } else {
            unlink($destination);
            header("Location: index.php?status=error&msg=Database error");
            exit;
        }
    } else {
        header("Location: index.php?status=error&msg=File upload failed");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
