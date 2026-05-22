<?php
require('inc/db_config.php');
require('inc/essentials.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN PANEL - DASHBOARD</title>
    <?php require('inc/links.php');?>
    <style>
        #admin-panel{
            height: 100%;
            position: fixed;
        }
        @media screen and (max-width:991px) {
            #main-content{
                margin-top:80px;
            }
            #admin-panel{
                width: 100%;
                height: auto;
                z-index: 1050;
            }
        }
    </style>
</head>
<body>
    <?php require('inc/header.php');?>
    <div class="col-lg-10 ms-auto p-4" id="main-content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
            <div>
                <h3 class="mb-1">Admin Dashboard</h3>
                <p class="text-muted mb-0">Manage site data, monitor activity, and open quick actions for every section.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="users.php" class="btn btn-primary btn-sm">Users</a>
                <a href="items.php" class="btn btn-secondary btn-sm">Items</a>
                <a href="contact_us.php" class="btn btn-dark btn-sm">Queries</a>
                <a href="carousel.php" class="btn btn-info btn-sm">Carousel</a>
                <a href="features_facilities.php" class="btn btn-warning btn-sm">Features</a>
                <a href="settings.php" class="btn btn-success btn-sm">Settings</a>
            </div>
        </div>

        <?php
        $summary = [
            'total_users' => 0,
            'active_users' => 0,
            'banned_users' => 0,
            'lost_items' => 0,
            'found_items' => 0,
            'total_queries' => 0,
            'unread_queries' => 0,
            'carousel_count' => 0,
            'features_count' => 0,
            'facilities_count' => 0,
        ];

        $res = mysqli_query($con, "SELECT COUNT(*) AS total, SUM(status=1) AS active, SUM(status=0) AS banned FROM `user_cred`");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            $summary['total_users'] = $row['total'] ?? 0;
            $summary['active_users'] = $row['active'] ?? 0;
            $summary['banned_users'] = $row['banned'] ?? 0;
        }

        $res = mysqli_query($con, "SELECT SUM(status=0) AS lost, SUM(status=1) AS found FROM `items`");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            $summary['lost_items'] = $row['lost'] ?? 0;
            $summary['found_items'] = $row['found'] ?? 0;
        }

        $res = mysqli_query($con, "SELECT COUNT(*) AS total, SUM(seen=0) AS unread FROM `contact_us`");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            $summary['total_queries'] = $row['total'] ?? 0;
            $summary['unread_queries'] = $row['unread'] ?? 0;
        }

        $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM `carousel`");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            $summary['carousel_count'] = $row['total'] ?? 0;
        }

        $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM `features`");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            $summary['features_count'] = $row['total'] ?? 0;
        }

        $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM `facilities`");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            $summary['facilities_count'] = $row['total'] ?? 0;
        }
        ?>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mb-4">
            <div class="col">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between h-100">
                        <div>
                            <h6 class="text-uppercase text-muted mb-3">Users</h6>
                            <h2 class="mb-1"><?php echo $summary['total_users']; ?></h2>
                            <p class="mb-2 text-muted">Total registered users</p>
                            <small class="d-block text-success mb-1">Active: <?php echo $summary['active_users']; ?></small>
                            <small class="d-block text-danger">Banned: <?php echo $summary['banned_users']; ?></small>
                        </div>
                        <div class="text-primary fs-1 d-flex justify-content-end"><i class="bi bi-people-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between h-100">
                        <div>
                            <h6 class="text-uppercase text-muted mb-3">Items</h6>
                            <h2 class="mb-1"><?php echo $summary['lost_items'] + $summary['found_items']; ?></h2>
                            <p class="mb-2 text-muted">Total portal items</p>
                            <small class="d-block text-danger mb-1">Lost: <?php echo $summary['lost_items']; ?></small>
                            <small class="d-block text-success">Found: <?php echo $summary['found_items']; ?></small>
                        </div>
                        <div class="text-warning fs-1 d-flex justify-content-end"><i class="bi bi-box-seam"></i></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between h-100">
                        <div>
                            <h6 class="text-uppercase text-muted mb-3">Queries</h6>
                            <h2 class="mb-1"><?php echo $summary['total_queries']; ?></h2>
                            <p class="mb-2 text-muted">Total contact messages</p>
                            <small class="d-block text-danger">Unread: <?php echo $summary['unread_queries']; ?></small>
                        </div>
                        <div class="text-danger fs-1 d-flex justify-content-end"><i class="bi bi-chat-left-text-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between h-100">
                        <div>
                            <h6 class="text-uppercase text-muted mb-3">Carousel</h6>
                            <h2 class="mb-1"><?php echo $summary['carousel_count']; ?></h2>
                            <p class="mb-2 text-muted">Carousel slides</p>
                            <small class="d-block text-muted">Manage homepage banners</small>
                        </div>
                        <div class="text-info fs-1 d-flex justify-content-end"><i class="bi bi-images"></i></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between h-100">
                        <div>
                            <h6 class="text-uppercase text-muted mb-3">Features</h6>
                            <h2 class="mb-1"><?php echo $summary['features_count']; ?></h2>
                            <p class="mb-2 text-muted">Feature records</p>
                            <small class="d-block text-muted">Used on the homepage</small>
                        </div>
                        <div class="text-success fs-1 d-flex justify-content-end"><i class="bi bi-stars"></i></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between h-100">
                        <div>
                            <h6 class="text-uppercase text-muted mb-3">Facilities</h6>
                            <h2 class="mb-1"><?php echo $summary['facilities_count']; ?></h2>
                            <p class="mb-2 text-muted">Facility records</p>
                            <small class="d-block text-muted">Manage services list</small>
                        </div>
                        <div class="text-secondary fs-1 d-flex justify-content-end"><i class="bi bi-building"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Quick Actions</h5>
                <div class="row gy-3">
                    <div class="col-md-4">
                        <a href="users.php" class="btn btn-outline-primary w-100">Manage Users</a>
                    </div>
                    <div class="col-md-4">
                        <a href="items.php" class="btn btn-outline-secondary w-100">Manage Items</a>
                    </div>
                    <div class="col-md-4">
                        <a href="contact_us.php" class="btn btn-outline-danger w-100">Review Queries</a>
                    </div>
                    <div class="col-md-4">
                        <a href="carousel.php" class="btn btn-outline-info w-100">Edit Carousel</a>
                    </div>
                    <div class="col-md-4">
                        <a href="features_facilities.php" class="btn btn-outline-warning w-100">Features & Facilities</a>
                    </div>
                    <div class="col-md-4">
                        <a href="settings.php" class="btn btn-outline-success w-100">Site Settings</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require('inc/scripts.php');?>
</body>
</html>
