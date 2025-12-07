<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$config = require 'config.php';
require 'header.php';

if (!isset($config)) {
    exit('Error: $config not defined');
}
?>
<html>
    <head>
        <link href="css/artworks.css" rel="stylesheet" />
        <title>HOME</title>
    </head>
    <body>
        <div class="container gap">
            <div class="masonry">
                <?php foreach ($config['artworks'] as $artwork) { ?>
                    <div class="card">
                        <img src="assets/<?= $artwork['id'] ?>.jpg" alt="<?= htmlspecialchars($artwork['title']) ?>" />
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($artwork['title']) ?></h5>
                            <p class="card-text">$<?= $artwork['price'] ?></p>
                            <button onclick="addToCart(<?= $artwork['id'] ?>, <?= $artwork['price'] ?>)" 
                                    class="btn btn-primary w-100">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </body>
</html>
