<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Settings</title>

<link rel="stylesheet"
      href="style.css">

</head>

<body>

<div class="layout">

<?php include "sidebar.php"; ?>

<main class="main">

<header class="topbar">

<div class="school-name">
🎓 FLORENTINO GALANG SR. NATIONAL HIGH SCHOOL
</div>

<div class="admin-profile">
👤 ADMIN
</div>

</header>


<section class="content">

<div class="page-title">

<h1>Settings</h1>

<p>
Manage system settings and account preferences.
</p>

</div>


<div class="settings-grid">

<div class="panel">

<h3>System Information</h3>

<p>
<strong>School:</strong><br>
Florentino Galang Sr. National High School
</p>

<hr>

<p>
<strong>System:</strong><br>
Online Enrollment System
</p>

<p>
<strong>Database:</strong><br>
fgnhs_db
</p>

</div>


<div class="panel">

<h3>Account Settings</h3>

<div class="profile-large">
👤
</div>

<h4>ADMIN</h4>

<p>Administrator</p>

<button class="btn primary">
Change Password
</button>

</div>


<div class="panel">

<h3>Notifications</h3>

<label class="toggle-row">
Email Notifications
<input type="checkbox" checked>
</label>

<label class="toggle-row">
System Alerts
<input type="checkbox" checked>
</label>

<label class="toggle-row">
Enrollment Updates
<input type="checkbox" checked>
</label>

</div>

</div>

</section>

</main>

</div>

</body>

</html>