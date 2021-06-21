<?php
session_start();

define( '__ROOT__', dirname(__FILE__, 2) ); 

require_once( __ROOT__ . '/htdocs/classes/lib.php');
require_once( __ROOT__ . '/htdocs/db/DBUtil.php');

if(!isLoggedIn()) {
  redirect("./login.php");
} 


$_SESSION['site_title'] = "Profil";

?>

<!DOCTYPE html>

<html>
  
  <?php echo render_head(); ?>

  <body>
    
    <div class="container">
    
      <?php
       
        echo render_header();
        
        if( isset($_GET['error']) ) { 
          echo getErrorMessage($_GET['error']); 
        }

        echo render_account();
        
      ?>

    </div>   
    
  </body>

</html>	