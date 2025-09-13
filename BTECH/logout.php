<?php
session_start(); // Start the session

// Destroy all session variables
session_unset();
session_destroy();

// Redirect to login page
echo "<script>
        alert('You have been logged out successfully.');
        window.location.href = 'login.php';
      </script>";
exit();
?>
