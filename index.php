<?php
/**
 * Arba Minch Tourism Management System - Main Entry Point
 */
include_once('includes/config.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once('includes/header.php'); 
?>

<!-- Hero Section -->
<section class="hero-banner">
    <div class="container">
        <h1>Experience Arba Minch</h1>
        <p>The Gateway to Nechisar National Park, the Forty Springs, and the world-famous Crocodile Market.</p>
        <a href="package-list.php" class="btn">Explore All Destinations</a>
    </div>
</section>

<!-- Main Content Area -->
<div class="container">
    
    <!-- Introduction Section -->
    <div class="intro-section">
        <h2>Discover the Beauty of Gamo</h2>
        <p>
            Arba Minch, which literally translates to "Forty Springs", is nestled in the Great Rift Valley of Ethiopia. 
            From the breathtaking views of the 'Bridge of God' separating Lake Chamo and Lake Abaya to the 
            high-altitude traditional Dorze villages, your ultimate Ethiopian adventure starts right here.
        </p>
    </div>

    <!-- Featured Attractions Grid -->
    <div class="section-header">
        <h3>Featured Attractions</h3>
        <a href="package-list.php" class="view-all">View All Packages &rarr;</a>
    </div>
    
    <div class="grid">
        <?php
        $sql = "SELECT * FROM tbltourpackages ORDER BY rand() LIMIT 3";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="card">
                    <div class="card-image-wrapper">
                        <img src="admin/pimages/<?php echo htmlspecialchars($row['PackageImage']); ?>" 
                             onerror="this.src='https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=600&q=80'" 
                             alt="<?php echo htmlspecialchars($row['PackageName']); ?>">
                        <div class="price-tag">
                            <?php echo number_format($row['PackagePrice'], 0); ?> ETB
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <h3><?php echo htmlspecialchars($row['PackageName']); ?></h3>
                        <p><?php echo substr(strip_tags($row['PackageDetails']), 0, 130) . '...'; ?></p>
                        <a href="package-details.php?pkgid=<?php echo $row['PackageId']; ?>" class="card-details-btn">
                           Explore Details
                        </a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='empty-state'><h4>No tour packages found.</h4></div>";
        }
        ?>
    </div>

    <!-- Planning Section -->
    <section class="info-section">
        <div class="info-content">
            <h3>Planning your visit?</h3>
            <p>Arba Minch is world-famous for its abundance of fresh tropical fruits, especially the sweetest bananas, mangoes, and avocados in Ethiopia.</p>
            
            <ul class="check-list">
                <li><span class="check-icon">&#10003;</span> Guided Boat Trips on Lake Chamo.</li>
                <li><span class="check-icon">&#10003;</span> Safari drives in Nechisar National Park.</li>
                <li><span class="check-icon">&#10003;</span> Cultural expeditions to the Dorze people.</li>
                <li><span class="check-icon">&#10003;</span> Relaxing at the legendary Forty Springs.</li>
            </ul>
        </div>
        <div class="info-image">
            <img src="./assets/images/arba.jpg" alt="Arba Minch">
        </div>
    </section>
</div>

<?php include_once('includes/footer.php'); ?>