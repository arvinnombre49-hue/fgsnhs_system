<aside class="sidebar">

    <div class="admin-info">

        <div class="admin-avatar">
            👤
        </div>

        <div>
            <strong>ADMIN</strong>
            <small>Administrator</small>
        </div>

    </div>


    <nav>

        <a href="dashboard.php"
           class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            🏠 Dashboard
        </a>

        <a href="students.php"
           class="<?= basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : '' ?>">
            👥 Manage Students
        </a>

        <a href="enrollment_requests.php"
           class="<?= basename($_SERVER['PHP_SELF']) == 'enrollment_requests.php' ? 'active' : '' ?>">
            📄 Enrollment Requests
        </a>

        <a href="settings.php"
           class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>">
            ⚙ Settings
        </a>

        <a href="logout.php">
            🚪 Log Out
        </a>

    </nav>

</aside>