<?php
session_start();

/* -----------------------------
CHECK LOGIN
----------------------------- */
if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

/* -----------------------------
INCLUDES
----------------------------- */
include "db.php";
require('fpdf/fpdf.php');

/* -----------------------------
STUDENT INFO
----------------------------- */
$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['name'] ?? "Student";

/* -----------------------------
GET FILTERS
----------------------------- */
$semester = $_GET['semester'] ?? "SEM1";
$academic_year = $_GET['academic_year'] ?? "";

/* -----------------------------
GRADE POINTS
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

if($semester == "ALL"){

    $stmt = $conn->prepare("
        SELECT c.course_code, c.course_name, g.grade, g.semester
        FROM grades g
        JOIN courses c ON g.course_id = c.id
        WHERE g.student_id=? AND g.academic_year=?
        ORDER BY g.semester
    ");

    $stmt->bind_param("is",$student_id,$academic_year);

}else{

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

/* -----------------------------
STORE RESULTS
----------------------------- */

$grades = [];
$total_points = 0;
$count = 0;

while($row = $result->fetch_assoc()){

    $grades[] = $row;

    $grade = strtoupper($row['grade']);

    $points = $grade_points[$grade] ?? 0;

    $total_points += $points;

    $count++;
}

$gpa = $count ? round($total_points/$count,2) : 0;

$stmt->close();
$conn->close();

/* -----------------------------
CREATE PDF
----------------------------- */

$pdf = new FPDF();
$pdf->AddPage();

/* -----------------------------
HEADER
----------------------------- */

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Kirinyaga University',0,1,'C');

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Student Academic Results',0,1,'C');

$pdf->Ln(5);

/* -----------------------------
STUDENT DETAILS
----------------------------- */

$pdf->SetFont('Arial','',12);

$pdf->Cell(0,8,"Student Name: $student_name",0,1);

$pdf->Cell(0,8,"Academic Year: $academic_year",0,1);

$pdf->Cell(0,8,"Semester: $semester",0,1);

$pdf->Ln(5);

/* -----------------------------
TABLE HEADER
----------------------------- */

$pdf->SetFont('Arial','B',12);

$pdf->SetFillColor(30,64,175);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(35,10,'Course Code',1,0,'C',true);

$pdf->Cell(95,10,'Course Name',1,0,'C',true);

$pdf->Cell(30,10,'Semester',1,0,'C',true);

$pdf->Cell(30,10,'Grade',1,1,'C',true);

/* -----------------------------
TABLE CONTENT
----------------------------- */

$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);

foreach($grades as $g){

$pdf->Cell(35,10,$g['course_code'],1,0,'C');

$pdf->Cell(95,10,$g['course_name'],1,0,'L');

$pdf->Cell(30,10,$g['semester'],1,0,'C');

$pdf->Cell(30,10,$g['grade'],1,1,'C');

}

/* -----------------------------
GPA
----------------------------- */

$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(0,10,"GPA: $gpa",0,1,'R');

/* -----------------------------
DOWNLOAD FILE
----------------------------- */

$filename = $student_name."_".$academic_year."_".$semester."_grades.pdf";

$pdf->Output('D',$filename);

exit();
?>