<?php
include 'includes/header.php';
?>

<section class="hero"
    style="min-height: 50vh; background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/event_hero_bg.png');">
    <h1>Contact Us</h1>
    <p>We're here to help you plan your next big event. Get in touch with our team.</p>
</section>

<section class="section">
    <div class="contact-grid">
        <div class="card" style="background: var(--glass); padding: 3rem; border-radius: 20px;">
            <h2 style="margin-bottom: 2rem; color: var(--primary);">Send us a Message</h2>
            <form action="#">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" class="form-control" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" placeholder="email@example.com" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" class="form-control" placeholder="Event Inquiry" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea class="form-control" rows="5" placeholder="Tell us about your event..."
                        required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Send Message</button>
            </form>
        </div>

        <div>
            <div class="card"
                style="background: var(--glass); padding: 2rem; border-radius: 20px; margin-bottom: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Our Office</h3>
                <p style="color: #94a3b8; line-height: 1.6;">📍 123 Event Plaza, Suite 500<br>New York, NY 10001</p>
            </div>
            <div class="card"
                style="background: var(--glass); padding: 2rem; border-radius: 20px; margin-bottom: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Operating Hours</h3>
                <p style="color: #94a3b8; line-height: 1.6;">Mon - Fri: 9:00 AM - 6:00 PM<br>Sat: 10:00 AM - 4:00
                    PM<br>Sun: Closed</p>
            </div>
            <div style="border-radius: 20px; overflow: hidden; height: 300px;">
                <!-- Placeholder for map -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.1583091352!2d-74.11976373946229!3d40.69766374859258!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1674820000000!5m2!1sen!2sin"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>