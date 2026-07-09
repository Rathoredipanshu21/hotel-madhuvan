<?php
// Check if the user is just opening the base website URL.
// If the URL does NOT contain the word 'index', redirect them to rooms.php immediately.
// When they click the "Home" button (which links to 'index'), this page will load normally!
if (strpos($_SERVER['REQUEST_URI'], 'index') === false) {
    header("Location: rooms");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="Assets/icon.png" type="image/x-icon">
    <title>Hotel Madhuvan</title>
</head>
<body>
    
    <?php include 'navbar.php'; ?>
    
    <?php include 'hero.php'; ?>
    <?php include 'home-about.php'; ?>
    <?php include 'home-services.php'; ?>
    <?php include 'pool.php'; ?>
    <?php include 'home-rooms.php'; ?>
    <?php include 'home-experience.php'; ?>
    
    <?php include 'reviews.php'; ?>
    <?php include 'footer.php'; ?>
    
    <?php include 'CTA.php'; ?>

</body>
</html>