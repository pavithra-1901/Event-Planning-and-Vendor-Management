<?php
include '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";

// Handle Bookings
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_event'])) {
    $event_type_id = $_POST['event_type_id'];
    $event_date = $_POST['event_date'];
    $venue = $conn->real_escape_string($_POST['venue']);

    $sql = "INSERT INTO bookings (user_id, event_type_id, event_date, venue, status) VALUES ('$user_id', '$event_type_id', '$event_date', '$venue', 'pending')";
    if ($conn->query($sql)) {
        $success = "Booking request submitted successfully!";
    }
}

// Fetch user's bookings
$bookings_query = "SELECT b.*, e.name as event_name, e.price FROM bookings b JOIN event_types e ON b.event_type_id = e.id WHERE b.user_id = '$user_id' ORDER BY b.created_at DESC";
$bookings_result = $conn->query($bookings_query);

// Fetch available event types for booking form
$events_query = "SELECT * FROM event_types";
$events_result = $conn->query($events_query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Elite Events</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .dashboard-container {
            padding: 8rem 5% 5rem;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }

        .card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            color: #cbd5e1;
        }

        th,
        td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--glass-border);
        }

        th {
            color: var(--primary);
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        .status-confirmed {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
    </style>
</head>

<body>

    <header>
        <a href="../index.php" class="logo">ELITE EVENTS</a>
        <ul class="nav-links">
            <li><a href="../index.php">Main Site</a></li>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
        </ul>
        <div class="auth-btns">
            <span style="margin-right: 1rem; align-self: center;">Welcome, <?php echo $_SESSION['fullname']; ?></span>
            <a href="../logout.php" class="btn btn-outline">Logout</a>
        </div>
    </header>

    <div class="dashboard-container">
        <h2 style="margin-bottom: 2.5rem;">User Dashboard</h2>

        <?php if ($success): ?>
            <div
                style="background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #22c55e; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <div class="grid-2">
            <!-- Booking Form -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; color: var(--primary);">Book a New Event</h3>
                <form action="dashboard.php" method="POST">
                    <div class="form-group">
                        <label>Event Type</label>
                        <select name="event_type_id" class="form-control" style="background: #1e293b;">
                            <?php while ($ev = $events_result->fetch_assoc()): ?>
                                <option value="<?php echo $ev['id']; ?>">
                                    <?php echo $ev['name']; ?> - $<?php echo number_format($ev['price'], 2); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Event Date</label>
                        <input type="date" name="event_date" class="form-control" required
                            min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Venue Details</label>
                        <textarea name="venue" class="form-control" rows="3" required
                            placeholder="Full address of the event venue..."></textarea>
                    </div>
                    <button type="submit" name="book_event" class="btn btn-primary" style="width: 100%;">Submit Booking
                        Request</button>
                </form>
            </div>

            <!-- Booking History -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; color: var(--primary);">Your Booking History</h3>
                <?php if ($bookings_result->num_rows > 0): ?>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Price</th>
                                    <th>Date</th>
                                    <th>Venue</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $bookings_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <?php echo $row['event_name']; ?>
                                        </td>
                                        <td>
                                            $<?php echo number_format($row['price'], 2); ?>
                                        </td>
                                        <td>
                                            <?php echo date('M d, Y', strtotime($row['event_date'])); ?>
                                        </td>
                                        <td>
                                            <?php echo $row['venue']; ?>
                                        </td>
                                        <td><span class="status-badge status-<?php echo $row['status']; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color: #94a3b8; text-align: center; margin-top: 2rem;">No bookings found yet. Start by booking
                        your first event!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>

</html>