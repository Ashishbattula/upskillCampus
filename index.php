<?php
include "db_connect.php";

$totalFiles = 0;
$totalSize = 0;

$countResult = $conn->query("SELECT COUNT(*) AS total FROM files");
if ($countResult) {
    $totalFiles = $countResult->fetch_assoc()["total"];
}

$sizeResult = $conn->query("SELECT SUM(file_size) AS total_size FROM files");
if ($sizeResult) {
    $row = $sizeResult->fetch_assoc();
    $totalSize = $row["total_size"] ?? 0;
}

function formatSize($bytes) {
    if ($bytes >= 1073741824) {
        return round($bytes / 1073741824, 2) . " GB";
    } elseif ($bytes >= 1048576) {
        return round($bytes / 1048576, 2) . " MB";
    } elseif ($bytes >= 1024) {
        return round($bytes / 1024, 2) . " KB";
    }
    return $bytes . " Bytes";
}

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$category = isset($_GET["category"]) ? trim($_GET["category"]) : "";

$query = "SELECT * FROM files WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND (student_name LIKE ? OR file_title LIKE ? OR original_file_name LIKE ?)";
    $searchValue = "%" . $search . "%";
    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
    $types .= "sss";
}

if (!empty($category)) {
    $query .= " AND file_category = ?";
    $params[] = $category;
    $types .= "s";
}

$query .= " ORDER BY uploaded_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$filesResult = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cloud-Based Student File Storage System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="hero">
    <nav class="navbar">
        <div class="logo">Cloud<span>Store</span></div>
        <a href="#upload-section" class="nav-btn">Upload File</a>
    </nav>

    <div class="hero-content">
        <h1>Cloud-Based Student File Storage System</h1>
        <p>Upload, store, access, and manage student files from one secure platform.</p>
    </div>
</header>

<section class="stats">
    <div class="stat-card">
        <h2><?php echo $totalFiles; ?></h2>
        <p>Total Files</p>
    </div>

    <div class="stat-card">
        <h2><?php echo formatSize($totalSize); ?></h2>
        <p>Total Storage Used</p>
    </div>

    <div class="stat-card">
        <h2>Cloud Ready</h2>
        <p>Deployable on AWS EC2</p>
    </div>
</section>

<main class="container">

    <?php if (isset($_GET["status"])) { ?>
        <div class="message <?php echo $_GET["status"] === "success" ? "success" : "error"; ?>">
            <?php
                if ($_GET["status"] === "success") {
                    echo "File uploaded successfully.";
                } elseif ($_GET["status"] === "deleted") {
                    echo "File deleted successfully.";
                } else {
                    echo isset($_GET["msg"]) ? htmlspecialchars($_GET["msg"]) : "Something went wrong.";
                }
            ?>
        </div>
    <?php } ?>

    <section class="upload-section" id="upload-section">
        <h2>Upload New File</h2>

        <form action="upload.php" method="POST" enctype="multipart/form-data" onsubmit="return validateUploadForm()">
            <div class="form-grid">
                <div class="input-group">
                    <label>Student Name</label>
                    <input type="text" name="student_name" id="student_name" placeholder="Enter student name" required>
                </div>

                <div class="input-group">
                    <label>File Title</label>
                    <input type="text" name="file_title" id="file_title" placeholder="Example: DBMS Notes" required>
                </div>

                <div class="input-group">
                    <label>Category</label>
                    <select name="file_category" id="file_category" required>
                        <option value="">Select Category</option>
                        <option value="Assignment">Assignment</option>
                        <option value="Notes">Notes</option>
                        <option value="Report">Report</option>
                        <option value="Certificate">Certificate</option>
                        <option value="Project File">Project File</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="input-group">
                <label>Select File</label>
                <input type="file" name="uploaded_file" id="uploaded_file" required>
                <small>Allowed files: PDF, DOC, DOCX, PPT, PPTX, TXT, JPG, PNG, ZIP. Max size: 10 MB.</small>
            </div>

            <button type="submit" class="submit-btn">Upload to Cloud Storage</button>
        </form>
    </section>

    <section class="search-section">
        <h2>Search Stored Files</h2>

        <form method="GET" class="search-grid">
            <input type="text" name="search" placeholder="Search by student, title, or file name" value="<?php echo htmlspecialchars($search); ?>">

            <select name="category">
                <option value="">All Categories</option>
                <option value="Assignment" <?php if ($category == "Assignment") echo "selected"; ?>>Assignment</option>
                <option value="Notes" <?php if ($category == "Notes") echo "selected"; ?>>Notes</option>
                <option value="Report" <?php if ($category == "Report") echo "selected"; ?>>Report</option>
                <option value="Certificate" <?php if ($category == "Certificate") echo "selected"; ?>>Certificate</option>
                <option value="Project File" <?php if ($category == "Project File") echo "selected"; ?>>Project File</option>
                <option value="Other" <?php if ($category == "Other") echo "selected"; ?>>Other</option>
            </select>

            <button type="submit" class="search-btn">Search</button>
        </form>
    </section>

    <section class="files-section">
        <h2>Uploaded Files</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Student</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>File Name</th>
                        <th>Size</th>
                        <th>Uploaded At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if ($filesResult->num_rows > 0) {
                        $sno = 1;
                        while ($file = $filesResult->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?php echo $sno++; ?></td>
                            <td><?php echo htmlspecialchars($file["student_name"]); ?></td>
                            <td><?php echo htmlspecialchars($file["file_title"]); ?></td>
                            <td><span class="category-badge"><?php echo htmlspecialchars($file["file_category"]); ?></span></td>
                            <td><?php echo htmlspecialchars($file["original_file_name"]); ?></td>
                            <td><?php echo formatSize($file["file_size"]); ?></td>
                            <td><?php echo date("d M Y, h:i A", strtotime($file["uploaded_at"])); ?></td>
                            <td class="actions">
                                <a href="download.php?id=<?php echo $file["id"]; ?>" class="download-btn">Download</a>
                                <a href="delete.php?id=<?php echo $file["id"]; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this file?')">Delete</a>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="8" class="no-data">No files found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer>
    <p>© 2026 Cloud-Based Student File Storage System | Cloud Computing Mini Project</p>
</footer>

<script src="script.js"></script>
</body>
</html>
