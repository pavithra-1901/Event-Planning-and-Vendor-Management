<?php
include 'includes/header.php';

// Fetch top 3 events for featured section
$featured_query = "SELECT * FROM event_types LIMIT 3";
$featured_result = $conn->query($featured_query);
?>

<section class="hero">
    <h1 style="max-width: 900px;">Experience the Art of Perfection</h1>
    <p>Premium Event Planning, Stunning Venues, and World-Class Service. We bring your vision to life with elegance and
        sophistication.</p>
    <div class="cta-btns">
        <a href="events.php" class="btn btn-primary">Book an Event</a>
        <a href="about.php" class="btn btn-outline">Learn More</a>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <h2>Why Choose Elite?</h2>
        <p>We provide a seamless experience for all your celebration needs</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div class="card" style="text-align: center; background: var(--glass); padding: 2.5rem; border-radius: 20px;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🎯</div>
            <h3 style="margin-bottom: 1rem;">Expert Planning</h3>
            <p style="color: #94a3b8;">Our team of professionals manages every detail from concept to execution.</p>
        </div>
        <div class="card" style="text-align: center; background: var(--glass); padding: 2.5rem; border-radius: 20px;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🏛️</div>
            <h3 style="margin-bottom: 1rem;">Premium Venues</h3>
            <p style="color: #94a3b8;">Access to the most exclusive and beautiful locations for your event.</p>
        </div>
        <div class="card" style="text-align: center; background: var(--glass); padding: 2.5rem; border-radius: 20px;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🤝</div>
            <h3 style="margin-bottom: 1rem;">Top Vendors</h3>
            <p style="color: #94a3b8;">We partner with elite vendors to ensure the highest quality services.</p>
        </div>
    </div>
</section>

<section class="section" style="background: rgba(15, 23, 42, 0.5);">
    <div class="section-title">
        <h2>Featured Events</h2>
        <p>A glimpse into our most popular event categories</p>
    </div>

    <div class="event-grid">
        <?php while ($row = $featured_result->fetch_assoc()): ?>
            <div class="event-card">
                <img src="assets/images/<?php echo $row['image_path']; ?>" alt="<?php echo $row['name']; ?>"
                    class="event-img"
                    onerror="this.src='https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&q=80&w=800'">
                <div class="event-info">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <h3 style="margin-bottom: 0;"><?php echo $row['name']; ?></h3>
                        <span
                            style="color: var(--primary); font-weight: 600;">$<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                    <p><?php echo $row['description']; ?></p>
                    <a href="events.php" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.8rem;">View
                        Details</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <div style="text-align: center; margin-top: 3rem;">
        <a href="events.php" class="btn btn-primary">See All 10+ Events</a>
    </div>
</section>

<section class="section" style="padding: 10rem 5%;">
    <div
        style="background: linear-gradient(90deg, #6366f1, #ec4899); border-radius: 30px; padding: 4rem; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.3);">
        <h2 style="font-size: 3rem; margin-bottom: 1.5rem; color: white;">Ready to start your journey?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2.5rem; color: rgba(255,255,255,0.9);">Join thousands of happy
            clients who trusted Elite Events with their special day.</p>
        <a href="register.php" class="btn"
            style="background: white; color: var(--dark); padding: 1.2rem 3rem; font-size: 1.1rem; border-radius: 50px;">Get
            Started Today</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>