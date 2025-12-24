<?php
// Include config file
require_once "config.php";

// Attempt select query execution
$sql = "SELECT * FROM patient_registration";
if ($result = mysqli_query($link, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        echo "<head>";
        echo "<style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: sans-serif;
            }
            body {
                background-color: white;
                font-size: 16px;
            }
            .navbar {
                display: flex;
                justify-content: space-between;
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
                gap: 20px;
            }
            .nav-links li a {
                color: white;
                text-decoration: none;
                font-weight: 500;
            }
            .hero {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 80vh;
                background: url('https://images.unsplash.com/photo-1588776814546-ec0eac262b26') center/cover no-repeat;
                color: white;
                text-align: center;
                padding: 20px;
            }
            .hero-content {
                background-color: rgba(0, 0, 0, 0.6);
                padding: 40px;
                border-radius: 12px;
            }
            .hero h1 {
                font-size: 36px;
                margin-bottom: 20px;
            }
            .hero p {
                font-size: 18px;
                margin-bottom: 30px;
            }
            .btn {
                background-color: #1abc9c;
                padding: 12px 24px;
                color: white;
                border: none;
                border-radius: 8px;
                text-decoration: none;
                font-weight: bold;
            }
            input {
                height: 5%;
            }
            label {
                font: 28px 'Times New Roman';
            }

            /* Table Styles */
            table {
                width: 100%;
                border:  2px solid  black;
                margin-top: 20px;
                font-size: 18px;
                text-align: left;
                background-color:white;
            }

            th, td {
                padding: 12px;
                border: 2px solid black;
                text-align: center;
            }

            th {
                color: white;
                font-size: 20px;
            }
            thead {
                background-color: black;
            }

            td {
                font-size: 18px;
            }
        </style>";
        echo "</head>";
        echo "<body>";
        echo "<header>";
        echo "<nav class='navbar'>";
        echo "<div class='logo'>Medical Care</div>";
        echo "<ul class='nav-links'>";
        echo "<li><a href='index.php'>Home</a></li>";
        echo "<li><a href='login1.php'>Login</a></li>";
        echo "</ul>";
        echo "</nav>";
        echo "</header>";

        echo "<section class='hero'>";
        echo "<div class='hero-content'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Name</th>";
        echo "<th>Age</th>";
        echo "<th>Contact</th>";
        echo "<th>Address</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['age'] . "</td>";
            echo "<td>" . $row['contact'] . "</td>";
            echo "<td>" . $row['address'] . "</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
        echo "</section>";
        echo "</body>";

        // Free result set
        mysqli_free_result($result);
    } else {
        echo '<em>No records were found.</em>';
    }
} else {
    echo "Oops! Something went wrong. Please try again later.";
}

// Close connection
mysqli_close($link);
?>