<?php
include "db_connect.php";

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: index.php?status=error&msg=Invalid delete request");
    exit;
}

$id = intval($_GET["id"]);

$stmt = $conn->prepare("SELECT * FROM files WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php?status=error&msg=File not found");
    exit;
}

$file = $result->fetch_assoc();
$filePath = "uploads/" . $file["stored_file_name"];

$deleteStmt = $conn->prepare("DELETE FROM files WHERE id = ?");
$deleteStmt->bind_param("i", $id);

if ($deleteStmt->execute()) {
    if (file_exists($filePath)) {
        unlink($filePath);
    }
    header("Location: index.php?status=deleted");
    exit;
} else {
    header("Location: index.php?status=error&msg=Unable to delete file");
    exit;
}
?>
