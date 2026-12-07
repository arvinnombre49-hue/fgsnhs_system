<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config.php";

$grade = $_GET["grade"] ?? "All";
$search = $_GET["search"] ?? "";

$sql = "SELECT * FROM students WHERE 1=1";

if ($grade != "All") {
    $sql .= " AND grade_level = '" .
            $conn->real_escape_string($grade) . "'";
}

if (!empty($search)) {

    $safeSearch = $conn->real_escape_string($search);

    $sql .= " AND (
        full_name LIKE '%$safeSearch%'
        OR email LIKE '%$safeSearch%'
    )";
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Students</title>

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

<div>
<h1>Manage Students</h1>
<p>View and manage enrolled students.</p>
</div>

</div>


<div class="panel">

<form class="filters" method="GET">

<select name="grade">

<option value="All">All Grades</option>

<?php

for ($i = 7; $i <= 12; $i++) {

    $selected =
        $grade == "Grade ".$i
        ? "selected"
        : "";

    echo "<option $selected>
            Grade $i
          </option>";
}

?>

</select>


<input
    type="text"
    name="search"
    placeholder="Search student..."
    value="<?= htmlspecialchars($search) ?>"
>


<button class="btn primary">
Search
</button>

</form>


<div class="table-container">

<table>

<thead>

<tr>

<th>Full Name</th>
<th>Grade Level</th>
<th>Gender</th>
<th>Email</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php while ($student = $result->fetch_assoc()): ?>

<tr>

<td>
<?= htmlspecialchars($student["full_name"]) ?>
</td>

<td>
<?= htmlspecialchars($student["grade_level"]) ?>
</td>

<td>
<?= htmlspecialchars($student["gender"]) ?>
</td>

<td>
<?= htmlspecialchars($student["email"]) ?>
</td>

<td>

<span class="status
<?= strtolower($student["status"]) ?>">

<?= $student["status"] ?>

</span>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</section>

</main>

</div>

</body>

</html>