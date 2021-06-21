<?php  
require_once( __ROOT__ . '/vendor/autoload.php');
require_once( __ROOT__ . '/vendor/mustache/mustache/src/Mustache/Autoloader.php');
require_once( __ROOT__ . '/htdocs/classes/navbar.php');
require_once( __ROOT__ . '/htdocs/db/DBUtil.php');

use ScssPhp\ScssPhp\Compiler;


function compile_scss() {
    $scss_files = glob(__ROOT__ . "/htdocs/css/*.scss");
  
    $scss_compiler = new Compiler();
    $scss_compiler->setImportPaths(__ROOT__ . "/htdocs/css/");

    $scss = '';
    foreach ($scss_files as $file) {
        if( substr($file , -4) === "scss") {
            $scss .= file_get_contents($file);
        }
    } 
    
    $css = $scss_compiler->compile($scss);

    $handle = fopen(__ROOT__ . '/htdocs/css/styles.css', "w");
    
    fwrite($handle, $css);

    return true;
}
 
function isLoggedIn(){
    if (! empty($_SESSION["username"])) {
        return  true;
    }
    return false;
}

function getErrorMessage($errorMessage = '') {
     return "<div class='alert alert-danger'>" . $errorMessage . "</div>"; 
}

function isDoctor(){
    if (! empty($_SESSION["userrole"]) && $_SESSION["userrole"] === "DOCTOR") {
        return  true;
    }
    return false;
}

function isAssistent(){
    if (! empty($_SESSION["userrole"]) && $_SESSION["userrole"] === "ASSISTENT") {
        return  true;
    }
    return false;
}

function isPatient(){
    if (!empty($_SESSION["userrole"]) && $_SESSION["userrole"] === "PATIENT") {
        return  true;
    }
    return false;
}

function redirect($url) {
    header("Location:" . $url);
    exit;
}

function get_mustache_engine() {
    
    // Initianlize Mustache Engine
    Mustache_Autoloader::register();

    // try and catch ... 

    $loader = new Mustache_Loader_FilesystemLoader(__DIR__ . '/../templates');
   
    $mustache_Engine = new Mustache_Engine([
        'loader' => $loader
    ]);

    return $mustache_Engine;
}

function render_head() {

    compile_scss();

    $mustache_Engine = get_mustache_engine();

    $data['site_title'] = $_SESSION['site_title'];
    
    return $mustache_Engine->render('head', $data);
}

function render_header($url = ''){
    
    $mustache_Engine = get_mustache_engine($url);

    
    $data = [];
    
    // Create a navbar Object ..
    $navbar = new navbar();
    
    $data['navbar'] = $navbar->getOutput();

    return $mustache_Engine->render('header', $data);
    
}

function render_home(){

    $mustache_Engine = get_mustache_engine();

    $data = [];
    
    return $mustache_Engine->render('home', $data);
}

function render_login(){
       
    $mustache_Engine = get_mustache_engine();

    $data = [];
        
    return $mustache_Engine->render('login', $data);
}

