<?php 
class Audit {  
    // database connection and table name
    private $conn;
     
    // object properties
    public $id;
    public $User_ID;
    public $Module_Name;
    public $ActionTaken;
    public $Date;
    public $Time;
    public $ReferenceID;

    // constructor with $db as database connection
    public function __construct($db){
        $this->conn = $db;
    }

    // read audit list
    function readall(){
        // select all query
        $query = "SELECT * FROM tblaudit ORDER BY id ASC";
         
        // prepare query statement
        $stmt = $this->conn->prepare($query);
         
        // execute query
        $stmt->execute();
         
        return $stmt;
    }

    // used when filling up the update audit form
    function readOne(){  
        // query to read single record
        $query = "SELECT * FROM tblaudit WHERE id = ?";
         
        // prepare query statement
        $stmt = $this->conn->prepare($query);
        // bind id of audit to be updated
        $stmt->bindParam(1, $this->id);
        // execute query
        $stmt->execute();
        // get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // set values to object properties
        $this->id = $row['id'];
        $this->User_ID = $row['User_ID'];
        $this->Module_Name = $row['Module_Name'];
        $this->ActionTaken = $row['ActionTaken'];
        $this->Date = $row['Date'];
        $this->Time = $row['Time'];
        $this->ReferenceID = $row['ReferenceID'];
    }

    // create audit
    function create(){
        // query to insert record
        $query = "INSERT INTO tblaudit SET
            User_ID=:User_ID,  
            Module_Name=:Module_Name,
            ActionTaken=:ActionTaken,
            Date=:Date,
            Time=:Time,
            ReferenceID=:ReferenceID";
         
        // prepare query
        $stmt = $this->conn->prepare($query);
         
        // sanitize
        $this->User_ID=htmlspecialchars(strip_tags($this->User_ID));
        $this->Module_Name=htmlspecialchars(strip_tags($this->Module_Name));
        $this->ActionTaken=htmlspecialchars(strip_tags($this->ActionTaken));
        $this->Date=htmlspecialchars(strip_tags($this->Date));
        $this->Time=htmlspecialchars(strip_tags($this->Time));
        $this->ReferenceID=htmlspecialchars(strip_tags($this->ReferenceID));
         
        // bind values
        $stmt->bindParam(":User_ID", $this->User_ID);
        $stmt->bindParam(":Module_Name", $this->Module_Name);
        $stmt->bindParam(":ActionTaken", $this->ActionTaken);
        $stmt->bindParam(":Date", $this->Date);
        $stmt->bindParam(":Time", $this->Time);
        $stmt->bindParam(":ReferenceID", $this->ReferenceID);

        // execute query
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // update the audit
    function update(){  
        // update query
        $query = "UPDATE tblaudit
            SET
            User_ID=:User_ID,
            Module_Name=:Module_Name,
            ActionTaken=:ActionTaken,
            Date=:Date,
            Time=:Time,
            ReferenceID=:ReferenceID
            WHERE
            id = :id";
         
        // prepare query statement
        $stmt = $this->conn->prepare($query);
         
        // sanitize
        $this->User_ID=htmlspecialchars(strip_tags($this->User_ID));
        $this->Module_Name=htmlspecialchars(strip_tags($this->Module_Name));
        $this->ActionTaken=htmlspecialchars(strip_tags($this->ActionTaken));
        $this->Date=htmlspecialchars(strip_tags($this->Date));
        $this->Time=htmlspecialchars(strip_tags($this->Time));
        $this->ReferenceID=htmlspecialchars(strip_tags($this->ReferenceID));
        $this->id=htmlspecialchars(strip_tags($this->id));
         
        // bind new values
        $stmt->bindParam(":User_ID", $this->User_ID);
        $stmt->bindParam(":Module_Name", $this->Module_Name);
        $stmt->bindParam(":ActionTaken", $this->ActionTaken);
        $stmt->bindParam(":Date", $this->Date);
        $stmt->bindParam(":Time", $this->Time);
        $stmt->bindParam(":ReferenceID", $this->ReferenceID);
        $stmt->bindParam(":id", $this->id);

        // execute the query
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // delete the audit
    function delete(){  
        // delete query
        $query = "DELETE FROM tblaudit WHERE id = ?";
         
        // prepare query
        $stmt = $this->conn->prepare($query);
         
        // sanitize
        $this->id=htmlspecialchars(strip_tags($this->id));
         
        // bind id of record to delete
        $stmt->bindParam(1, $this->id);
         
        // execute query
        if($stmt->execute()){
            return true;
        }
         
        return false;
    }

    // read audits with pagination
    public function readPaging($from_record_num, $records_per_page){  
        // select query
        $query = "SELECT * FROM tblaudit ORDER BY id DESC LIMIT ?, ?";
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
        $query = "SELECT COUNT(*) as total_rows FROM tblaudit";
         
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
         
        return $row['total_rows'];
    }

    // search audits
    function search($keywords){  
        // select all query
        $query = "SELECT * FROM tblaudit
            WHERE User_ID LIKE ? OR Module_Name LIKE ? OR ActionTaken LIKE ? OR Date LIKE ? OR Time LIKE ? OR ReferenceID LIKE ? OR id LIKE ?
            ORDER BY id DESC";
        // prepare query statement
        $stmt = $this->conn->prepare($query);
        // sanitize
        $keywords=htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";
        // bind
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->bindParam(4, $keywords);
        $stmt->bindParam(5, $keywords);
        $stmt->bindParam(6, $keywords);
        $stmt->bindParam(7, $keywords);
        // execute query
        $stmt->execute();
        return $stmt;
    }
}
?>