<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    include("login.php");
    exit;
}

// Redirect to appropriate dashboard based on user type
if(!isset($_GET['page']) || $_GET['page'] == '') {
    if(isset($_SESSION['user_type_id']) && $_SESSION['user_type_id'] == 1) {
        header("Location: index.php?page=admin/dashboard");
    } else {
        header("Location: index.php?page=user_dashboard");
    }
    exit;
}

include("header.php");

?>

<?php 
  if(isset($_GET['page']) && $_GET['page'] !=='')
  {
      $page=$_GET['page'];
              
          include($page.".php");
          
  }
  else {
       include("home.php");
  }
  
?>

<?php

 include("footer.php"); 


    ?>
