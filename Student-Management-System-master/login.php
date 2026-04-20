<?php
session_start();
include_once 'database.php';
$message = '';
if (isset($_POST['submit'])) {
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $sql = "SELECT * FROM user WHERE email ='".$email."' and password = '".$password."' ";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
// output data of each row
    while($row = $result->fetch_assoc()) {
      $_SESSION['role'] = $row['role'];
      $_SESSION['user'] = $row['fname']." ".$row['lname'];
    }
    $role_table = strtolower($_SESSION['role']);
    $sql2 = "SELECT * FROM `".$role_table."` WHERE `email` ='".$email."'";
    $result2 = $conn->query($sql2);
    if ($result2->num_rows > 0) {
      while($row2 = $result2->fetch_assoc()) {
        $_SESSION['user'] = $row2['fname']." ".$row2['lname'];
//$_SESSION['uid'] = $row2['pid'];
        if($_SESSION['role']=='Student'){
          $_SESSION['uid']=$row2['sid'];
        }else if($_SESSION['role']=='Parent'){
          $_SESSION['uid']=$row2['pid'];
        }else if($_SESSION['role']=='Teacher'){
          $_SESSION['uid']=$row2['tid'];
        }
      }
    }
    header("Location:./");
  }else{
    $message = "<p style='width:100%;text-align;center'>Incorrect username or password</p>";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login</title><title>Admin Dashboard</title><link rel="icon" href="../img/favicon2.png">
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap -->
  <link href="assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="assets/vendors/nprogress/nprogress.css" rel="stylesheet">
  <!-- iCheck -->
  <link href="assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
  <!-- Custom Theme Style -->
  <link href="assets/css/custom.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/custom.css">


  
  <style>
  body.login {
    background: url("assets/images/image.webp") no-repeat center center fixed !important;
    background-size: cover !important;
  }

 
 /* Body par background image lagane ke liye */
/* 1. Page Setup & Centering */
/* 1. Background Setup */
body.login {
    background: url("assets/images/image.webp") no-repeat center center fixed !important;
    background-size: cover !important;
    margin: 0;
    padding: 0;
    height: 100vh;
    width: 100vw;
    overflow: hidden; /* Scrollbar bilkul khatam */
}

/* 2. Centering & Glass Box - Sabse Important Part */
.login_content {
    /* Form ko center karne ka sabse pakka tarika */
    position: fixed !important; 
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    
    /* Design jaisa 1st photo mein hai */
    background: rgba(255, 255, 255, 0.1) !important;
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 25px;
    padding: 40px;
    width: 360px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    z-index: 9999; /* Taaki ye sabke upar dikhe */
}

/* 3. Heading */
.login_content h1 {
    color: white !important;
    text: bold;
    text-shadow: none !important;
    font-size: 26px;
    margin-bottom: 25px;
}

/* 4. Input Fields (Bottom Line Only) */
.login_content form input[type="text"], 
.login_content form input[type="password"],
.login_content form input[type="email"] {
    background: transparent !important;
    border: none !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.6) !important;
    color: white !important;
    width: 100% !important;
    padding: 10px 0 !important;
    margin-bottom: 20px !important;
    outline: none !important;
    box-shadow: none !important;
}

/* 5. Pill Shaped Button (White) */
.login_content form input[type="submit"], .btn-default {
    width: 100% !important;
    background: white !important;
    color: black !important;
    border-radius: 40px !important;
    padding: 12px !important;
    font-weight: bold !important;
    border: none !important;
    margin-top: 15px !important;
    float: none !important;
    cursor: pointer;
}

/* Links color */
.login_content a, .reset_pass {
    color: white !important;
    text-decoration: none;
    font-size: 13px;
}

/* College Management System text ke liye */
.college-title { 
    color: #FF0000 !important; /* White color ke liye (ya jo color aapko chahiye) */
    font-weight: 800 !important; /* Extra Bold karne ke liye */
    font-size: 1.2rem; /* Size badhane ke liye */
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); /* Visibility badhane ke liye shadow */
    margin-bottom: 10px;
    display: block;
}


/* Purane code mein ise add karein ya replace karein */
.text-center h2 {
    color: #00ffcc !important; /* Cyan color (Aap apni pasand ka color code yahan daal sakte hain) */
    font-weight: 800 !important; /* Text ko extra bold karne ke liye */
    font-size: 24px !important;
    text-transform: uppercase; /* Professional look ke liye sare letters bade */
    letter-spacing: 1px;
    margin-bottom: 20px;
    text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5); /* Visibility badhane ke liye */
}

/* Icon (fa-institution) ka color alag se set karne ke liye */
.text-center h2 i {
    color: #ffffff !important; /* Icon ko white rakhne ke liye */
    margin-right: 10px;
}

</style>





</head>
<body class="login">
  <div>
    <a class="hiddenanchor" id="signup"></a>
    <a class="hiddenanchor" id="signin"></a>
    <div class="login_wrapper">
      <div class="animate form login_form">
        <div class="text-center">
          <h2><i class="fa fa-institution"></i> College Management System</h2>
        </div>
        <section class="login_content">
          <form  method="post">
            <h1>Login Form</h1>
            <div class="form-group has-feedback">
              <?php echo $message; ?>
              <input name="email" type="email" class="form-control" placeholder="Email">
            </div>
            <div class="form-group has-feedback">
              <input name="password" type="password" class="form-control" placeholder="Password">
            </div>
            <div class="row">
              <!-- /.col -->
              <div class="col-xs-12">
                <button name="submit" value="submit" type="submit" class="btn btn-success btn-block btn-flat">Sign In</button>
              </div>
              <!-- /.col -->
              <div>
                <p>©<?php echo date('Y'); ?> All Rights Reserved. College management system</p>
              </div>
            </div>
          </form>
        </section>
      </div>
    </div>
  </div>
</body>