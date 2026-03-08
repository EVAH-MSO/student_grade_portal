<?php
session_start();

// -----------------------------
// Redirect if not logged in
// -----------------------------
if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

// -----------------------------
// Get student info from session
// -----------------------------
$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['name'] ?? "Student";

// Default profile image
$profile_image = "images/default_avatar.png";

// -----------------------------
// Include database connection
// -----------------------------
include "db.php";

// Fetch additional info from database
$stmt = $conn->prepare("SELECT reg_no, profile_image FROM students WHERE id=?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

$reg_no = $row['reg_no'] ?? "N/A";
if(!empty($row['profile_image'])){
    $profile_image = "images/profiles/" . $row['profile_image'];
}

// -----------------------------
// Handle profile image upload
// -----------------------------
if(isset($_POST['upload'])){
    $target_dir = "images/profiles/";
    $file = $_FILES['profile_image'];

    $file_name = basename($file['name']);
    $target_file = $target_dir . $student_id . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Allow only image files
    if(in_array($imageFileType, ['jpg','jpeg','png','gif'])){
        if(move_uploaded_file($file['tmp_name'], $target_file)){
            // Update database
            $new_image_name = $student_id . "_" . $file_name; // variable for bind_param
            $stmt = $conn->prepare("UPDATE students SET profile_image=? WHERE id=?");
            $stmt->bind_param("si", $new_image_name, $student_id);
            $stmt->execute();
            $stmt->close();

            // Reload page to reflect new image
            header("Location: profile.php");
            exit();
        } else {
            $upload_error = "Failed to upload image.";
        }
    } else {
        $upload_error = "Only JPG, PNG, GIF files allowed.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Top navbar -->
<nav class="navbar">
    <div class="navbar-container">
        <div class="logo">Kirinyaga University Portal</div>
        <div class="nav-links">
            <img src="<?php echo $profile_image; ?>" alt="Profile" style="width:35px; height:35px; border-radius:50%; vertical-align:middle; margin-right:8px;">
            <span>Hello, <?php echo htmlspecialchars($student_name); ?></span>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</nav>

<!-- Navigation buttons -->
<div class="container" style="text-align:center; margin-bottom:20px;">
    <a href="dashboard.php" class="btn">← Back to Dashboard</a>
</div>

<!-- Profile container -->
<div class="container">

    <h2>Student Profile</h2>

    <!-- Profile image -->
    <div style="text-align:center; margin-bottom:20px;">
        <img src="<?php echo $profile_image; ?>" alt="Profile" 
             style="width:120px; height:120px; border-radius:50%; border:3px solid #1e40af;">
    </div>

    <!-- Upload form -->
    <hr>
    <h3>Change Profile Picture</h3>
    <?php if(!empty($upload_error)) { echo "<p style='color:red;'>$upload_error</p>"; } ?>
    <form method="POST" enctype="multipart/form-data" style="text-align:center;">
        <input type="file" name="profile_image" accept="image/*" required>
        <br><br>
        <button type="submit" name="upload">Upload</button>
    </form>

    <!-- Student info table -->
    <table>
        <tr>
            <th>Field</th>
            <th>Information</th>
        </tr>
        <tr>
            <td>Full Name</td>
            <td><?php echo htmlspecialchars($student_name); ?></td>
        </tr>
        <tr>
            <td>Registration Number</td>
            <td><?php echo htmlspecialchars($reg_no); ?></td>
        </tr>
    </table>

</div>

</body>
</html>