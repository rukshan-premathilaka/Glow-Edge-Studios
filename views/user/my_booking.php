<?php

use middleware\CsrfToken;
$csrf = new CsrfToken();

$user = new \controller\User();
$data = $user->getUserData();

$Bookings = (new \controller\Booking())->getAllByUser();

/*echo "<pre>";
print_r($Bookings);
echo "</pre>";*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Bookings - Glow Edge</title>
  <link rel="stylesheet" href="/public/css/user/user-panel.css">
    <?php echo $csrf->getScriptTag(); ?>

</head>
<body>


  <div class="sidebar">
    <div class="logo">
      <img src="/public/assets/ui/LOGO.png" alt="Glow Edge Logo">
    </div>
    <a href="/home" data-page="home">Back to Home</a>
    <a href="/user/my_booking" class="active" data-page="bookings">My Bookings</a>
    <a href="/user/profile_settings" data-page="profile">Profile Settings</a>
      <a style="cursor: pointer"  class="logout" id="logoutButton" >Logout</a>
  </div>

  <div class="main">
    <header>
      <h2>My Bookings</h2>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span class="welcome" id="welcomeUser">Welcome, <?php echo $data['name'] ?> </span>
            <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden;">
                <img src="<?php echo $user->getProfilePic(); ?>"
                     alt="Profile pic"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
    </header>


      <div style="overflow-y: scroll; height: calc(100vh - 100px);">
          <?php
          foreach ($Bookings as $booking) {

              echo '<div class="booking-card">';
              echo '<h3>' . htmlspecialchars($booking['title']) . '</h3>';

              // --- Status Time ---
              switch ($booking['status']) {
                  case 'pending':
                      echo '<p><strong>Requested at:</strong> ' . htmlspecialchars($booking['created_at']) . '</p>';
                      break;
                  case 'confirmed':
                      echo '<p><strong>Booked for:</strong> ' . htmlspecialchars($booking['created_at']) . '</p>';
                      break;
                  case 'completed':
                      echo '<p><strong>Completed at:</strong> ' . htmlspecialchars($booking['created_at']) . '</p>';
                      break;
                  case 'cancelled':
                      echo '<p><strong>Cancelled at:</strong> ' . htmlspecialchars($booking['created_at']) . '</p>';
                      break;
              }

              echo '<span class="status ' . htmlspecialchars($booking['status']) . '">' . htmlspecialchars($booking['status']) . '</span>';

              // --- Service Info ---
              echo '<div class="service-info">';
              echo '<img src="/public/assets/upload/' . htmlspecialchars($booking['image']) . '" alt="' . htmlspecialchars($booking['title']) . '" class="service-image">';
              echo '<p><strong>Description:</strong> ' . htmlspecialchars($booking['description']) . '</p>';
              echo '<p><strong>Price:</strong> LKR ' . number_format($booking['price'], 2) . '</p>';
              echo '</div>';

              // --- Messages ---
              echo '<div class="messages">';
              echo '<p><strong>Client Message:</strong> ' . (!empty($booking['client_message']) ? htmlspecialchars($booking['client_message']) : 'N/A') . '</p>';
              echo '<p><strong>Admin Message:</strong> ' . (!empty($booking['admin_msg']) ? htmlspecialchars($booking['admin_msg']) : 'N/A') . '</p>';
              echo '</div>';
              echo '</div>';
          }
          ?>
      </div>

  </div>




  <script type="module" src="/public/js/user/logout.js"></script>
  <script src="/public/js/user/booking.js"></script>
</body>
</html>
