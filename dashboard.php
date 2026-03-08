<?php
session_start(); // Start session to access student info

// -----------------------------
// Redirect if student not logged in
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

// -----------------------------
// Default profile image
// -----------------------------
$profile_image = "images/default_avatar.png";

// -----------------------------
// Fetch student's uploaded profile image
// -----------------------------
include "db.php";
$stmt = $conn->prepare("SELECT profile_image FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
if(!empty($row['profile_image'])){
    $profile_image = "images/profiles/" . $row['profile_image'];
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

    <!-- Link external CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- ----------------------------- -->
    <!-- Internal styles for dashboard -->
    <!-- ----------------------------- -->
    <style>
        /* ------------------- Navbar ------------------- */
        .navbar {
            background-color: #1e40af; /* Dark blue navbar */
            color: white;
            padding: 12px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between; /* Logo left, profile right */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* University Logo */
        .navbar .logo {
            font-size: 24px;
            font-weight: bold;
        }

        /* Profile section with image and logout */
        .navbar .profile-section {
            display: flex;
            align-items: center;
            gap: 12px; /* Space between image, name, logout */
        }

        .navbar .profile-section img {
            width: 45px;
            height: 45px;
            border-radius: 50%; /* Circle image */
            border: 2px solid #ffffffaa;
        }

        .navbar .profile-section span {
            font-weight: 500;
        }

        .navbar .profile-section a.logout {
            background-color: #ef4444;
            padding: 6px 14px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            transition: background 0.2s;
        }

        .navbar .profile-section a.logout:hover {
            background-color: #dc2626;
        }

        /* ------------------- Dashboard layout ------------------- */
        .dashboard-container {
            display: flex;
            max-width: 1200px;
            margin: 40px auto;
            gap: 30px; /* Sidebar and content spacing */
        }

        /* ------------------- Sidebar ------------------- */
        .sidebar {
            width: 230px;
            background-color: #1e40af;
            color: white;
            border-radius: 10px;
            padding: 20px;
            min-height: 550px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 18px;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 6px;
            transition: background 0.2s, transform 0.2s;
        }

        .sidebar ul li a:hover {
            background-color: #2563eb;
            transform: translateX(5px);
        }

        /* ------------------- Main Content ------------------- */
        .main-content {
            flex: 1; /* Take remaining space */
        }

        .main-content h2 {
            color: #1e40af;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .main-content p {
            font-size: 15px;
            color: #334155;
        }

        /* ------------------- Dashboard Cards ------------------- */
        .dashboard-cards {
            display: flex;
            gap: 25px;
            margin-top: 35px;
            flex-wrap: wrap; /* Responsive for smaller screens */
        }

        .card {
            background: white;
            flex: 1;
            min-width: 230px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .card h3 {
            color: #1e40af;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .card p {
            font-size: 14px;
            color: #475569;
        }

        .card .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .card .btn:hover {
            background-color: #2563eb;
        }

        /* ------------------- Responsive tweaks ------------------- */
        @media screen and (max-width: 900px){
            .dashboard-container {
                flex-direction: column;
                margin: 20px;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                margin-bottom: 20px;
            }

            .dashboard-cards {
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<!-- ------------------- Top Navbar ------------------- -->
<nav class="navbar">
    <div class="logo">Kirinyaga University Portal</div>
    <div class="profile-section">
        <!-- Profile image -->
        <img src="<?php echo $profile_image; ?>" alt="Profile">
        <!-- Student name -->
        <span>Hello, <?php echo htmlspecialchars($student_name); ?></span>
        <!-- Logout button -->
        <a href="logout.php" class="logout">Logout</a>
    </div>
</nav>

<!-- ------------------- Dashboard Layout ------------------- -->
<div class="dashboard-container">

    <!-- Sidebar navigation -->
    <aside class="sidebar">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="query_grades.php">Query Grades</a></li>
            <li><a href="course_registration.php">Course Registration</a></li>
            <li><a href="profile.php">Profile</a></li>
        </ul>
    </aside>

    <!-- Main content -->
    <main class="main-content">
        <h2>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h2>
        <p>Use the sidebar to navigate your student portal features.</p>

        <!-- Dashboard cards for quick actions -->
        <div class="dashboard-cards">
            <div class="card">
                <h3>Grades</h3>
                <p>Check your semester grades quickly and securely.</p>
                <a href="query_grades.php" class="btn">View Grades</a>
            </div>

            <div class="card">
                <h3>Profile</h3>
                <p>View and update your personal information, including your profile picture.</p>
                <a href="profile.php" class="btn">View Profile</a>
            </div>

            <div class="card">
                 <h3>Course Registration</h3>
                 <p>Register for your units for the upcoming semester.</p>
                 <a href="course_registration.php" class="btn">Register Units</a>
            </div>
            <div class="card">
                <h3>Registered Units</h3>
                <p>View all your currently registered courses for this and previous years.</p>
                <a href="my_registrations.php" class="btn">View Registrations</a>
            </div>
        </div>
    </main>
</div>

</body>
</html>