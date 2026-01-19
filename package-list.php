<?php
/**
 * Arba Minch Tourism Management System - Package List
 */
include_once('includes/config.php');

if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages | Arba Minch</title>
    <link rel="stylesheet" href="assets/style.css">

    <script src="assets/index.js" defer></script>
</head>
<body>
    <?php include_once('includes/header.php'); ?>

    <div class="container">
        <!-- Page Header -->
        <div class="page-title-section">
            <h2>Our Tour Packages</h2>
            <p>Explore the diverse beauty of the Forty Springs region and Nechisar National Park.</p>
        </div>
        
        <!-- Packages Grid -->
        <div class="grid">
            <?php 
            $sql = "SELECT * FROM tbltourpackages";
            $query = mysqli_query($conn, $sql);
            
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_array($query)) { 
            ?>
                <div class="card">
                    <img src="admin/pimages/<?php echo htmlentities($row['PackageImage']);?>" 
                         onerror="this.src='https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=600&q=80'" 
                         alt="Tour Image">
                    
                    <div class="card-body">
                        <h3><?php echo htmlentities($row['PackageName']);?></h3>
                        
                        <p class="package-location-text">
                            <i class="fa fa-map-marker" style="color:var(--primary)"></i> 
                            <b>Location:</b> <?php echo htmlentities($row['PackageLocation']);?>
                        </p>
                        
                        <p style="color: #777; font-size: 0.9rem;">
                            <?php echo substr(strip_tags($row['PackageDetails']), 0, 110);?>...
                        </p>
                        
                        <p class="package-price-text">
                            <?php echo number_format($row['PackagePrice'], 0);?> ETB
                        </p>
                        
                        <a href="package-details.php?pkgid=<?php echo $row['PackageId'];?>" class="btn btn-full">
                            Details & Booking
                        </a>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo "<div style='grid-column: 1/-1; text-align:center; padding:50px;'><h3>No packages available at the moment.</h3></div>";
            }
            ?>
        </div>
    </div>

    <?php include_once('includes/footer.php'); ?>
    
    <script src="assets/index.js"></script>
</body>
</html>