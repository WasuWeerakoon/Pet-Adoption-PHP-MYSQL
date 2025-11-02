<?php


class DbConnector {
   
    
    private $host="localhost";
    private $dbuser="root";
    private $dbpw="";
    private $dbname="wad";

    public function getConnection() {
        
        $dsn="mysql:host=".$this->host.";dbname=".$this->dbname;
        
        try {
            $con = new PDO($dsn, $this->dbuser, $this->dbpw);
            return $con;
            
        } catch (PDOExceptionException $e) {
            
            die( "Error occured".$e->getmessage());
        }
        }
}