function render_account() {
    
    $mustache_Engine = get_mustache_engine();

    $data['username']          = $_SESSION['username'];
    $data['role']              = $_SESSION['userrole'];
    $data['user_id']           = $_SESSION['userid'];
    
    if(isset($data['user_id']) && !empty($data['user_id'])) {
       
        if(isDoctor()){
            
            $patient_id =  filter_var($_GET['uid'], FILTER_VALIDATE_INT);

            
            if( !empty($patient_id) &&  $data['user_id'] !== $patient_id) {
                
                $data = DBUtil::get_patient_data($patient_id)[0];

                $data = array_merge($data, prep_patient_data_for_template($data));

                $data['bmi'] = calculate_bmi($data['weight'], $data['height']);

                $data["editModus"] = check_edit_modus();
                
                $data["uid"] = $patient_id;
                
            }
            else {

                $data = DBUtil::get_user_data($data['user_id'])[0];

                $data = prep_user_data_for_template($data);
                
                $data["editModus"] = check_edit_modus();
        
                $data["uid"] = $data['user_id'];

            }
        }
        else if(isAssistent()) {
            
            $patient_id =  filter_var($_GET['uid'], FILTER_VALIDATE_INT);

            if( !empty($patient_id) &&  $data['user_id'] !== $patient_id) {
                
                $data = DBUtil::get_patient_data($patient_id)[0];
                
                $data['bmi'] = calculate_bmi($data['weight'], $data['height']);

                $data = array_merge($data, prep_patient_data_for_template($data));
                
                $data["editModus"] = check_edit_modus();
                
                $data["uid"] = $patient_id;

            }
            else {

                $data = DBUtil::get_user_data($data['user_id'])[0];

                $data = array_merge($data, prep_user_data_for_template($data));

                $data["editModus"] = check_edit_modus();

                $data["uid"] = $data['user_id'];
            
            }


        }
        else if(isPatient()) {            

            $data = DBUtil::get_patient_data($data['user_id'])[0];            

            $data['bmi'] = calculate_bmi($data['weight'], $data['height']);
            
            $data = array_merge($data, prep_patient_data_for_template($data));

            $data["editModus"] = check_edit_modus();

            $data["uid"] =  $data['user_id'];

        }
        else {
            return getErrorMessage('Seite ist nicht verfügbar! Es sei denn Sie sind keine Rolle zugewiesen. Bitte Kontaktieren Sie den Admin.');
        }
        return $mustache_Engine->render('account', $data);
    }
    else {
        return getErrorMessage('Seite ist nicht verfügbar! Es sei denn Sie sind haben keine Id. Bitte Kontaktieren Sie den Admin.');
    }
}

function prep_user_data_for_template($data){

    
    $data = 
    
    [ 
        "sections" => [ 

            [
                "sectionName"   => "User Daten",
            
                "items" => [
                
                    [ 
                        'Name'  => 'Benutzername',
                        'Value' => $data['username']
                    ],

                    [ 
                        'Name'  => 'Name',
                        'Value' => $data['last_name']
                    ],
                
                    [   
                        'Name'  => 'Vorname',
                        'Value' => $data['first_name']
                    ],
                    
                    [   
                        'Name'  => 'E-Mail',
                        'Value' => $data['mail']
                    ],
                
                    [   
                        'Name'  => 'Telefonnummer',
                        'Value' => $data['phone']
                    ]

                ]

            ],
              
            [
                "sectionName"   => "Adresse",
        
                "items" => [
            
                    [   
                        'Name'  => 'Straße',
                        'Value' => $data['street']
                    ],
                
                    [   
                        'Name'  => 'Hausnummer',
                        'Value' => $data['house_number']
                    ],
                
                    [   
                        'Name'  => 'PLZ',
                        'Value' => $data['postcode']
                    ],
                
                    [   
                        'Name'  => 'Stadt',
                        'Value' => $data['city']
                    ],
                
                ]
            ]
            
        ]
    ];
    
    return $data;
}

function prep_patient_data_for_template($data){
    
    $data = 
    [ 
        "sections" => [ 

            [
                "sectionName"   => "User Daten",
                

                "items" => [
                
                    [ 
                        'Name'  => 'Benutzername',
                        'Value' => $data['username']
                    ],

                    [ 
                        'Name'  => 'Name',
                        'Value' => $data['last_name']
                    ],
                
                    [   
                        'Name'  => 'Vorname',
                        'Value' => $data['first_name']
                    ],
                    
                    [   
                        'Name'  => 'E-Mail',
                        'Value' => $data['mail']
                    ],
                
                    [   
                        'Name'  => 'Telefonnummer',
                        'Value' => $data['phone']
                    ],

                    [   
                        'Name'  => 'Geburtsdatum',
                        'Value' => $data['birthday']
                    ]

                ]

            ],

            [
                "sectionName"   => "Adresse",
        
                "items" => [
            
                    [   
                        'Name'  => 'Straße',
                        'Value' => $data['street']
                    ],
                
                    [   
                        'Name'  => 'Hausnummer',
                        'Value' => $data['house_number']
                    ],
                
                    [   
                        'Name'  => 'PLZ',
                        'Value' => $data['postcode']
                    ],
                
                    [   
                        'Name'  => 'Stadt',
                        'Value' => $data['city']
                    ],
                
                ]
            ],

            [
                "sectionName"   => "Patient Werte",
        
                "items" => [
            
                    [   
                        'Name'  =>  'Körpergröße',
                        'Value' => $data['height']
                    ],
                
                    [   
                        'Name'  =>  'Anfangsgewicht',
                        'Value' => $data['weight']
                    ],
                
                    [   
                        'Name'  => 'Blutdruck systolisch',
                        'Value' => $data['bloodpressure_systolic']
                    ],
                
                    [   
                        'Name'  => 'Blutdruck diastolisch',
                        'Value' => $data['bloodpressure_diastolic']
                    ],
                    
                    [   
                        'Name'  => 'Puls',
                        'Value' =>$data['puls']
                    ],
                    
                    [   
                        'Name'  => 'BMI',
                        'Value' =>$data['bmi']
                    ]
                
                ]
            ]    
            
            
        ]
    ];
    
    return $data;
}

