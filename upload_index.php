<?php include "upload.php";?>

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
  text-align:center;
  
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
  <h1>Appointment booked successfully</h1>
  <section class="hero">
    <div class="hero-content">
      <h1>Upload file </h1>
      <form action="" method="post" enctype="multipart/form-data">
    <div>
    <input type="file" name="fileUpload" id="chooseFile"><br><br>
    <button class="btn" type="submit" name="submit" >Upload File</button>
</div>
</form>
    </div>
  </section>

  
</body>
</html>

<!-- Display response messages -->
<?php if(!empty($resMessage)) { 
   
    echo "<div style='
        display: flex;
        justify-content: center;
        align-items: center;
        margin-up:1px;
        font-size: larger;
        font-weight: bold;
    '>
        {$resMessage['message']}
    </div>";
}
?>