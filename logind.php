<?php
require_once "config.php";
// Constants for error messages
// const NAME_REQUIRED = 'Please enter your name';
// const SPECIALIST_REQUIRED = 'Please enter your speciality';
const EMAIL_REQUIRED = 'Please enter your email';
const EMAIL_INVALID = 'Please enter a valid email';
const PASSWORD_REQUIRED = 'Please enter your password';
const PASSWORD_INVALID = 'Please enter a valid password';
const PASSWORD_LENGTH_INVALID = 'Password must have at least 8 characters';
const DOCTOR_ID_REQUIRED = 'Please enter your ID'; 

$errors = [];
$inputs = [];
$show_success_message = false; 

// if ($_SERVER["REQUEST_METHOD"] === "POST") {

//     $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING); 
//     $inputs['name'] = $name; 

//     if ($name !== null) {
//         $name = trim($name); 
//         if ($name === '') {
//             $errors['name'] = NAME_REQUIRED;
//         }
//        } else {
//          $errors['name'] = NAME_REQUIRED;
//     }

    // $speciality = filter_input(INPUT_POST, 'speciality', FILTER_SANITIZE_STRING); 
    // $inputs['speciality'] = $speciality; 

    // if ($speciality !== null) {
    //     $speciality = trim($speciality); 
    //     if ($speciality === '') {
    //         $errors['speciality'] = SPECIALIST_REQUIRED;
    //     }
    //    } else {
    //      $errors['speciality'] = SPECIALIST_REQUIRED;
    // }

    $doctor_id = filter_input(INPUT_POST, 'doctor_id', FILTER_SANITIZE_STRING); 
    $inputs['doctor_id'] = $doctor_id; 

    if ($doctor_id !== null) {
        $doctor_id = trim($doctor_id); 
        if ($doctor_id === '') {
            $errors['doctor_id'] =DOCTOR_ID_REQUIRED;
        }
       } else {
         $errors['doctor_id'] = DOCTOR_ID_REQUIRED;
       }
    
    $email_input = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL); // Get raw input
    $inputs['email'] = $email_input; 

    if ($email_input !== null) {
        $email_sanitized = filter_var($email_input, FILTER_SANITIZE_EMAIL); 

        if ($email_sanitized === '') {
             $errors['email'] = EMAIL_REQUIRED;
        } else {
            
            $email_validated = filter_var($email_sanitized, FILTER_VALIDATE_EMAIL);
            if ($email_validated === false) {
                $errors['email'] = EMAIL_INVALID;
            } else {
                $email = $email_validated; 
               }
        }
    } else {
        $errors['email'] = EMAIL_REQUIRED;
    }
   
    $password = filter_input(INPUT_POST, 'password'); 
    $inputs['password'] = $password; // Store input for repopulating form

    if ($password !== null) {
        $password = trim($password); // Trim whitespace
        if ($password === '') {
            $errors['password'] = PASSWORD_REQUIRED;
        }
        else if(strlen($password)<8){
            $errors['password']=PASSWORD_LENGTH_INVALID;
        }
        
    } 
   
    else {
        $errors['password'] = PASSWORD_REQUIRED;
    }

    // --- Email Validation ---
    
   
    // --- Check for Success ---
    if (empty($errors)) {

        $show_success_message = true;
        }
    
    // // Prepare an insert statement
    // $sql = "INSERT INTO doctor_login (doctor_id, email, password) VALUES ( ?, ?, ?)";
    // if ($stmt = mysqli_prepare($link, $sql)) {
    //     // Bind variables to the prepared statement as parameters
    //     mysqli_stmt_bind_param($stmt, "sss",$param_doctor_id, $param_email, $param_password);
    //     // Set parameters

    //     $param_doctor_id = $doctor_id;
    //     $param_email = $email_input;
    //     $param_password = $password;
       
    //     // Attempt to execute the prepared statement
    //     if (mysqli_stmt_execute($stmt)) {
    //         // Records created successfully. Redirect to landing page
    //         header("location: details.php");
    //         exit();
    //     } else {
    //         echo "Something went wrong. Please try again later.";
    //     }
    // }
    if (empty($errors)) {
      $show_success_message = true;
  
      // Prepare an insert statement
      $sql = "INSERT INTO doctor_login (doctor_id, email, password) VALUES ( ?, ?, ?)";
      if ($stmt = mysqli_prepare($link, $sql)) {
          // Bind variables to the prepared statement as parameters
          mysqli_stmt_bind_param($stmt, "sss", $param_doctor_id, $param_email, $param_password);
          // Set parameters
          $param_doctor_id = $doctor_id;
          $param_email = $email_input;
          $param_password = $password;
         
          // Attempt to execute the prepared statement
          if (mysqli_stmt_execute($stmt)) {
              // Records created successfully. Redirect to landing page
              
              header("location: details.php");
              exit();
          } else {
              echo "Something went wrong. Please try again later.";
          }
      }
  }
  
    // Close statement
   // mysqli_stmt_close($stmt);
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
  background-color:white;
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
input{
    height:5%;
}
label{
    font: 28px 'Time roman';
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
    <div>
            <h1>Login</h1>
        
        <?php if ($show_success_message) : ?>

            <section class="success-message">
                <!-- <h2> -->
                    <!-- Use htmlspecialchars for outputting user data -->
                    <!-- Thanks,<?php echo htmlspecialchars($name ?? ''); ?> you are Loged in successfully
                </h2> -->
                
                <ol>
                    <li>Check your email (<?php echo htmlspecialchars($email ?? ''); ?>) - Find the message sent from support@ourorganization.net</li>
                  <li>Click to confirm - Click on the link in the email to confirm your email address.</li>
                  <a class="btn" href="registration.php">registration</a>
                </ol>
            </section>

        <?php else : ?>

            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
               
                <div>
                    
                <div>
                    <label for="doctor_id">Doctor ID:</label>
                    <!-- Use htmlspecialchars for outputting user data into value attribute -->
                    <input type="text" name="doctor_id" id="doctor_id" placeholder="Full Name"
                           value="<?php echo htmlspecialchars($inputs['doctor_id'] ?? ''); ?>">
                    <small><?php echo $errors['doctor_id'] ?? ''; ?></small>
                </div><br></br>
                
                <div>
                    <label for="email">Email:</label>
                     <!-- Use htmlspecialchars for outputting user data into value attribute -->
                    <input type="text" name="email" id="email" placeholder="Email Address"
                           value="<?php echo htmlspecialchars($inputs['email'] ?? ''); ?>">
                    <small><?php echo $errors['email'] ?? ''; ?></small>
                </div><br></br>
                <div>
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" placeholder="Password">
                    <small><?php echo $errors['password'] ?? ''; ?></small> <!-- Display password error -->
                </div><br></br>
                
                <button class="btn" type="submit">Login</button>
            </form>

        <?php endif; ?>
        </div>

</div>
</section>

      </body>
      </html>