<?php 
class Start {  
    // database connection and table name
    private $conn;
     
    // object properties
    public $ID;
    public $Status;

    // constructor with $db as database connection
    public function __construct($db){
        $this->conn = $db;
    }

    // read start list
    function readall(){
        // select all query
        $query = "SELECT * FROM tblstart ORDER BY ID ASC";
         
        // prepare query statement
        $stmt = $this->conn->prepare($query);
         
        // execute query
        $stmt->execute();
         
        return $stmt;
    }

    // used when filling up the update start form
    function readOne(){  
        // query to read single record
        $query = "SELECT * FROM tblstart WHERE ID = ?";
         
        // prepare query statement
        $stmt = $this->conn->prepare($query);
        // bind ID of start to be updated
        $stmt->bindParam(1, $this->ID);
        // execute query
        $stmt->execute();
        // get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // set values to object properties
        $this->ID = $row['ID'];
        $this->Status = $row['Status'];
    }

    // create start
    function create(){
        // query to insert record
        $query = "INSERT INTO tblstart SET
            ID=:ID,  
            Status=:Status";
         
        // prepare query
        $stmt = $this->conn->prepare($query);
         
        // sanitize
        $this->ID=htmlspecialchars(strip_tags($this->ID));
        $this->Status=htmlspecialchars(strip_tags($this->Status));
         
        // bind values
        $stmt->bindParam(":ID", $this->ID);
        $stmt->bindParam(":Status", $this->Status);

        // execute query
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // update the start
    function update(){  
        // update query
        $query = "UPDATE tblstart
            SET
            Status=:Status
            WHERE
            ID = :ID";
         
        // prepare query statement
        $stmt = $this->conn->prepare($query);
         
        // sanitize
        $this->Status=htmlspecialchars(strip_tags($this->Status));
        $this->ID=htmlspecialchars(strip_tags($this->ID));
         
        // bind new values
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":ID", $this->ID);

        // execute the query
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // delete the start
    function delete(){  
        // delete query
        $query = "DELETE FROM tblstart WHERE ID = ?";
         
        // prepare query
        $stmt = $this->conn->prepare($query);
         
        // sanitize
        $this->ID=htmlspecialchars(strip_tags($this->ID));
         
        // bind ID of record to delete
        $stmt->bindParam(1, $this->ID);
         
        // execute query
        if($stmt->execute()){
            return true;
        }
         
        return false;
    }

    // read starts with pagination
    public function readPaging($from_record_num, $records_per_page){  
        // select query
        $query = "SELECT * FROM tblstart ORDER BY ID DESC LIMIT ?, ?";
        // prepare query statement
        $stmt = $this->conn->prepare($query);
        // bind variable values
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        // execute query
        $stmt->execute();
        // return values from database
        return $stmt;
    }

    // used for paging count
    public function count(){
        $query = "SELECT COUNT(*) as total_rows FROM tblstart";
         
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
         
        return $row['total_rows'];
    }

    // search starts
    function search($keywords){  
        // select all query
        $query = "SELECT * FROM tblstart
            WHERE ID LIKE ? OR Status LIKE ?
            ORDER BY ID DESC";
        // prepare query statement
        $stmt = $this->conn->prepare($query);
        // sanitize
        $keywords=htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";
        // bind
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        // execute query
        $stmt->execute();
        return $stmt;
    }
}
?>