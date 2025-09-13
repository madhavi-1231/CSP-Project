<!-- <?php include "connection.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Page</title>
    <style>
      body{
        background-color:blue;
        margin:0;
    }
    .box{
        background-color:black;
        height:700px;
        width:400px;

    }
    .navbar {
  display: flex;
  justify-content: space-between;
  background-color:black;
  height: 80px;;
  align-items: center;
 padding-bottom: 20px;;
 padding-bottom: 20px;;
}

.navbar a {
  color: white;
  padding: 6px 12px; /* Reduced padding */
  text-decoration: none;
  text-align: center;
  border-radius: 6px;
  font-size: 14px; /* Optional: smaller font for a sleeker look */
}

.navbar a:hover {
  background-color: white;
  color: black;
}
h1{
    color:white;
}
.box1 {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh; /* Full viewport height */
  
}
a{
  text-decoration: none;;
}

.box2 {
  height:500px;
  width:450px;
  background-color:black;
  
  text-align: center;
  border-radius: 10px;;
  box-shadow: inset;
}
 input{
            padding:7px;
            margin-bottom: 10px;;
            width:270px;
            border-radius: 5px;;
        }
         button{
            border-radius: 5px;
            padding-left: 15px;;
            padding-right: 15px;
            padding-top: 10px;
            padding-bottom: 10px;;
        }
        h3{
            color:white;
        }

    </style>
</head>
<body>
   <div class="navbar">
  <div class="logo">Student Support Hub</div>
  <div class="nav-links">
    <a href="index.html">Home</a>
    <a href="resources.html">Resources</a>
    <a href="internship.html" class="active">Internships</a>
    <a href="signup.html">SignUp</a>
    <a href="login.php">Login</a>
    <a href="contact.html">Contact</a>
  </div>
</div>

    <div class="box1">
        <div class="box2">
            <h1>Library Management System</h1>
            <h3>User Registration Form</h3>
            <form method="POST">
                <input type="text" name="first" placeholder="First Name" required><br>
                <input type="text" name="last" placeholder="Last Name" required><br>
                <input type="text" name="user" placeholder="Username" required><br>
                <input type="password" name="pass" placeholder="Password" required><br>
                <input type="number" name="roll" placeholder="Roll No" required><br>
                <input type="email" name="email" placeholder="Email" required><br>
                <input type="tel" name="phone" placeholder="Phone No" required><br>
                <input type="submit" name="submit" value="SIGNUP" style="width:70px;height:26px;">
            </form>
        </div>
    </div>
    <?php
// if (isset($_POST['submit'])) {
//     mysqli_query($db, "INSERT INTO `student` 
//         VALUES (
//             '{$_POST['first']}',
//             '{$_POST['last']}',
//             '{$_POST['user']}',
//             '{$_POST['pass']}',
//             '{$_POST['roll']}',
//             '{$_POST['email']}',
//             '{$_POST['phone']}'
//         )");

    //?>
    <script>
        alert("Registration is successful");
        window.location.href = 'login.php';
    </script>
    <?php
//}
?>


</body>
</html> -->
<?php include "connection.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Page</title>
  <style>
    body {
      background:  #2c3e50; 
      color: white;
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      background-color: #111;
      height: 60px; /* Reduced height */
      align-items: center;
      padding: 0 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }

    .logo {
      color: #fff;
      font-size: 18px;
      font-weight: bold;
    }

    .nav-links a {
      color: white;
      padding: 8px 14px;
      text-decoration: none;
      border-radius: 6px;
      font-size: 14px;
      transition: 0.3s;
    }

    .nav-links a:hover {
      background-color:#e6c200; ;
      color: black;
    }

    .nav-links a.active {
      background-color:#e6c200;
      color:black;
    }

    /* Center box */
    .box1 {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 60px); /* Adjust for navbar */
    }

    .box2 {
      width: 420px;
      background-color: #000;
      text-align: center;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.6);
    }

    h1 {
      color: #fff;
      font-size: 22px;
      margin-bottom: 10px;
    }

    h3 {
      color: #ccc;
      margin-bottom: 20px;
    }

    input {
      padding: 10px;
      margin-bottom: 12px;
      width: 90%;
      border-radius: 6px;
      border: none;
      outline: none;
      font-size: 14px;
    }

    input[type="submit"] {
      background-color: #007bff;
      color: white;
      font-weight: bold;
      width: 40%;
      cursor: pointer;
      transition: 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="logo" style="color:#e6c200;">Student Support Hub</div>
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="resources.html">Resources</a>
      <a href="internship.html">Internships</a>
      <a href="signup.html"class="active">SignUp</a>
      <a href="login.php">Login</a>
      <a href="contact.html">Contact</a>
    </div>
  </div>

  <div class="box1">
    <div class="box2">
      <h3 style="color:#e6c200;">Registration Form</h3>
      <form method="POST">
        <input type="text" name="first" placeholder="First Name" required><br>
        <input type="text" name="last" placeholder="Last Name" required><br>
        <input type="text" name="user" placeholder="Username" required><br>
        <input type="password" name="pass" placeholder="Password" required><br>
        <input type="number" name="roll" placeholder="Roll No" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="tel" name="phone" placeholder="Phone No" required><br>
        <input type="submit" name="submit" value="SIGNUP">
      </form>
    </div>
  </div>

  <?php
  if (isset($_POST['submit'])) {
      mysqli_query($db, "INSERT INTO `student` 
          VALUES (
              '{$_POST['first']}',
              '{$_POST['last']}',
              '{$_POST['user']}',
              '{$_POST['pass']}',
              '{$_POST['roll']}',
              '{$_POST['email']}',
              '{$_POST['phone']}'
          )");

      echo "<script>
          alert('Registration is successful');
          window.location.href = 'login.php';
      </script>";
  }
  ?>
</body>
</html>
