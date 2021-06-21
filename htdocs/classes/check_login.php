<?php 

session_start();

define( '__ROOT__', dirname(__FILE__, 3) ); 

require( __ROOT__ . '/htdocs/db/DBUtil.php');

require_once( __ROOT__ . '/htdocs/classes/lib.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if( isset($_POST['username']) && isset($_POST['password']) ) {
       
        $isAuthenticated = false; 

        $username   = validate_input($_POST['username']);
        $password   = validate_input($_POST['password']);

        if(empty($username)) {
            redirect("../login.php?error=Benutzername ist leer!");
        }
        if(empty($password)) {
            redirect("../login.php?error=Passwort ist leer!");
        }

        $user = DBUtil::get_user($username)[0];
        
        if (!empty($user) && password_verify($password, $user['password']) ) {
            $isAuthenticated = true;
        } 
        
        if($isAuthenticated) {

            $_SESSION['userid']   = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['userrole'] = $user['role'];

            redirect("../dashboard.php");
            
        } else {
            redirect("../login.php?error=Falscher Benutzername oder Passwort :(");
        }
    
    } 
} else {

    exit('Invalid Request');
    
}

function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