function check_edit_modus(){
    
    if ( !isset($_GET['edit']) ) {
        return false;
    }

    return filter_var($_GET['edit'], FILTER_VALIDATE_BOOLEAN);
}

function calculate_bmi($weight, $height) {
    $bmi = $weight / (pow($height, 2) / 10000);
    return number_format($bmi, 2, '.', '');
}


function get_bmi_evaluation($bmi) {
    
    // Dividing as per the bmi conditions
    if ( $bmi < 18.6) {
        return  'Untergewicht';
    }
    else if ( $bmi >= 18.6 && $bmi < 24.9) {
        return  'Normal';
    }
    else { 
        return  'Übergewicht';
    }

}

function render_dashboard() {
    
    $mustache_Engine = get_mustache_engine();

    $data = [];


    $data['user_id']           = $_SESSION['userid'];
    $data['username']          = $_SESSION['username']; 
    $data['role']              = $_SESSION['userrole'];

    if(isset($data['user_id']) && !empty($data['user_id'])) {
       
        if( isDoctor() ){
            $data['isDoctor'] = true;
            $data = array_merge($data, render_doctor_dashboard($data['user_id']));
        }
        else if( isAssistent() ){
            $data['isAssistent'] = true;
            $data = array_merge($data, render_assistent_dashboard($data['user_id']));
        }
        else if(isPatient()) {
            $data['isPatient'] = true;          
            $data = array_merge($data, render_patient_dashboard($data['user_id']));
           
        }
        else {
            return getErrorMessage('Seite ist nicht verfügbar! Es sei denn Sie sind keine Rolle zugewiesen. Bitte Kontaktieren Sie den Admin.');
        }
    }
    else {
        return getErrorMessage('Seite ist nicht verfügbar! Es sei denn Sie sind haben keine Id. Bitte Kontaktieren Sie den Admin.');
    }

    return $mustache_Engine->render('dashboard', $data);
      
}

function render_doctor_dashboard($userid) {
    

    if(!empty($_GET['uid']) ) {
        $patient_id =  filter_var($_GET['uid'], FILTER_VALIDATE_INT);
    }

    // if a doctor call the dashboard of a patient
    if( !empty($patient_id) &&  $userid !== $patient_id) {
        
        $data = render_patient_dashboard($patient_id);

        $data["editModus"] = check_edit_modus();

        $data["uid"] = $_SESSION['userid'];

        $data['showPatientDashboard'] = true;

    }   

    else {

        $patients = DBUtil::get_patients_with_last_entry();


        // Set the Patient Columns names  
        $data['entries_names'] = array('#', 'Nachname', 'Vorname', 'Alter', 'Körpergröße', 'Blutdruck Systolisch', 'Blutdruck Diastolisch' ,'Puls', 'Befinden', 'BMI');
        
        // Replace every empty Etnry with a char '-'
        foreach($patients as &$patient) {
            foreach($patient as &$property) {
                if( empty($property) ) { $property = "-"; }
            }
        }

        // Calculate for each patient the bmi.
        // and insert a number to be disblayed on the table
        $i = 1;
        foreach($patients as &$patient) {
           $patient['counter'] = $i;
           $patient['bmi'] = calculate_bmi($patient['weight'], $patient['height']);
           $i++;
        }


        // Calculate for each patient his/her age.
        foreach($patients as &$patient) {
            $entry_date = strtotime($patient['birthday']); //from db
            $today = strtotime(date("Y-m-d"));
            $diff = abs($today - $entry_date);
            $years = floor($diff / (365*60*60*24));
            $patient['age'] = $years;
        }

        
        $data['patients'] = $patients;
        
        $data["editModus"] = check_edit_modus();
        
        $data['showMainDashboardForDoctor'] = true;

    }
    

    return $data;
}

