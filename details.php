<?php
require_once "config.php";

// Constants for error messages
const NAME_REQUIRED = 'Please enter your name';
const SPECIALIST_REQUIRED = 'Please enter your speciality';
const CONTACT_REQUIRED = 'Please enter your contact number';
const CONTACT_INVALID = 'Please enter a valid 10-digit contact number';
const DOCTOR_ID_REQUIRED = 'Please enter your ID';

$errors = [];
$inputs = [];
$show_success_message = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize and validate doctor_id
    $doctor_id = filter_input(INPUT_POST, 'doctor_id', FILTER_SANITIZE_STRING);
    $inputs['doctor_id'] = $doctor_id;

    if ($doctor_id !== null) {
        $doctor_id = trim($doctor_id);
        if ($doctor_id === '') {
            $errors['doctor_id'] = DOCTOR_ID_REQUIRED;
        }
    } else {
        $errors['doctor_id'] = DOCTOR_ID_REQUIRED;
    }

    // Sanitize and validate name
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $inputs['name'] = $name;

    if ($name !== null) {
        $name = trim($name);
        if ($name === '') {
            $errors['name'] = NAME_REQUIRED;
        }
    } else {
        $errors['name'] = NAME_REQUIRED;
    }

    // Sanitize and validate speciality
    $speciality = filter_input(INPUT_POST, 'speciality', FILTER_SANITIZE_STRING);
    $inputs['speciality'] = $speciality;

    if ($speciality !== null) {
        $speciality = trim($speciality);
        if ($speciality === '') {
            $errors['speciality'] = SPECIALIST_REQUIRED;
        }
    } else {
        $errors['speciality'] = SPECIALIST_REQUIRED;
    }

    // Sanitize and validate contact
    $contact = filter_input(INPUT_POST, 'contact', FILTER_SANITIZE_STRING);
    $inputs['contact'] = $contact;
    $contact = $contact ? trim($contact) : '';

    if ($contact === '') {
        $errors['contact'] = CONTACT_REQUIRED;
    } elseif (!preg_match('/^[0-9]{10}$/', $contact)) {
        $errors['contact'] = CONTACT_INVALID;
    }

    // If no errors, insert into database
    if (empty($errors)) {
        $sql = "INSERT INTO doctor_schedule (doctor_id, name, speciality, contact) VALUES (?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            // Set parameters
            $param_doctor_id = $inputs['doctor_id'];
            $param_name = $inputs['name'];
            $param_speciality = $inputs['speciality'];
            $param_contact = $inputs['contact'];

            // Bind variables
            mysqli_stmt_bind_param($stmt, "ssss", $param_doctor_id, $param_name, $param_speciality, $param_contact);

            // Execute
            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }
        }
    }
}

// Close connection
mysqli_close($link);
?>

<html>
<head>  
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: sans-serif;
    }
    body {
        background-color: white;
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
        width: 400px;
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
        cursor: pointer;
    }
    input {
        width: 100%;
        padding: 10px;
        margin-top: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }
    label {
        font-size: 18px;
        font-weight: bold;
    }
    small {
        color: #ff8080;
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
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Doctor Login</h1>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
            <div>
                <label for="doctor_id">Doctor ID:</label>
                <input type="text" name="doctor_id" id="doctor_id" placeholder="Doctor ID" 
                    value="<?php echo htmlspecialchars($inputs['doctor_id'] ?? ''); ?>">
                <small><?php echo $errors['doctor_id'] ?? ''; ?></small>
            </div>

            <div>
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" placeholder="Full Name" 
                    value="<?php echo htmlspecialchars($inputs['name'] ?? ''); ?>">
                <small><?php echo $errors['name'] ?? ''; ?></small>
            </div>

            <div>
                <label for="speciality">Speciality:</label>
                <input type="text" name="speciality" id="speciality" placeholder="Speciality"
                    value="<?php echo htmlspecialchars($inputs['speciality'] ?? ''); ?>">
                <small><?php echo $errors['speciality'] ?? ''; ?></small>
            </div>

            <div>
                <label for="contact">Contact:</label>
                <input type="text" name="contact" id="contact" placeholder="Contact Number"
                    value="<?php echo htmlspecialchars($inputs['contact'] ?? ''); ?>">
                <small><?php echo $errors['contact'] ?? ''; ?></small>
            </div>

            <button class="btn" type="submit">Login</button>
        </form>
    </div>
</section>

</body>
</html>
