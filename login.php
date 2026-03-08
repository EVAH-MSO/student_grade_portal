<!DOCTYPE html>
<html>

<head>

<title>KYU Grade Portal</title>

<!-- link to CSS -->
<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h2>Student Login</h2>

<!-- Login form -->
<form method="POST" action="authenticate.php">

<!-- registration number input -->
<input type="text" name="reg_no" placeholder="Registration Number" required>

<!-- password input -->
<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>