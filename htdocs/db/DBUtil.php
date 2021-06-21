<?php

require_once("DBController.php");

class  DBUtil
{

    static function get_user($username)
    {
        $db_handle = new DBController();
        $query = "SELECT * FROM user WHERE username = ? OR mail = ?";
        $result = $db_handle->runQuery($query, 'ss', array($username, $username));
        return $result;
    }


    static function get_user_data($id)
    {
        $db_handle = new DBController();
        $query = "SELECT * FROM user u 
        JOIN adress ad ON  ad.user_id = u.user_id
            WHERE u.user_id =  ?";
        $data = $db_handle->runQuery($query, 's', array($id));
        return $data;
    }

    
    static function get_patient_data($id)
    {
        $db_handle = new DBController();

        $query = "SELECT * FROM user u 
        JOIN patient p ON  p.user_id = u.user_id
        JOIN adress ad ON  ad.user_id = u.user_id
            WHERE u.user_id =  ?";
        $data = $db_handle->runQuery($query, 's', array($id));
        return $data;
    }

    static function get_patients_with_last_entry()
    {   
        $db_handle = new DBController();

        $query = "SELECT * FROM user u 
        JOIN patient p ON  p.user_id  = u.user_id
        JOIN adress ad ON  ad.user_id = u.user_id
        JOIN entry  e1 ON  e1.patient_user_id = u.user_id
        Where date = (  SELECT MAX(date)
                        FROM entry e2
                        WHERE e1.patient_user_id = e2.patient_user_id
        )";
        
        $data = $db_handle->runQuery($query, '', []);
        return $data;
    }

    static function get_patient_entries($id)
    {
        $db_handle = new DBController();

        $query = "SELECT * FROM entry
        WHERE patient_user_id =  ?
        ORDER BY date DESC";

        $data = $db_handle->runQuery($query, 'i', array($id));
        return $data;
    }

    static function updateUserData($user_id, $username, $first_name, $last_name, $mail, $phone = "")
    {
        $db_handle = new DBController();
        $query = "UPDATE user 
                SET username = ?, first_name = ?, last_name = ?, mail = ?, phone = ?
                WHERE user_id = ?";

        $result = $db_handle->update($query, 'sssssi', array($username, $first_name, $last_name, $mail, $phone, $user_id));
        return $result;
    }

    static function updateUserAdress($user_id, $street, $house_number, $postcode, $city)
    {
        $db_handle = new DBController();
        $query = "UPDATE adress 
                SET street = ?, house_number = ?, postcode = ?, city = ?
                WHERE user_id = ?";

        $result = $db_handle->update($query, 'ssisi', array($street, $house_number, $postcode, $city, $user_id));
        return $result;
    }

    static function updatePatientData($height, $weight, $bloodpressure_systolic, $bloodpressure_diastolic, $puls, $patient_id)
    {
        $db_handle = new DBController();
        $query = "UPDATE patient 
                SET height = ?, weight = ?, bloodpressure_systolic = ?, bloodpressure_diastolic = ?, puls = ?
                WHERE user_id = ?";

        $result = $db_handle->update($query, 'dddddi', array($height, $weight, $bloodpressure_systolic, $bloodpressure_diastolic, $puls, $patient_id));
        return $result;
    }


    static function insertEntry($entry_id, $date, $weight, $bloodpressure_systolic, $bloodpressure_diastolic, $puls, $status, $bmi, $userid)
    {
        $db_handle = new DBController();
        $query = "INSERT INTO  entry  
                SET entry_id = ?, date = ?, weight = ?, bloodpressure_systolic = ?, bloodpressure_diastolic = ?, puls = ?, status = ?, bmi = ?, patient_user_id = ?
                ON DUPLICATE KEY UPDATE  entry_id = ?, date = ?, weight = ?, bloodpressure_systolic = ?, bloodpressure_diastolic = ?, puls = ?, status = ?, bmi = ?, patient_user_id = ?
                ";

        $result = $db_handle->update($query, 'ssddddsdissddddsdi', array($entry_id, $date, $weight, $bloodpressure_systolic, $bloodpressure_diastolic, $puls, $status, $bmi, $userid, $entry_id, $date, $weight, $bloodpressure_systolic, $bloodpressure_diastolic, $puls, $status, $bmi, $userid));
        return $result;
    } 

}
