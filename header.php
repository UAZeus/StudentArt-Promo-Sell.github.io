<!-- header.php -->
<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online Art Gallery">
    <!-- Bootstrap CSS -->
    <link href="bootstrap5/css/bootstrap.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <title>Art Gallery</title>
</head>
<body >
    <header class="sticky-top">
        <div class="py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <h1 class="mb-0">Student Art Gallery</h1>
                    <div class="user-info">
                        <span class="text-muted me-2">Welcome, <?php echo "Kuuki!"; ?></span>
                        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
            </div>
        </div>
            <div class="container">
                    <ul class="nav navbar">
                        <li><a class="btn" href="index.php">Home</a></li>
                        <li><a class="btn" href="artwork.php">Illustrations</a></li>
                        <li><a class="btn" href="artist.php">Artists</a></li>
                        <li><a class="btn" href="user.php">Users</a></li>
                        <li><a class="btn" href="inventory.php">Inventory</a></li>
                        <li><a class="btn" href="sales.php">Sales</a></li>
                    </ul>
            </div>
    </header>
</body>
</html>
