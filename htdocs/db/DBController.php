<?php

class DBController {

    private $host = '127.0.0.1';
    private $user = 'root';
    private $password = 'root';
    private $database = 'praxis';
    private $connection;

    function __construct() {
        $this->connection = $this->connectDB();
    }

    function connectDB() {
        $connection = mysqli_connect(
            $this->host,
            $this->user,
            $this->password,
            $this->database
        );

        $connection->set_charset("utf8");

        return $connection;
    }

    function runQuery($query, $param_type, $param_value_array) {

        $sql = $this->connection->prepare($query);
        
        if(!empty($param_value_array)) {
            $this->bindQueryParams($sql, $param_type, $param_value_array);
        }

        $sql->execute();
        $result = $sql->get_result();

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $resultset[] = $row;
            }
        }
        
        if(!empty($resultset)) {
            return $resultset;
        }
    }

    function bindQueryParams($sql, $param_type, $param_value_array) {
        $param_value_reference[] = & $param_type;
        for($i=0; $i<count($param_value_array); $i++) {
            $param_value_reference[] = & $param_value_array[$i];
        }
        
        call_user_func_array(array(
            $sql,
            'bind_param'
        ), $param_value_reference);
    }


    function insert($query, $param_type, $param_value_array) {
        $sql = $this->connection->prepare($query);
        $this->bindQueryParams($sql, $param_type, $param_value_array);
        $sql->execute();
    }
    
    function update($query, $param_type, $param_value_array) {
        $sql = $this->connection->prepare($query);
        $this->bindQueryParams($sql, $param_type, $param_value_array);
        $sql->execute();
    }
    

}

