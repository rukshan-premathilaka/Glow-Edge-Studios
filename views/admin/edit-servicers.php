<?php

$booking = new \controller\Booking();
$portfolio = new \controller\Portfolio();
$service = new \controller\Service();
$csrf = new \middleware\CsrfToken();
$user = new \controller\User();

$serviceData = $service->getServes();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel · Add/Edit Service</title>
  <link rel="stylesheet" href="/public/css/admin/style.css"/>
    <?php echo $csrf->getScriptTag(); ?>
</head>
<body>
  <aside class="sidebar">
    <div class="brand"><img src="/public/assets/ui/LOGO.png" alt="Logo"/><h1>Glow Edge</h1></div>
      <nav class="nav">
          <a href="/admin/dashboard">Dashboard</a>
          <a href="/admin/portfolio">Portfolio</a>
          <a href="/admin/services">Services</a>
          <a href="/admin/bookings">Bookings</a>
          <a class="logout" id="logoutButton" >Logout</a>
      </nav>
  </aside>

  <main class="main">
    <div class="topbar">
      <div class="welcome">Admin Panel · Add / Edit Service</div>
      <div class="profile-wrap"><span class="profile-name">Welcome, <?php echo $user->getUserName() ?></span>
          <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden;">
              <img src="<?php echo $user->getProfilePic(); ?>"
                   alt="Profile pic"
                   style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        <div class="dropdown"><a href="services.html">Back to Services</a></div>
      </div>
    </div>

    <div class="container">
      <form id="editService" class="card form" method="post" action="/admin/service/update">
        <div class="row">
          <div>
            <label>Title</label>
            <input name="title" type="text" placeholder="e.g., Wedding Photography" value="<?php echo $serviceData["title"] ?>" />
          </div>
          <div>
            <label>Price (LKR)</label>
            <input name="price" type="number" placeholder="e.g., 150000" value="<?php echo $serviceData["price"] ?>"/>
          </div>
        </div>
        <div>
          <label>Description</label>
          <textarea name="description" placeholder="Describe the service..."><?php echo $serviceData["description"] ?></textarea>
        </div>
        <div>
          <label>Cover Image</label>
          <input name="image" type="file" /> <br>
            <img style="margin-top: 10px" width="250px" src="/public/assets/upload/<?php echo htmlspecialchars($serviceData['image']); ?>">
        </div>
        <div class="toolbar">
          <a class="btn ghost" href="/admin/services">Cancel</a>
          <button class="btn primary" type="submit" data-action="save">update</button>
        </div>

          <!-- CSRF Token -->
          <?php
          echo $csrf->getInputHtml();
          ?>

          <input type="number" name="service_id" hidden="hidden" value="<?php echo $serviceData["services_id"] ?>">

      </form>
    </div>
  </main>
  <script src="/public/js/admin/script.js"></script>
  <script type="module" src="/public/js/user/logout.js"></script>
  <script type="module" src="/public/js/service/service.js"></script>
</body>
</html>
