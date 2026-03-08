<?php
session_start();
include "db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['name'] ?? "Student";

// Fetch registrations
$stmt = $conn->prepare("
    SELECT c.course_code, c.course_name, c.credit_hours, r.semester, r.academic_year
    FROM registrations r
    JOIN courses c ON r.course_id = c.id
    WHERE r.student_id = ?
    ORDER BY r.academic_year, r.semester, c.course_code
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Registered Units</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f1f5f9;
    margin:0;
}

/* Navbar */
.navbar{
    background:#1e40af;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.navbar h2{
    margin:0;
}

.navbar a{
    color:white;
    text-decoration:none;
    background:#ef4444;
    padding:6px 12px;
    border-radius:6px;
}

/* Container */
.container{
    max-width:1000px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

th{
    background:#1e40af;
    color:white;
}

tr:nth-child(even){
    background:#f8fafc;
}

/* Buttons */

.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 18px;
    background:#3b82f6;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.btn:hover{
    background:#2563eb;
}

</style>
</head>

<body>

<div class="navbar">
    <h2>Kirinyaga University Portal</h2>
    <span>Hello, <?php echo htmlspecialchars($student_name); ?></span>
</div>

<div class="container">

<h2>My Registered Units</h2>

<table>
<tr>
<th>Course Code</th>
<th>Course Name</th>
<th>Credit Hours</th>
<th>Semester</th>
<th>Academic Year</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['course_code']) ?></td>
<td><?= htmlspecialchars($row['course_name']) ?></td>
<td><?= htmlspecialchars($row['credit_hours']) ?></td>
<td><?= htmlspecialchars($row['semester']) ?></td>
<td><?= htmlspecialchars($row['academic_year']) ?></td>
</tr>
<?php endwhile; ?>

</table>

<a href="dashboard.php" class="btn">← Back to Dashboard</a>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>