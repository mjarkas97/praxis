<?php
session_start();

define( '__ROOT__', dirname(__FILE__, 3) ); 


require_once( __ROOT__ . '/htdocs/db/DBUtil.php');
require_once( __ROOT__ . '/htdocs/classes/lib.php');
require_once( __ROOT__ . '/htdocs/classes/input.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    

    $user_id = $_SESSION['userid'];
    
   
    if(!empty($_POST['uid']) ) {    
        $user_id = Input::int($_POST['uid']);
    } 

    if(empty($_GET['e_id']))
    {
        redirect("/dashboard.php?edit=true&error=Ungültige Operation on Update Entry!");
    }

    try {

        if(!empty($_POST)) {
            $entry_id                = Input::str(filter_var($_GET['e_id'], FILTER_SANITIZE_STRING));
            $date                    = Input::checkEmpty($_POST['date']);
            $weight                  = Input::float($_POST['weight']);
            $bloodpressure_systolic  = Input::float($_POST['bloodpressure_systolic']);
            $bloodpressure_diastolic = Input::float($_POST['bloodpressure_diastolic']);
            $puls                    = Input::float($_POST['puls']);
            $status                  = Input::str($_POST['status']);
            $bmi                     = Input::float($_POST['bmi']);

        }
        
        DBUtil::insertEntry($entry_id, $date, $weight, $bloodpressure_systolic, $bloodpressure_diastolic, $puls, $status, $bmi, $user_id);
   
    } catch (Exception $e) {
        redirect("/dashboard.php?edit=true&error=".$e->getMessage());
    }

} else {        
    redirect("/dashboard.php?error=Diese Seite ist derzeit nicht verfügbar. Bitte informieren Sie den Admin!");
}

redirect("/dashboard.php?uid=$user_id");

