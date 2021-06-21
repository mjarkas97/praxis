<?php
session_start();

define('__ROOT__', dirname(__FILE__, 2));


require_once(__ROOT__ . '/htdocs/classes/lib.php');

$_SESSION['site_title'] = "Dashboard";

?>

<!DOCTYPE html>
<html>

<?php echo render_head(); ?>


<body>


  <div class="container">

    <?php
      
      echo render_header();
      
      echo render_dashboard();

      if( isset($_GET['error']) ) { 
        echo getErrorMessage($_GET['error']); 
      }

    ?>

    
  </div>

</body>

</html>