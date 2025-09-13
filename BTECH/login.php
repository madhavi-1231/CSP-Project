<!-- <?php
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student login</title>
    <link rel="stylesheet"href="style.css">
    <style>
        input{
            padding:7px;
            margin-bottom: 5px;;
            width:270px;
            border-radius: 5px;;
        }
        a{
            color:white;
        }
        button{
            padding:10px,10px;
        }
        .box{
            width:400px;
            height:400px;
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
    <a href="login.html">Login</a>
    <a href="contact.html">Contact</a>
  </div>
</div>

  <div class="center-box">
    <div class="box">
        <h3 style="color:white">User Login Form</h3>
        <form method="post" action="">
        <input type="text" name="username"placeholder="enter the username"><br>
        <input type="password" name="password"placeholder="enter the password"><br>
        <input type="submit" name="submit" value="LOGIN" style="width:70px;height:26px;">
        <div class="forgot">
           <a href="forgot.php">forgotpassword?</a>
           <a  href="registration.php">if New to the Website?SignUP?</a>
        </div>
         </form>
    </div>
    </div>
    // <?php
    //  if(isset($_POST['submit'])){
    //     $count=0;
    //     $res=mysqli_query($db,"SELECT * from `student` WHERE username='$_POST[username]' && Password='$_POST[password]';");
    //     $count=mysqli_num_rows($res);
    //     if($count==0){
    //         ?>
    //         <script>
    //             alert("username and password does not match");
    //             </script>
   // <!-- //     //<?php
    //     }
       // else{
          //  ?>
            <script>
            alert('You are successfully logged in');
                   // window.location.href = 'profile.php';

            </script>
          //  <?php
       // }
    // }

//?>   -->



     
<!-- </body>
</html> --> 
<?php
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Login</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #2c3e50; 
      color: white;
      display: flex;
      flex-direction: column;
      min-height: 100vh;

    }

    /* Navbar */
    .navbar {
      background: #000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      position: sticky;
      top: 0;
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
      color: #fff;
    }

    .nav-links a {
      color: #fff;
      text-decoration: none;
      margin: 0 12px;
      padding: 8px 14px;
      border-radius: 5px;
      transition: background 0.3s;
    }

    .nav-links a:hover {
      background:#e6c200;
      color:black;
    }

    .nav-links a.active {
      background:#e6c200;
      color:black;
    }

    /* Center Login Box */
    .center-box {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .box {
      background: #1e1e1e;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.5);
      width: 350px;
      text-align: center;
    }

    .box h3 {
      margin-bottom: 20px;
      color: #ECDFCC;
    }

    .box input[type="text"],
    .box input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: none;
      border-radius: 5px;
      outline: none;
      font-size: 14px;
    }

    .box input[type="submit"] {
      background: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 10px 20px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
    }

    .box input[type="submit"]:hover {
         background-color: #007BFF;
    }

    .forgot {
      margin-top: 15px;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .forgot a {
      
           color: #00c3ff;
      font-size: 14px;
      text-decoration: none;
    }

    .forgot a:hover {
      text-decoration: underline;
    }
    .navbar .nav-links a:hover,
  .navbar .nav-links a.active { background-color: #e6c200; }
  </style>
</head>
<body>

  <!-- Navbar -->
   <div class="navbar">
  <div class="logo">Student Support Hub</div>
  <div class="nav-links">
    <a href="index.html">Home</a>
    <a href="resources.html">Resources</a>
    <a href="internship.html">Internships</a>
    <a href="login.php"class="active">Login</a>
    <a href="logout.php">LogOut</a>
    <a href="contact.html">Contact</a>
  </div>
</div>



  <!-- Login Box -->
  <div class="center-box">
    <div class="box">
      <h3>User Login</h3>
      <form method="post" action="">
        <input type="text" name="username" placeholder="Enter username" required><br>
        <input type="password" name="password" placeholder="Enter password" required><br>
        <input type="submit" name="submit" value="LOGIN">
        <div class="forgot">
          <a href="forgot.php">Forgot password?</a>
          <a href="signup.php">New to the website? Sign Up</a>
        </div>
      </form>
    </div>
  </div>

<?php
if (isset($_POST['submit'])) {
    $res = mysqli_query($db, "SELECT * FROM `student` WHERE username='$_POST[username]' && password='$_POST[password]';");
    $count = mysqli_num_rows($res);
    if ($count == 0) {
        echo "<script>alert('❌ Username or Password is incorrect!');</script>";
    } else {
        echo "<script>alert('✅ You are successfully logged in!'); window.location.href='internship.html';</script>";
    }
}
?>  

</body>
</html>
