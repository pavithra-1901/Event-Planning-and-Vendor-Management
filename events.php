<?php
include 'includes/header.php';

// Fetch all event types
$query = "SELECT * FROM event_types";
$result = $conn->query($query);
?>

<section class="hero"
    style="min-height: 50vh; background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/wedding.jpg');">
    <h1>Our Event Services</h1>
    <p>Discover our comprehensive range of 10+ premium event planning services.</p>
</section>

<section class="section">
    <div class="event-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="event-card">
                <img src="assets/images/<?php echo $row['image_path']; ?>" alt="<?php echo $row['name']; ?>"
                    class="event-img"
                    onerror="this.src='https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&q=80&w=800'">
                <div class="event-info" style="padding: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="font-size: 1.5rem;"><?php echo $row['name']; ?></h3>
                        <span
                            style="color: var(--primary); font-weight: 700; font-size: 1.2rem;">$<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                    <p style="margin-bottom: 2rem;">
                        <?php echo $row['description']; ?>
                    </p>
                    <div style="display: flex; gap: 1rem;">
                        <a href="user/dashboard.php" class="btn btn-primary" style="flex: 1;">Book Now</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>