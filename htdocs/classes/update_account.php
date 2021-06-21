<?php
session_start();

define( '__ROOT__', dirname(__FILE__, 3) ); 


require_once( __ROOT__ . '/htdocs/db/DBUtil.php');
require_once( __ROOT__ . '/htdocs/classes/lib.php');
require_once( __ROOT__ . '/htdocs/classes/input.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	
    $user_id = $_SESSION['userid'];



    $updatePatientData = false;

    if(isPatient()) {
        $updatePatientData = true;
    }
    else if(isAssistent() || isDoctor()) {

        if(!empty($_POST['uid'])) {    
            
            if($user_id !== Input::int($_POST['uid'])) {
                $updatePatientData = true;
            }

            $user_id = Input::int($_POST['uid']);
            
        } 

    }


    try {

        $username     = Input::checkEmpty($_POST['Benutzername']);
        $username     = Input::str($_POST['Benutzername']);
        
        $first_name   = Input::checkEmpty($_POST['Vorname']);
        $first_name   = Input::str($_POST['Vorname']);
        
        $last_name    = Input::checkEmpty($_POST['Name']);
        $last_name    = Input::str($_POST['Name']);
        
        $street       = Input::str($_POST['Straße']);
        
        $house_number = Input::int($_POST['Hausnummer']);
        
        $postcode     = Input::int($_POST['PLZ']);
        
        $city         = Input::str($_POST['Stadt']);
        
        $mail         = Input::email($_POST['E-Mail']);
        
        $phone        = Input::str($_POST['Telefonnummer']);
        

        check_duplicates($user_id, $username, $mail);
        
        DBUtil::updateUserData($user_id, $username, $first_name, $last_name, $mail, $phone);
        DBUtil::updateUserAdress($user_id, $street, $house_number, $postcode, $city);

        
        if($updatePatientData) {
            
            $height                      = Input::checkEmpty($_POST['Körpergröße']);
            $height                      = Input::float($_POST['Körpergröße']);

            $weight                      = Input::checkEmpty($_POST['Anfangsgewicht']);
            $weight                      = Input::float($_POST['Anfangsgewicht']);
            
            $bloodpressure_systolic      = Input::checkEmpty($_POST['Blutdruck_systolisch']);
            $bloodpressure_systolic      = Input::float($_POST['Blutdruck_systolisch']);
            
            $bloodpressure_diastolic     = Input::checkEmpty($_POST['Blutdruck_diastolisch']);
            $bloodpressure_diastolic     = Input::float($_POST["Blutdruck_diastolisch"]);
            
            $puls                        = Input::checkEmpty($_POST['Puls']);
            $puls                        = Input::float($_POST["Puls"]);
            
            DBUtil::updatePatientData($height, $weight, $bloodpressure_systolic, $bloodpressure_diastolic, $puls, $user_id);

        }
       
    } catch (Exception $e){
        redirect("/account.php?edit=true&error=".$e->getMessage());
    }

} else {        
    redirect("/account.php?error=Diese Seite ist derzeit nicht verfügbar. Bitte informieren Sie den Admin!");
}

redirect("/account.php?uid=$user_id");

 
function check_duplicates($id, $username, $mail) {
    if(check_duplicates_username($id, $username)) {
        redirect("/account.php?edit=true&error=Benutzername ist nicht verfügbar!");
    } 
    else if(check_duplicates_mail($id, $mail) ) {
        redirect("/account.php?edit=true&error=E-Mail ist nicht verfügbar");
    }
}


function check_duplicates_username ($id, $username){
    
    $user = DBUtil::get_user($username)[0];
    
    if(!empty($user) && $user['user_id'] === $id ){
        return false;
    } else {
        return true;
    }
}

function check_duplicates_mail($id, $mail){
    
    $user = DBUtil::get_user($mail)[0];
    
    if(!empty($user) && $user['user_id'] === $id){
        return false;
    } else {
        return true;
    }
}