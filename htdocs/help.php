<?php 
session_start();

define( '__ROOT__', dirname(__FILE__, 2) ); 


require_once( __ROOT__ . '/htdocs/classes/lib.php');

$_SESSION['site_title'] = "Help";

?>

<!DOCTYPE html>
<html>

<?php echo render_head(); ?>


<body>
    

    <div class="container">

    <?php
            echo render_header();   
        ?>
    
      <div class="card p-5 "><h2 class="text-muted">Help</h2></div>
    
    </div>

</body>

</html>
	