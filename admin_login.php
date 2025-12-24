<html>
<head>
  <title>Doctor Appointment</title>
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
h1{
    margin-left:500px;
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
      
    

<form action=<?php echo $_SERVER['PHP_SELF']; ?> method="post">
<div>
           
<label for="email">Email:</label>
<input type="text" id="email" name="email"/>
</div><br></br>
<div>
<label for="pass">Password:</label>
<input type="password" id="pass" name="pass"/>
</div><br></br>

<button class="btn" type="submit">Login</button>
<button class="btn" type="reset">Clear</button>
</form>
</div>
  </section> 
</body>
</html>
<?php


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
session_start();

    if (isset($_POST["email"]) and isset($_POST["pass"])) {
        $email = $_POST["email"];
        $password = $_POST["pass"];
        if($email=='')
        {
           echo"<h1>'Please enter your email'</h1>" ;
        }
        if($password=='')
        {
           echo"<h1>'Please enter your password'</h1>" ;
        }
        if ($email == "nvn@gmail.com" and $password == "123") {
            $_SESSION[$uname] = "nvn@gmail.com";
            $param = urlencode(base64_encode($_SESSION[$email]));
            header("Location:admin_read.php?email=$param");

        } if($email!='' && $password!='') {
            echo "<h1>Incorrect email and/or password. Please retry.</h1>";
        }
    } 
}
?>

<?php
if (isset($_GET['msg'])) {
    echo "<h1>{$_GET['msg']}</h1>";
}
?>