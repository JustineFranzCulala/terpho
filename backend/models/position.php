<?php 
class Position { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_position fields[cite: 18]
    public $id; 
    public $Position_ID; 
    public $Position_Name; 
    public $Position_Description; 
    public $Department_ID; 
    public $Position_Classification; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read position list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_position ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_position WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 18]
        $this->id = $row['id']; 
        $this->Position_ID = $row['Position_ID']; 
        $this->Position_Name = $row['Position_Name']; 
        $this->Position_Description = $row['Position_Description']; 
        $this->Department_ID = $row['Department_ID']; 
        $this->Position_Classification = $row['Position_Classification']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_position SET
            Position_ID = :Position_ID,  
            Position_Name = :Position_Name, 
            Position_Description = :Position_Description, 
            Department_ID = :Department_ID, 
            Position_Classification = :Position_Classification"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Position_ID = htmlspecialchars(strip_tags($this->Position_ID)); 
        $this->Position_Name = htmlspecialchars(strip_tags($this->Position_Name)); 
        $this->Position_Description = htmlspecialchars(strip_tags($this->Position_Description)); 
        $this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID)); 
        $this->Position_Classification = htmlspecialchars(strip_tags($this->Position_Classification)); 

        // bind values 
        $stmt->bindParam(":Position_ID", $this->Position_ID); 
        $stmt->bindParam(":Position_Name", $this->Position_Name); 
        $stmt->bindParam(":Position_Description", $this->Position_Description); 
        $stmt->bindParam(":Department_ID", $this->Department_ID); 
        $stmt->bindParam(":Position_Classification", $this->Position_Classification); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_position 
            SET 
            Position_ID = :Position_ID,
            Position_Name = :Position_Name, 
            Position_Description = :Position_Description, 
            Department_ID = :Department_ID, 
            Position_Classification = :Position_Classification 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Position_ID = htmlspecialchars(strip_tags($this->Position_ID)); 
        $this->Position_Name = htmlspecialchars(strip_tags($this->Position_Name)); 
        $this->Position_Description = htmlspecialchars(strip_tags($this->Position_Description)); 
        $this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID)); 
        $this->Position_Classification = htmlspecialchars(strip_tags($this->Position_Classification)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Position_ID", $this->Position_ID); 
        $stmt->bindParam(":Position_Name", $this->Position_Name); 
        $stmt->bindParam(":Position_Description", $this->Position_Description); 
        $stmt->bindParam(":Department_ID", $this->Department_ID); 
        $stmt->bindParam(":Position_Classification", $this->Position_Classification); 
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
        $query = "DELETE FROM tbl_position WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_position ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_position"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 18]
        $query = "SELECT * FROM tbl_position
            WHERE Position_ID LIKE ? OR Position_Name LIKE ? OR Position_Description LIKE ? OR Department_ID LIKE ? OR Position_Classification LIKE ? OR id LIKE ?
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
        $stmt->bindParam(4, $keywords); 
        $stmt->bindParam(5, $keywords); 
        $stmt->bindParam(6, $keywords); 
        
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>