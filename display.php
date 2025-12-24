<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Doctors - Medical Care</title>
    <style>
        /* --- Base Styles --- */
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: sans-serif;
        }

        body {
          background-color: #f8f9fa; /* Lighter background for content area */
          color: #333; /* Default text color */
        }

        .navbar {
          display: flex;
          justify-content: space-between;
          align-items: center; /* Vertically center items */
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
          gap: 25px; /* Increased gap slightly */
        }

        .nav-links li a {
          color: white;
          text-decoration: none;
          font-weight: 500;
          transition: color 0.3s ease; /* Smooth hover effect */
        }

        .btn {
          display: inline-block; /* Make it behave like a block but flow inline */
          background-color: #1abc9c;
          padding: 10px 20px; /* Slightly smaller padding */
          color: white;
          border: none;
          border-radius: 8px;
          text-decoration: none;
          font-weight: bold;
          text-align: center;
          cursor: pointer;
          transition: background-color 0.3s ease; /* Smooth hover effect */
        }

        .btn:hover {
          background-color: #16a085; /* Darker shade on hover */
        }

        /* --- Doctor Directory Specific Styles --- */

        .doctor-directory {
          padding: 50px 0; /* Add padding top and bottom */
        }

        .container {
          max-width: 1200px; /* Limit content width */
          margin: 0 auto; /* Center the container */
          padding: 0 20px; /* Add padding on the sides */
        }

        .doctor-directory h1 {
          text-align: center;
          font-size: 36px;
          color: #2c3e50; /* Dark blue color */
          margin-bottom: 15px;
        }

        .subheading {
          text-align: center;
          font-size: 18px;
          color: #555;
          margin-bottom: 40px;
        }

        .doctor-grid {
          display: grid;
          /* Create responsive columns */
          grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
          gap: 30px; /* Space between grid items */
        }

        .doctor-card {
          background-color: white;
          border-radius: 12px;
          box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Subtle shadow */
          display: flex; /* Use flexbox for card layout */
          flex-direction: column; /* Stack info vertically */
          transition: transform 0.3s ease, box-shadow 0.3s ease; /* Hover effects */
          border: 1px solid #e0e0e0; /* Add a light border */
        }

        .doctor-card:hover {
            transform: translateY(-5px); /* Slight lift on hover */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .doctor-info {
          padding: 25px;
          flex-grow: 1; /* Allow info section to grow */
          display: flex;
          flex-direction: column;
        }

        .doctor-info h2 {
          font-size: 22px;
          color: #2c3e50;
          margin-bottom: 8px;
        }

        .specialty {
          font-size: 16px;
          font-weight: bold;
          color: #1abc9c; /* Use the accent color */
          margin-bottom: 15px;
        }

        .description {
          font-size: 14px;
          color: #555;
          line-height: 1.6;
          margin-bottom: 15px;
          flex-grow: 1; /* Pushes contact info and button down */
        }

        .contact-info {
            font-size: 14px;
            color: #444;
            line-height: 1.5;
            margin-bottom: 20px;
            border-top: 1px solid #eee; /* Separator line */
            padding-top: 15px;
        }

        .contact-info strong {
            color: #2c3e50;
        }

        .doctor-info .btn {
          margin-top: auto; /* Push button to the bottom */
          align-self: flex-start; /* Align button to the left */
        }

        /* --- Optional Footer --- */
        .site-footer {
            background-color: #2c3e50;
            color: rgba(255, 255, 255, 0.8); /* Slightly lighter footer text */
            text-align: center;
            padding: 25px 0;
            margin-top: 60px; /* More space above footer */
            font-size: 14px;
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
          </ul>
        </nav>
    </header>

    <main class="doctor-directory">
        <div class="container">
            <h1>Your registration is successfully completed.</h1>
            <h1>Meet Our Specialists</h1>
            <p class="subheading">Dedicated professionals committed to your health.</p>

            <div class="doctor-grid">
                <!-- Doctor Card 1 -->
                <div class="doctor-card">
                    <div class="doctor-info">
                        <h2>Dr. Shah</h2>
                        <p class="specialty">Cardiologist</p>
                        
                        <p class="contact-info">
                            <strong>Email:</strong> e.carter@medical.care<br>
                            <strong>Phone:</strong> (+91)00000xxxxx 
                        </p>
                        <a href="Book_appointment.php" class="btn">Book Appointment</a>
                    </div>
                </div>

                <!-- Doctor Card 2 -->
                <div class="doctor-card">
                    <div class="doctor-info">
                        <h2>Dr. Patel</h2>
                        <p class="specialty">Orthopedic</p>
                       
                         <p class="contact-info">
                            <strong>Email:</strong> b.adams@medical.care<br>
                            <strong>Phone:</strong> (+91)00000xxxxx 
                        </p>
                        <a href="Book_appointment.php" class="btn">Book Appointment</a>
                    </div>
                </div>

                <!-- Doctor Card 3 -->
                <div class="doctor-card">
                    <div class="doctor-info">
                        <h2>Dr. Joshi</h2>
                        <p class="specialty">Neurologist</p>
                       
                         <p class="contact-info">
                            <strong>Email:</strong> s.chen@medical.care<br>
                            <strong>Phone:</strong> (+91)00000xxxxx 
                        </p>
                        <a href="Book_appointment.php" class="btn">Book Appointment</a>
                    </div>
                </div>

            </div> <!-- End Doctor Grid -->
        </div> <!-- End Container -->
    </main>

</body>
</html>