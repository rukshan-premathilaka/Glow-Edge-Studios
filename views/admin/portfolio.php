<?php

$booking = new \controller\Booking();
$portfolio = new \controller\Portfolio();
$service = new \controller\Service();
$csrf = new \middleware\CsrfToken();
$user = new \controller\User();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel · Manage Portfolio</title>
  <link rel="stylesheet" href="/public/css/admin/style.css"/>
  <?php echo $csrf->getScriptTag(); ?>
</head>
<body>
  <aside class="sidebar">
    <div class="brand"><img src="/public/assets/ui/LOGO.png" alt="Logo"/><h1>Glow Edge</h1></div>
    <nav class="nav">
        <a href="/">home</a>
      <a href="/admin/dashboard">Dashboard</a>
      <a href="/admin/portfolio">Portfolio</a>
      <a href="/admin/services">Services</a>
      <a href="/admin/bookings">Bookings</a>
      <a class="logout" id="logoutButton" >Logout</a>
    </nav>
  </aside>




  <main class="main">
    <div class="topbar">
      <div class="welcome">Admin Panel · Manage Portfolio</div>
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
       <!-- <div class="muted">Filters:</div>
        <button class="btn ghost">All</button>
        <button class="btn ghost">Photography</button>
        <button class="btn ghost">Graphic Design</button>
        <button class="btn ghost">Others</button>-->
        <a href="/admin/add_portfolio" class="btn primary">+ Add New Item</a>
      </div>
      <div class="spacer"></div>

        <div class="grid cols-3 " style="overflow-x: auto;height: 75vh;">
            <?php
            $portfolioItems = $portfolio->getAll(); // Fetch data into a variable

            if ($portfolioItems && is_array($portfolioItems)) {
                foreach ($portfolioItems as $item):
                    // Sanitize and map data to local variables
                    $id = htmlspecialchars($item['portfolio_id']);
                    $title = htmlspecialchars($item['title']);
                    $description = htmlspecialchars($item['description']);
                    $imageName = htmlspecialchars($item['image']); // The file name from the database
                    $category = 'Others'; // Placeholder: Replace this if your DB returns a category field!
                    ?>
                    <div class="card">
                        <div class="section-title"><?php echo $title; ?></div>
                        <!--<div class="muted" style="margin-bottom:10px">Category: <?php /*echo $category; */?></div>-->

                        <div style="height: 150px; overflow: hidden; margin-bottom: 10px; border-radius: 4px;">
                            <img src="/public/assets/upload/<?php echo $imageName; ?>"
                                 alt="Image for <?php echo $title; ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="toolbar">
                            <a href="/admin/edit_portfolio?id=<?php echo $id; ?>" class="btn">Edit</a>
                            <button class="btn danger" data-action="delete" data-id="<?php echo $id; ?>" data-name="portfolio item">Delete</button>
                        </div>
                    </div>
                <?php
                endforeach;
            } else {
                echo '<div style="grid-column: 1 / -1; text-align: center; padding: 20px;">No portfolio items found.</div>';
            }
            ?>
        </div>

    </div>
  </main>
  <script src="/public/js/admin/script.js"></script>
  <script type="module" src="/public/js/user/logout.js"></script>
  <script type="module" src="/public/js/admin/portfolio/portfolio.js"></script>
</body>
</html>
