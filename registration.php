<?php
// Enable error reporting FOR DEBUGGING ONLY (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1); // Try to force error display

// --- Database Configuration ---
// IMPORTANT: Ensure this path is correct and config.php works
require_once "config.php";

// Check if $link was successfully created in config.php
if (!isset($link) || $link === false) {
    // Log the error securely, don't expose details to users in production
    error_log("Database connection failed in config.php.");
    // Display a generic error message to the user
    die("A critical error occurred connecting to the database. Please contact support.");
}

// --- Constants for Validation Messages ---
const NAME_REQUIRED = 'Please enter your name';
const CONTACT_REQUIRED = 'Please enter your contact number';
const CONTACT_INVALID = 'Please enter a valid 10-digit contact number';
const AGE_REQUIRED = 'Please enter your age';
const AGE_INVALID = 'Please enter a valid age (numeric, non-negative)';
const ADDRESS_REQUIRED = 'Please enter your address';
//const PATIENT_ID_REQUIRED = 'Please enter your Patient ID';

// --- Initialize Variables ---
$errors = [];
$inputs = [];

// --- Process Form Submission ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // --- Patient ID Validation ---
   // --- Name Validation ---
    $name_input = filter_input(INPUT_POST, 'name');
    $inputs['name'] = $name_input;
    $name = '';
    if ($name_input === null || trim($name_input) === '') {
        $errors['name'] = NAME_REQUIRED;
    } else {
        $name = trim(strip_tags($name_input));
         if ($name === '') {
             $errors['name'] = NAME_REQUIRED;
        }
    }

    // --- Age Validation ---
    $age_input = filter_input(INPUT_POST, 'age');
    $inputs['age'] = $age_input;
    $age = null;
    if ($age_input === null || trim($age_input) === '') {
        $errors['age'] = AGE_REQUIRED;
    } else {
        $age_trimmed = trim($age_input);
        // Validate as a non-negative integer
        $age_validated = filter_var($age_trimmed, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($age_validated === false) { // Includes non-numeric and negative values
             $errors['age'] = AGE_INVALID;
        } else {
            $age = $age_validated;
        }
    }

    // --- Contact Validation ---
    $contact_input = filter_input(INPUT_POST, 'contact');
    $inputs['contact'] = $contact_input;
    $contact = '';
    if ($contact_input === null || trim($contact_input) === '') {
        $errors['contact'] = CONTACT_REQUIRED;
    } else {
        $contact_trimmed = trim($contact_input);
        // Keep only digits and check length
        $contact_digits_only = preg_replace('/[^0-9]/', '', $contact_trimmed);
        if (!preg_match('/^[0-9]{10}$/', $contact_digits_only)) {
            $errors['contact'] = CONTACT_INVALID;
        } else {
            $contact = $contact_digits_only; // Use the 10-digit string
        }
    }

    // --- Address Validation ---
    $address_input = filter_input(INPUT_POST, 'address');
    $inputs['address'] = $address_input;
    $address = '';
    if ($address_input === null || trim($address_input) === '') {
        $errors['address'] = ADDRESS_REQUIRED;
    } else {
        // Allow basic tags maybe? Or strip all? Using strip_tags for safety.
        $address = trim(strip_tags($address_input));
         if ($address === '') {
             $errors['address'] = ADDRESS_REQUIRED;
        }
    }


    // --- Database Insertion (Proceed only if NO validation errors) ---
    if (empty($errors)) {

        // Prepare INSERT statement - Double-check table and column names!
        $sql = "INSERT INTO patient_registration ( name, age, contact, address) VALUES ( ?, ?, ?, ?)";

        // Prepare the statement
        if ($stmt = mysqli_prepare($link, $sql)) {

            // Bind parameters - CRITICAL: Verify types match your DB schema!
            // "s" = string, "i" = integer, "d" = double, "b" = blob
            // Common assumption: patient_id(string), name(string), age(integer), contact(string), address(string) -> "sisss"
            // *** IF patient_id IS AN INTEGER IN YOUR DB, USE "iisss" ***
            mysqli_stmt_bind_param($stmt, "siis", $param_name, $param_age, $param_contact, $param_address);

            // Set parameter values from validated data
            //$param_patient_id = $patient_id;
            $param_name = $name;
            $param_age = $age;
            $param_contact = $contact;
            $param_address = $address;

            // Execute the statement
            if (mysqli_stmt_execute($stmt)) {
                // SUCCESS: Redirect to display page
                header("Location: display.php"); // Ensure this filename is correct
                exit(); // Terminate script after redirect

            } else {
                // EXECUTION FAILED: Log the specific MySQL error and show generic message
                error_log("MySQLi Execute Error: " . mysqli_stmt_error($stmt) . " SQL: " . $sql);
                $errors['db_error'] = "Registration failed due to a server error. Please try again later.";
            }
            // Close the statement
            mysqli_stmt_close($stmt);

        } else {
             // PREPARATION FAILED: Log the specific MySQL error and show generic message
             error_log("MySQLi Prepare Error: " . mysqli_error($link) . " SQL: " . $sql);
             $errors['db_error'] = "Registration failed due to a server configuration issue. Please try again later.";
        }

    } // End of database insertion block

    // Close DB connection if it was successfully opened (optional here as script might end)
    if (isset($link) && $link !== false) {
       mysqli_close($link);
    }

} // End of form processing block (if POST request)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Appointment - Registration</title>
   <style>
    /* --- CSS STYLES (UNCHANGED as requested) --- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: sans-serif;
    }
    body { background-color:white; }
    .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background-color: #2c3e50; color: white; }
    .logo { font-size: 24px; font-weight: bold; }
    .nav-links { list-style: none; display: flex; gap: 20px; }
    .nav-links li a { color: white; text-decoration: none; font-weight: 500; }
    .hero { display: flex; align-items: center; justify-content: center; min-height: 80vh; background: url('https://images.unsplash.com/photo-1588776814546-ec0eac262b26') center/cover no-repeat; color: white; text-align: center; padding: 20px; }
    .hero-content { background-color: rgba(0, 0, 0, 0.7); padding: 40px; border-radius: 12px; max-width: 600px; width: 90%; }
    .hero h1 { font-size: 36px; margin-bottom: 20px; }
    .hero p { font-size: 18px; margin-bottom: 30px; }
    .btn { background-color: #1abc9c; padding: 12px 24px; color: white; border: none; border-radius: 8px; text-decoration: none; font-weight: bold; cursor: pointer; font-size: 16px; display: inline-block; margin-top: 10px; transition: background-color 0.3s ease;}
    .btn:hover { background-color: #16a085; }
    .form-group { margin-bottom: 20px; text-align: left; } /* Slightly reduced margin */
    .form-group label { display: block; margin-bottom: 8px; font: 22px 'Times New Roman', Times, serif; font-weight: bold; } /* Added bold */
    .form-group input[type="text"],
    .form-group input[type="tel"], /* Added type=tel */
    .form-group textarea {
        width: 100%;
        padding: 12px; /* Increased padding */
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
        background-color: #fdfdfd; /* Slightly off-white background */
        color: #333;
    }
     .form-group textarea { min-height: 80px; resize: vertical; }
    .form-group small { color: #ffcc00; /* Changed error color to yellow */ font-weight: bold; display: block; margin-top: 5px; font-size: 14px; }
    .form-group input.error, .form-group textarea.error { border-color: #ffcc00; background-color: #fff9e6; } /* Style invalid inputs */
    /* Display general DB error if exists */
    .db-error-message { color: #e74c3c; background-color: rgba(255, 255, 255, 0.9); padding: 10px; border-radius: 5px; font-weight: bold; margin-bottom: 15px; text-align: center; border: 1px solid #e74c3c;}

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
      <h1>Registration</h1>
      <p>Patient Information</p>

      <!-- Display general DB error if any occurred during processing -->
       <?php if (!empty($errors['db_error'])): ?>
           <p class="db-error-message"><?php echo htmlspecialchars($errors['db_error']); ?></p>
       <?php endif; ?>

     <!-- Make sure action points to the current file -->
     <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>

      

        <div class="form-group">
            <label for="name">Patient Name:</label>
             <!-- Added placeholder -->
            <input type="text" id="name" name="name" placeholder="Enter patient's full name"
                   value="<?php echo htmlspecialchars($inputs['name'] ?? '', ENT_QUOTES); ?>"
                   class="<?php echo isset($errors['name']) ? 'error' : ''; ?>" required>
            <small><?php echo $errors['name'] ?? ''; ?></small>
        </div>

        <div class="form-group">
            <label for="age">Age:</label>
            <!-- Added placeholder -->
            <input type="text" id="age" name="age" inputmode="numeric" pattern="[0-9]*" placeholder="Enter age in years"
                   value="<?php echo htmlspecialchars($inputs['age'] ?? '', ENT_QUOTES); ?>"
                   class="<?php echo isset($errors['age']) ? 'error' : ''; ?>" required>
            <small><?php echo $errors['age'] ?? ''; ?></small>
        </div>

        <div class="form-group">
            <label for="contact">Phone (10 digits):</label>
            <!-- Added placeholder -->
            <input type="tel" id="contact" name="contact" maxlength="10" pattern="[0-9]{10}" inputmode="tel" placeholder="Enter 10-digit mobile number"
                   value="<?php echo htmlspecialchars($inputs['contact'] ?? '', ENT_QUOTES); ?>"
                   class="<?php echo isset($errors['contact']) ? 'error' : ''; ?>" required>
            <small><?php echo $errors['contact'] ?? ''; ?></small>
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <!-- Added placeholder -->
            <textarea id="address" name="address" rows="3" placeholder="Enter full address"
                      class="<?php echo isset($errors['address']) ? 'error' : ''; ?>" required><?php echo htmlspecialchars($inputs['address'] ?? '', ENT_QUOTES); ?></textarea>
            <small><?php echo $errors['address'] ?? ''; ?></small>
        </div>

        <button type="submit" class="btn">Submit Registration</button>

    </form>

    </div>
  </section>
</body>
</html>