<?php
session_start();
include "db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['name'] ?? "Student";

$grades = [];
$gpa = null;

$semester = $_GET['semester'] ?? "";
$academic_year = $_GET['academic_year'] ?? "";

/* -----------------------------
GRADE POINT MAP
----------------------------- */
$grade_points = [
"A"=>4,
"B"=>3,
"C"=>2,
"D"=>1,
"E"=>0,
"F"=>0
];

/* -----------------------------
FETCH GRADES
----------------------------- */

if($semester && $academic_year){

    if($semester == "ALL"){

        $stmt = $conn->prepare("
        SELECT c.course_code, c.course_name, g.grade, g.semester
        FROM grades g
        JOIN courses c ON g.course_id = c.id
        WHERE g.student_id=? AND g.academic_year=?
        ORDER BY g.semester
        ");

        $stmt->bind_param("is",$student_id,$academic_year);

    } else {

        $stmt = $conn->prepare("
        SELECT c.course_code, c.course_name, g.grade, g.semester
        FROM grades g
        JOIN courses c ON g.course_id = c.id
        WHERE g.student_id=? AND g.semester=? AND g.academic_year=?
        ");

        $stmt->bind_param("iss",$student_id,$semester,$academic_year);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        $grades[] = $row;
    }

    $stmt->close();

    /* -----------------------------
    GPA CALCULATION
    ----------------------------- */

    $total = 0;
    $count = count($grades);

    foreach($grades as $g){

        $grade = strtoupper($g['grade']);

        $points = $grade_points[$grade] ?? 0;

        $total += $points;
    }

    $gpa = $count ? round($total/$count,2) : null;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Grades</title>

<link rel="stylesheet" href="css/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
font-family: Arial;
background:#f4f7fb;
margin:0;
}

.container{
width:900px;
margin:30px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

h2,h3{
text-align:center;
color:#1e3a8a;
}

select,button{
padding:10px;
border-radius:6px;
border:1px solid #ccc;
}

button{
background:#2563eb;
color:white;
border:none;
cursor:pointer;
}

button:hover{
background:#1d4ed8;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#1e3a8a;
color:white;
}

tr:nth-child(even){
background:#f1f5f9;
}

.btn{
display:inline-block;
padding:10px 18px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:6px;
margin:5px;
}

.btn:hover{
background:#1d4ed8;
}

.logout{
background:#ef4444;
}

.logout:hover{
background:#dc2626;
}

.gpa{
text-align:center;
font-size:20px;
margin-top:15px;
font-weight:bold;
color:#1e3a8a;
}

.chart-container{
max-width:700px;
margin:30px auto;
}

</style>

</head>

<body>

<div class="container" style="text-align:center;">

<a href="dashboard.php" class="btn">← Dashboard</a>
<a href="logout.php" class="btn logout">Logout</a>

</div>


<div class="container">

<h2>Check Your Grades</h2>

<form method="GET" style="text-align:center">

<select name="academic_year" required>

<option value="">Academic Year</option>

<option value="2024/2025" <?php if($academic_year=="2024/2025") echo "selected"; ?>>2024/2025</option>

<option value="2025/2026" <?php if($academic_year=="2025/2026") echo "selected"; ?>>2025/2026</option>

</select>


<select name="semester" required>

<option value="">Semester</option>

<option value="SEM1" <?php if($semester=="SEM1") echo "selected"; ?>>Semester 1</option>

<option value="SEM2" <?php if($semester=="SEM2") echo "selected"; ?>>Semester 2</option>

<option value="ALL" <?php if($semester=="ALL") echo "selected"; ?>>Full Academic Year</option>

</select>

<button type="submit">Search</button>

</form>

</div>


<?php if(!empty($grades)): ?>

<div class="container">

<h3>Grades for <?php echo htmlspecialchars($academic_year); ?> (<?php echo htmlspecialchars($semester); ?>)</h3>

<table>

<tr>
<th>Course Code</th>
<th>Course Name</th>
<th>Semester</th>
<th>Grade</th>
</tr>

<?php foreach($grades as $g): ?>

<tr>

<td><?php echo htmlspecialchars($g['course_code']); ?></td>

<td><?php echo htmlspecialchars($g['course_name']); ?></td>

<td><?php echo htmlspecialchars($g['semester']); ?></td>

<td><?php echo htmlspecialchars($g['grade']); ?></td>

</tr>

<?php endforeach; ?>

</table>


<?php if($gpa!==null): ?>

<div class="gpa">

GPA: <?php echo $gpa; ?>

</div>

<?php endif; ?>


<div style="text-align:center;margin-top:15px">

<a class="btn" href="download_grades.php?semester=<?php echo urlencode($semester); ?>&academic_year=<?php echo urlencode($academic_year); ?>">

Download PDF

</a>

</div>


<div class="chart-container">

<canvas id="gradesChart"></canvas>

</div>

</div>


<script>

const labels = <?php echo json_encode(array_column($grades,'course_code')); ?>;

const dataPoints = <?php

$points = [];

foreach($grades as $g){

switch(strtoupper($g['grade'])){

case 'A': $points[]=4; break;

case 'B': $points[]=3; break;

case 'C': $points[]=2; break;

case 'D': $points[]=1; break;

default: $points[]=0; break;

}

}

echo json_encode($points);

?>;

new Chart(document.getElementById('gradesChart'),{

type:'bar',

data:{

labels:labels,

datasets:[{

label:'Grade Points',

data:dataPoints,

backgroundColor:'#2563eb'

}]

},

options:{

scales:{

y:{

beginAtZero:true,

max:4

}

}

}

});

</script>

<?php endif; ?>

</body>
</html>