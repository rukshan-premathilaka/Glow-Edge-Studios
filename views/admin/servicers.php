<?php

$booking = new \controller\Booking();
$portfolio = new \controller\Portfolio();
$service = new \controller\Service();
$csrf = new \middleware\CsrfToken();
$user = new \controller\User();

// Fetch the service data
$services = $service->getAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Panel · Manage Services</title>
    <link rel="stylesheet" href="/public/css/admin/style.css"/>
    <?php echo $csrf->getScriptTag(); ?>
</head>
<body>
<aside class="sidebar">
    <div class="brand"><img src="/public/assets/ui/LOGO.png" alt="Logo"/><h1>Glow Edge</h1></div>
    <nav class="nav">
        <a href="/">Home</a>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/portfolio">Portfolio</a>
        <a href="/admin/services">Services</a>
        <a href="/admin/bookings">Bookings</a>
        <a class="logout" id="logoutButton" >Logout</a>
    </nav>
</aside>

<main class="main">
    <div class="topbar">
        <div class="welcome">Admin Panel · Manage Services</div>
        <div class="profile-wrap"><span class="profile-name">Welcome, <?php echo $user->getUserName() ?></span>
            <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden;">
                <img src="<?php echo $user->getProfilePic(); ?>"
                     alt="Profile pic"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="dropdown">
                <nav class="nav">
                    <a href="/">Home</a>
                    <a href="/admin/dashboard">Dashboard</a>
                    <a href="/admin/portfolio">Portfolio</a>
                    <a href="/admin/services">Services</a>
                    <a href="/admin/bookings">Bookings</a>
                    <a class="logout" id="logoutButton" >Logout</a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="toolbar">
            <a href="/admin/add_service" class="btn primary">+ Add New Service</a>
        </div>
        <div class="spacer"></div>

        <div class="grid cols-3" style="overflow-y: auto; height: calc(100vh - 200px);">
            <?php foreach ($services as $serviceItem): ?>
                <div class="card service-card" data-service-id="<?php echo htmlspecialchars($serviceItem['services_id']); ?>">
                    <img src="/public/assets/upload/<?php echo htmlspecialchars($serviceItem['image']); ?>" onerror="this.onerror=null; this.src='<?php echo htmlspecialchars($serviceItem['image']); ?>';" alt="<?php echo htmlspecialchars($serviceItem['title']); ?>" class="service-image"/>
                    <div class="section-title"><?php echo htmlspecialchars($serviceItem['title']); ?></div>
                    <div class="muted service-description"><?php echo htmlspecialchars($serviceItem['description']); ?></div>
                    <div class="service-price">LKR <?php echo htmlspecialchars(number_format($serviceItem['price'], 2)); ?></div>
                    <div class="toolbar">
                        <button class="btn edit-btn edit-service"  data-service-id="<?php echo htmlspecialchars($serviceItem['services_id']); ?>">Edit</button>
                        <button class="btn danger delete-service " data-service-id="<?php echo htmlspecialchars($serviceItem['services_id']); ?>">Delete</button>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<script src="/public/js/admin/script.js"></script>
<script type="module" src="/public/js/user/logout.js"></script>
<script type="module" src="/public/js/service/service.js"></script>
</body>
</html>