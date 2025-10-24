<?php

$booking = new \controller\Booking();
$portfolio = new \controller\Portfolio();
$service = new \controller\Service();
$csrf = new \middleware\CsrfToken();
$user = new \controller\User();

// --- 1. FETCH PORTFOLIO ITEM DATA ---
$itemData = $portfolio->getPortfolioItem();

// Set variables for easy access and HTML escaping
$isEditMode = $itemData !== null && is_array($itemData);
$pageTitle = $isEditMode ? 'Edit Portfolio' : 'Add Portfolio';

// Item values (defaults to empty string if not in edit mode or data not found)
$currentId = $itemData['portfolio_id'] ?? null;
$currentTitle = $itemData['title'] ?? '';
$currentDescription = $itemData['description'] ?? '';
$currentImage = $itemData['image'] ?? '';
// Placeholder for category, update if your DB includes a 'category' field
$currentCategory = $itemData['category'] ?? 'Photography';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Panel · <?php echo $pageTitle; ?></title>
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
        <div class="welcome">Admin Panel · <?php echo $pageTitle; ?></div>
        <div class="profile-wrap"><span class="profile-name">Welcome, <?php echo $user->getUserName() ?></span>
            <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden;">
                <img src="<?php echo $user->getProfilePic(); ?>"
                     alt="Profile pic"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="dropdown"><a href="#">My Profile</a><a href="/admin/portfolio">Back to Portfolio</a></div>
        </div>
    </div>

    <div class="container">
        <form class="card form" data-id="<?php echo htmlspecialchars($currentId ?? ''); ?>">
            <div class="row">
                <div>
                    <label>Title</label>
                    <input type="text"
                           name="title"
                           placeholder="e.g., Wedding Shoot – Ella"
                           value="<?php echo htmlspecialchars($currentTitle); ?>"/>
                </div>
                <div>
                    <label>Category</label>
                    <select name="category">
                        <option value="Photography" <?php echo $currentCategory === 'Photography' ? 'selected' : ''; ?>>Photography</option>
                        <option value="Graphic Design" <?php echo $currentCategory === 'Graphic Design' ? 'selected' : ''; ?>>Graphic Design</option>
                        <option value="Others" <?php echo $currentCategory === 'Others' ? 'selected' : ''; ?>>Others</option>
                    </select>
                </div>
            </div>
            <div>
                <label>Description</label>
                <textarea name="description"
                          placeholder="Short description..."><?php echo htmlspecialchars($currentDescription); ?></textarea>
            </div>

            <?php if ($isEditMode && $currentImage): ?>
                <div style="margin-bottom: 20px;">
                    <label>Current Image</label>
                    <div style="width: 200px; height: 150px; overflow: hidden; border-radius: 4px; border: 1px solid #ddd;">
                        <img src="/public/assets/upload/<?php echo htmlspecialchars($currentImage); ?>"
                             alt="Current Portfolio Image"
                             style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <p class="muted" style="margin-top: 5px;">Upload a new file below to replace it.</p>
                </div>
            <?php endif; ?>
            <div>
                <label><?php echo $isEditMode ? 'Replace Image (optional)' : 'Images'; ?></label>
                <input type="file" name="image" multiple/>
            </div>
            <div class="toolbar">
                <a class="btn ghost" href="/admin/portfolio">Cancel</a>
                <button class="btn primary" type="button" data-action="save">
                    <?php echo $isEditMode ? 'Update' : 'Save'; ?>
                </button>
            </div>
        </form>
    </div>
</main>
<script src="/public/js/admin/script.js"></script>
<script type="module" src="/public/js/user/logout.js"></script>
<script type="module" src="/public/js/admin/portfolio/add-edit-portfolio.js"></script>
</body>
</html>