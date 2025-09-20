<?php
session_start();

// Use MySQLi to connect to the database
require("conection/connect.php");

$msg = "";

if (isset($_POST['btn_log'])) {
    // Get user input
    $uname = $_POST['unametxt'];
    $pwd = $_POST['pwdtxt'];
    
    // Sanitize user input to prevent SQL injection
    $uname = mysqli_real_escape_string($connection, $uname);
    $pwd = mysqli_real_escape_string($connection, $pwd);

    // Prepare SQL query to check for user credentials
    $sql = "SELECT * FROM users_tbl WHERE username='$uname' AND password='$pwd'";
    
    // Execute the query
    $result = mysqli_query($connection, $sql);
    
    // Count the number of matching rows
    $count = mysqli_num_rows($result);
    
    if ($count > 0) {
        // Fetch the user's data
        $row = mysqli_fetch_assoc($result);
        
        if ($row['type'] == 'admin') {
            $msg = "Login successful! Admin access granted.";  
        } else {
            // Redirect to a different page for non-admin users
            header("location: everyone.php");
            exit();
        }
    } else {
        // If login fails, display an error message
        $msg = "Invalid login credentials, please try again!";
    }
}

// Close the database connection
mysqli_close($connection);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"/>
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css.map"/>
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css"/>
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"/>
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css.map"/>
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.min.css"/>
<script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="bootstrap/js/bootstrap.js"></script>
<script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
<link rel="stylesheet" type="text/css" href="css/login.css" />
<title>EA Soft Lab | College Management System</title>
</head>

<body>
	<div class="container">
    	<div class="container2">
    		<div class="h1_pos">
    			<h1>EA Soft Lab - College Management System</h1>
    		</div><br><br><br>
    		<form method="post">
                    <input type="text" class="form-control" name="unametxt" placeholder="Username" title="Enter username here" /><br>
                    <input type="password" class="form-control" name="pwdtxt" placeholder="Password" title="Enter username here" /><br>
    		<input type="submit" href="#" class="btn btn-default" name="btn_log" value="Sign in" style="float: right;"/>
    		<div class="about_pos">
                    <a href="AboutManagement.php" style="text-decoration:none; color: silver">About management</a>
    		</div>
    		</form>
    	</div>
    </div>
	
        <h2 style="color: #3a28a5; text-align: center;">
            <?php echo $msg; ?>
        </h2>    
</body>
</html>