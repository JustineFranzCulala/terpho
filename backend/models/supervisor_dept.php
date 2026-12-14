<?php 
class Supervisor_dept { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_supervisor_dept fields[cite: 5]
    public $id; 
    public $Supervisor_ID; 
    public $Department_ID; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read supervisor department list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_supervisor_dept ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_supervisor_dept WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 5]
        $this->id = $row['id']; 
        $this->Supervisor_ID = $row['Supervisor_ID']; 
        $this->Department_ID = $row['Department_ID']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_supervisor_dept SET
            Supervisor_ID = :Supervisor_ID,  
            Department_ID = :Department_ID"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Supervisor_ID = htmlspecialchars(strip_tags($this->Supervisor_ID)); 
        $this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID)); 

        // bind values 
        $stmt->bindParam(":Supervisor_ID", $this->Supervisor_ID); 
        $stmt->bindParam(":Department_ID", $this->Department_ID); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_supervisor_dept 
            SET 
            Supervisor_ID = :Supervisor_ID,
            Department_ID = :Department_ID 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Supervisor_ID = htmlspecialchars(strip_tags($this->Supervisor_ID)); 
        $this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Supervisor_ID", $this->Supervisor_ID); 
        $stmt->bindParam(":Department_ID", $this->Department_ID); 
        $stmt->bindParam(":id", $this->id); 

        // execute the query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete record 
    function delete(){  
        // delete query 
        $query = "DELETE FROM tbl_supervisor_dept WHERE id = ?"; 
        
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->id = htmlspecialchars(strip_tags($this->id)); 
        
        // bind id of record to delete 
        $stmt->bindParam(1, $this->id); 
        
        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        
        return false; 
    }

    // read records with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        // select query 
        $query = "SELECT * FROM tbl_supervisor_dept ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_supervisor_dept"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 5]
        $query = "SELECT * FROM tbl_supervisor_dept
            WHERE Supervisor_ID LIKE ? OR Department_ID LIKE ? OR id LIKE ?
            ORDER BY id DESC"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $keywords = htmlspecialchars(strip_tags($keywords)); 
        $keywords = "%{$keywords}%"; 
        
        // bind 
        $stmt->bindParam(1, $keywords); 
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords); 
        
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>