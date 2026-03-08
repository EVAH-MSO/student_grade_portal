<?php
session_start();
include "db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['name'] ?? "Student";

// -----------------------------
// Get selected academic year and semester (default to 2025/2026 SEM1)
// -----------------------------
$academic_year = $_GET['academic_year'] ?? '2025/2026';
$semester = $_GET['semester'] ?? 'SEM1';

// -----------------------------
// Fetch all courses (can filter by year later if needed)
// -----------------------------
$stmt = $conn->prepare("SELECT * FROM courses ORDER BY course_code ASC");
$stmt->execute();
$courses_result = $stmt->get_result();
$courses = $courses_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// -----------------------------
// Fetch already registered courses for this student/year/semester
// -----------------------------
$stmt2 = $conn->prepare("
    SELECT course_id FROM registrations
    WHERE student_id = ? AND academic_year = ? AND semester = ?
");
$stmt2->bind_param("iss", $student_id, $academic_year, $semester);
$stmt2->execute();
$registered_result = $stmt2->get_result();
$registered_courses = [];
while($row = $registered_result->fetch_assoc()){
    $registered_courses[] = $row['course_id'];
}
$stmt2->close();

// -----------------------------
// Handle course registration
// -----------------------------
if(isset($_POST['register'])){
    foreach($_POST['course'] as $course_id){
        if(!in_array($course_id, $registered_courses)){
            $stmt3 = $conn->prepare("
                INSERT INTO registrations (student_id, course_id, academic_year, semester)
                VALUES (?, ?, ?, ?)
            ");
            $stmt3->bind_param("iiss", $student_id, $course_id, $academic_year, $semester);
            $stmt3->execute();
            $stmt3->close();
        }
    }
    header("Location: course_registration.php?success=1&semester=$semester&academic_year=$academic_year");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Course Registration</title>
<link rel="stylesheet" href="css/style.css">
<style>
.container { max-width: 900px; margin: 30px auto; padding: 20px; background:#fff; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h2{color:#1e40af;text-align:center;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ddd;padding:12px;text-align:center;}
th{background:#1e40af;color:white;}
tr:nth-child(even){background:#f1f5f9;}
tr:hover{background:#e0f2fe;}
.btn{display:inline-block;padding:8px 16px;background:#3b82f6;color:white;border-radius:6px;text-decoration:none;margin-top:10px;}
.btn:hover{background:#2563eb;}
.selectors { text-align:center; margin-bottom:20px; }
.selectors label { margin: 0 8px; font-weight:bold; }
</style>
</head>
<body>

<div class="container">
<h2>Course Registration</h2>

<!-- ------------------- Academic Year & Semester Selector ------------------- -->
<form method="GET" class="selectors">
    <label for="academic_year">Academic Year:</label>
    <select name="academic_year" id="academic_year">
        <option value="2024/2025" <?php if($academic_year=='2024/2025') echo 'selected'; ?>>2024/2025</option>
        <option value="2025/2026" <?php if($academic_year=='2025/2026') echo 'selected'; ?>>2025/2026</option>
    </select>

    <label for="semester">Semester:</label>
    <select name="semester" id="semester">
        <option value="SEM1" <?php if($semester=='SEM1') echo 'selected'; ?>>SEM1</option>
        <option value="SEM2" <?php if($semester=='SEM2') echo 'selected'; ?>>SEM2</option>
    </select>

    <button type="submit" class="btn">Load Courses</button>
</form>

<?php if(isset($_GET['success'])): ?>
<p style="color:green;text-align:center;">Courses registered successfully!</p>
<?php endif; ?>

<!-- ------------------- Course Registration Table ------------------- -->
<form method="POST">
<table>
<tr>
<th>Select</th>
<th>Course Code</th>
<th>Course Name</th>
<th>Credit Hours</th>
</tr>
<?php foreach($courses as $course): ?>
<tr>
<td>
<?php if(in_array($course['id'], $registered_courses)): ?>
✔ Already Registered
<?php else: ?>
<input type="checkbox" name="course[]" value="<?php echo $course['id']; ?>">
<?php endif; ?>
</td>
<td><?php echo htmlspecialchars($course['course_code']); ?></td>
<td><?php echo htmlspecialchars($course['course_name']); ?></td>
<td><?php echo htmlspecialchars($course['credit_hours']); ?></td>
</tr>
<?php endforeach; ?>
</table>
<div style="text-align:center;">
<button type="submit" name="register" class="btn">Register Selected Courses</button>
</div>
</form>

<a href="dashboard.php" class="btn">← Back to Dashboard</a>
</div>

</body>
</html>