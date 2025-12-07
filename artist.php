<?php
$config = require 'config.php';
require_once 'header.php';

if (!isset($config)) {
    exit('Error: $config not defined');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Artists</title>
    <link href="css/artist.css" rel="stylesheet">
</head>
<body>

<div class="container gap">
    <div class="header text-center mb-4">
        <h1>Our Artists</h1>
        <p>Discover talented artists from around the world.</p>
    </div>
    
    <div class="row g-4">
        <?php foreach ($config['artists'] as $artist): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="">
                    <img src="assets/<?= $artist['id'] ?>.jpg" alt="<?= htmlspecialchars($artist['title']) ?>" />
                        <hr>
                    <h3 class="artist-name"><?= htmlspecialchars($artist['name']) ?></h3>
                    <p class="artist-bio"><?= htmlspecialchars($artist['bio']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