function render_assistent_dashboard($userid) {
    

    if(!empty($_GET['uid']) ) {
        $patient_id =  filter_var($_GET['uid'], FILTER_VALIDATE_INT);
    }

    // if an Assistent call the dashboard of a patient
    if( !empty($patient_id) &&  $userid !== $patient_id) {
        
        $data = render_patient_dashboard($patient_id);

        $data["editModus"] = check_edit_modus();

        $data["uid"] = $_SESSION['userid'];

        $data['showPatientDashboard'] = true;

    }   

    else {

        $patients = DBUtil::get_patients_with_last_entry();

        // Set the Patient Columns names  
        $data['entries_names'] = array('Date', 'Nachname', 'Vorname', 'Telefonnummer' ,'E-Mail Adresse');
        
        // Replace every empty Etnry with a char '-'
        foreach($patients as &$patient) {
            foreach($patient as &$property) {
                if( empty($property) ) { $property = "-"; }
            }
        }

        // mark those with more than five days without new entry 
        foreach($patients as &$patient) {
            $patient['AlertPatient'] = check_last_entry_date($patient);
        }

        // sort all patients by date
        usort($patients, 'date_compare');
        
        $data['patients'] = $patients;
        
        $data["editModus"] = check_edit_modus();
        
        $data['showMainDashboard'] = true;

    }
    

    return $data;
}

function check_last_entry_date(&$patient) {
    
    foreach($patient as $property => $value) {
        
        if( $property === 'date') {
           
            $entry_date = strtotime($value); //from db
            $today = strtotime(date("Y-m-d"));
            
            $diff = abs($today - $entry_date);

            $years = floor($diff / (365*60*60*24));
            $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
            $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));

            if($days > 5) { 
                return true;
            }
            
        }
    }

    return false;    
}

// Comparison function
function date_compare($element1, $element2) {
    $datetime1 = strtotime($element1['date']);
    $datetime2 = strtotime($element2['date']);
    return $datetime1 - $datetime2;
} 

function render_patient_dashboard($userid) {


    $data["patient_id"] = $userid;

    // prepare dashboard columns names
    $data['entries_names'] = array('Date', 'Gewicht', 'Blutdruck systolisch', 'Blutdruck diastolisch' ,'Puls', 'Befinden', 'BMI');

    // get patient medical record
    $entries = DBUtil::get_patient_entries($userid);
    
    // get patient data
    $patient = DBUtil::get_patient_data($userid)[0];

    $data['entries'] = [];
    
    if(!empty($_GET['e_id'])) {
         $entry_edit_id = filter_var($_GET['e_id'], FILTER_SANITIZE_STRING);
    }

    if(!empty($entries)) {
  
        foreach($entries as &$entry) {

            if(!empty($entry)) {

                // if editng an entry modus is on
                if(isset($_GET['e_id']) && !isset($_GET['addEntry'])) {
                    
                    // get the entry which has to be edited 
                    if($entry['entry_id'] === $entry_edit_id){  
                        $entry['isInEditModus'] = true;
                        $data['entry_id']  = $entry['entry_id'];
                    }
                } 
                
                // Calculate for each entry the bmi.
                $entry['bmi'] = calculate_bmi($entry['weight'], $patient['height']);
                $entry['bmi_evaluate'] = get_bmi_evaluation($entry['bmi']);
            }

        }

        $data['entries'] = $entries;

    }



    $entry_curr_id = uniqid ();
    
    if(isset($_GET['addEntry'])) {
        $data['entry_id']  = $entry_curr_id;
        $new_entry['entry_id'] = $entry_curr_id;
        $new_entry['isInEditModus'] = true;
        array_push($data['entries'], $new_entry);
    }


    // check if edit modus in on to show the edit forms 
    $data['editModus'] = check_edit_modus();

    // check if patient should be called by allowing a call button
    // no need to iterate over all entires (First one is always the newest see SQL Query)
    $data["AlertPatient"]  = check_last_entry_date($data['entries'][0]);
    
    $data['PatientData'] = $patient;
    
    return $data;
}

function get_patient_xml() {

}