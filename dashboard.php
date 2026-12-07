<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config.php";

$total = $conn->query(
    "SELECT COUNT(*) AS total FROM students")->fetch_assoc()["total"];

$pending = $conn->query(
    "SELECT COUNT(*) AS total FROM students WHERE status='Pending'"
)->fetch_assoc()["total"];

$approved = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status='Approved'"
)->fetch_assoc()["total"];

$rejected = $conn->query(
    "SELECT COUNT(*) AS total FROM students WHERE status='Rejected'"
)->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="layout">

    <?php include "sidebar.php"; ?>

    <main class="main">

        <header class="topbar">

            <div class="school-name">
                🎓
                FLORENTINO GALANG SR. NATIONAL HIGH SCHOOL
            </div>

            <div class="admin-profile">
                👤 ADMIN
            </div>

        </header>

        <section class="content">

            <div class="page-title">

                <div>
                    <h1>Dashboard</h1>
                    <p>
                        Welcome back, Admin!
                        Here's an overview of enrollment.
                    </p>
                </div>

                <div>
                    September 28, 2026
                </div>

            </div>

            <div class="cards">

                <div class="stat-card">

                    <div class="icon blue">
                        👥
                    </div>

                    <span>Total Students</span>

                    <h2><?= $total ?></h2>

                </div>


                <div class="stat-card">

                    <div class="icon yellow">
                        ⏱
                    </div>

                    <span>Pending</span>

                    <h2><?= $pending ?></h2>

                </div>


                <div class="stat-card">

                    <div class="icon green">
                        ✓
                    </div>

                    <span>Approved</span>

                    <h2><?= $approved ?></h2>

                </div>


                <div class="stat-card">

                    <div class="icon red">
                        ✕
                    </div>

                    <span>Rejected</span>

                    <h2><?= $rejected ?></h2>

                </div>

            </div>


            <div class="dashboard-grid">

                <div class="panel">

                    <h3>Enrollment Status</h3>

                    <div class="chart">

                        <div
                            class="donut"
                            style="
                            --approved: <?= $approved ?>;
                            --pending: <?= $pending ?>;
                            "
                        >

                            <div class="donut-center">
                                <?= $total ?>
                                <small>Total Students</small>
                            </div>

                        </div>

                        <div class="legend">

                            <p>
                                <span class="dot green"></span>
                                Approved
                                <?= $approved ?>
                            </p>

                            <p>
                                <span class="dot yellow"></span>
                                Pending
                                <?= $pending ?>
                            </p>

                            <p>
                                <span class="dot red"></span>
                                Rejected
                                <?= $rejected ?>
                            </p>

                        </div>

                    </div>

                </div>


                <div class="panel">

                    <h3>Enrollment Overview</h3>

                    <div class="bar-chart">

                        <div style="height:80%">
                            <span>80</span>
                        </div>

                        <div style="height:60%">
                            <span>60</span>
                        </div>

                        <div style="height:70%">
                            <span>70</span>
                        </div>

                        <div style="height:90%">
                            <span>90</span>
                        </div>

                    </div>

                    <div class="months">
                        <span>Jun</span>
                        <span>Jul</span>
                        <span>Aug</span>
                        <span>Sep</span>
                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>