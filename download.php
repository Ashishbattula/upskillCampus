<?php
include "db_connect.php";

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: index.php?status=error&msg=Invalid file request");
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

if (!file_exists($filePath)) {
    header("Location: index.php?status=error&msg=Stored file missing");
    exit;
}

header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($file["original_file_name"]) . "\"");
header("Content-Length: " . filesize($filePath));
header("Cache-Control: must-revalidate");
header("Pragma: public");

readfile($filePath);
exit;
?>
