<?php
session_start();
?>
<header class="bg-primary text-white p-3">
    <div class="container d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Cars</h4>

        <nav>
            <a href="/cars_project/index.php" class="text-white me-3">Home</a>

            <?php if(isset($_SESSION['admin'])){ ?>
                <!-- ADMIN MENU -->
                <a href="/cars_project/admin/dashboard.php" class="text-white me-3">Dashboard</a>
                <a href="/cars_project/admin/logout.php" class="text-white">Logout</a>
            <?php } else { ?>
                <!-- VISITOR MENU -->
                <a href="/cars_project/form.php" class="text-white me-3">Car Enquiry</a>
                <a href="/cars_project/admin/login.php" class="text-white">Admin Login</a>
            <?php } ?>
        </nav>
    </div>
</header>
