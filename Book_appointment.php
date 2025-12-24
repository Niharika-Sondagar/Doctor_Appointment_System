<?php
// --- Connect to database ---
$conn = new mysqli('localhost', 'root', '', 'ce2_050');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Fetch available appointments (only those not yet booked) ---
$sql = "SELECT * FROM appointments WHERE is_booked = 0 ORDER BY date, time";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Medical Care</title>
    <style>
        /* --- Your same CSS code here, no changes needed --- */
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: sans-serif;
        }
        body {
          background-color: #f8f9fa;
          color: #333;
          min-height: 100vh;
          display: flex;
          flex-direction: column;
        }
        .navbar {
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 20px 40px;
          background-color: #2c3e50;
          color: white;
        }
        .logo {
          font-size: 24px;
          font-weight: bold;
        }
        .nav-links {
          list-style: none;
          display: flex;
          gap: 25px;
        }
        .nav-links li a {
          color: white;
          text-decoration: none;
          font-weight: 500;
          transition: color 0.3s ease;
        }
        .nav-links li a:hover {
          color: #1abc9c;
        }
        .btn {
          display: inline-block;
          background-color: #1abc9c;
          padding: 10px 20px;
          color: white;
          border: none;
          border-radius: 8px;
          text-decoration: none;
          font-weight: bold;
          text-align: center;
          cursor: pointer;
          transition: background-color 0.3s ease;
          font-size: 16px;
        }
        .btn:hover {
          background-color: #16a085;
        }
        .container {
          max-width: 1100px;
          margin: 0 auto;
          padding: 0 20px;
          width: 100%;
        }
        .appointment-booking {
          padding: 50px 0;
          flex-grow: 1;
        }
        .appointment-booking h1 {
          text-align: center;
          font-size: 34px;
          color: #2c3e50;
          margin-bottom: 15px;
        }
        .appointment-booking .subheading {
          text-align: center;
          font-size: 18px;
          color: #555;
          margin-bottom: 40px;
        }
        .time-slot-grid {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
          gap: 30px;
        }
        .time-slot-card {
          background-color: white;
          border-radius: 10px;
          box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
          border: 1px solid #e0e0e0;
          padding: 25px;
          text-align: center;
          display: flex;
          flex-direction: column;
          justify-content: space-between;
          transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .time-slot-card:hover {
          transform: translateY(-5px);
          box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
        }
        .appointment-date {
          font-size: 16px;
          color: #555;
          margin-bottom: 10px;
        }
        .appointment-time {
          font-size: 24px;
          font-weight: bold;
          color: #2c3e50;
          margin-bottom: 25px;
        }
    </style>
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">Medical Care</div>
        <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="login1.php">Login</a></li>
        </ul>
    </nav>
</header>

<main class="appointment-booking">
    <div class="container">
        <h1>Book Your Appointment</h1>
        <p class="subheading">Please select an available time slot below.</p>

        <div class="time-slot-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="time-slot-card">
                        <div>
                            <p class="appointment-date"><?php echo date('l, F j, Y', strtotime($row['date'])); ?></p>
                            <p class="appointment-time">
                                <?php
                                $start = date('g:i A', strtotime($row['time']));
                                $end = date('g:i A', strtotime($row['time'] . ' +45 minutes')); // You can change +45 minutes to any duration
                                echo "$start - $end";
                                ?>
                            </p>
                        </div>
                        <a href="confirm_booking.php?id=<?php echo $row['id']; ?>" class="btn">Select Time</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; font-size: 18px;">No appointments available. Please check back later.</p>
            <?php endif; ?>
        </div>

    </div>
</main>

</body>
</html>