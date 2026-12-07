<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config.php";


if (isset($_GET["approve"])) {

    $id = intval($_GET["approve"]);

    $conn->query(
        "UPDATE students
         SET status='Approved'
         WHERE id=$id"
    );

    $conn->query(
        "UPDATE enrollment_requests
         SET status='Approved'
         WHERE student_id=$id"
    );

    header("Location: enrollment_requests.php");
    exit;
}


if (isset($_GET["reject"])) {

    $id = intval($_GET["reject"]);

    $conn->query(
        "UPDATE students
         SET status='Rejected'
         WHERE id=$id"
    );

    $conn->query(
        "UPDATE enrollment_requests
         SET status='Rejected'
         WHERE student_id=$id"
    );

    header("Location: enrollment_requests.php");
    exit;
}


$result = $conn->query("
    SELECT
        e.id AS enrollment_id,
        s.id AS student_id,
        s.full_name,
        e.grade_level,
        u.email,
        e.status
    FROM enrollments e

    INNER JOIN users u
        ON e.user_id = u.id

    LEFT JOIN students s
        ON s.email = u.email

    ORDER BY e.id DESC
");

?>

<!DOCTYPE html>

<html>

<head>

<title>Enrollment Requests</title>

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

<h1>Enrollment Requests</h1>

<p>
Review and process student enrollment requests.
</p>

</div>

</div>


<div class="panel">

<div class="table-container">

<table>

<thead>

<tr>

<th>ID</th>
<th>Name</th>
<th>Grade</th>
<th>Email</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

<td>
ER-<?= str_pad($row["enrollment_id"], 3, "0", STR_PAD_LEFT) ?>
</td>

<td>
<?= htmlspecialchars($row["full_name"]) ?>
</td>

<td>
<?= htmlspecialchars($row["grade_level"]) ?>
</td>

<td>
<?= htmlspecialchars($row["email"]) ?>
</td>

<td>

<span class="status
<?= strtolower($row["status"]) ?>">

<?= $row["status"] ?>

</span>

</td>

<td>

<a
    href="admin_requirements.php?id=<?= $row["enrollment_id"] ?>"
    class="btn primary"
>
    Review
</a>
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

<script src="assets/js/script.js"></script>

</body>

</html>