<?php 
class Team { 
    // database connection and table name 
    private $conn; 
    
    // object properties
    public $id; 
    public $Team_ID; 
    public $Team_Name; 
    public $Description; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read team list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_team ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update team form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_team WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id of team to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties 
        $this->id = $row['id']; 
        $this->Team_ID = $row['Team_ID']; 
        $this->Team_Name = $row['Team_Name']; 
        $this->Description = $row['Description']; 
    } 

    // create team 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_team SET
            Team_ID = :Team_ID,  
            Team_Name = :Team_Name, 
            Description = :Description"; 
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        // sanitize
        $this->Team_ID = htmlspecialchars(strip_tags($this->Team_ID)); 
        $this->Team_Name = htmlspecialchars(strip_tags($this->Team_Name)); 
        $this->Description = htmlspecialchars(strip_tags($this->Description)); 
        // bind values 
        $stmt->bindParam(":Team_ID", $this->Team_ID); 
        $stmt->bindParam(":Team_Name", $this->Team_Name); 
        $stmt->bindParam(":Description", $this->Description); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update the team 
    function update(){  
        // update query 
        $query = "UPDATE tbl_team 
            SET 
            Team_ID = :Team_ID,
            Team_Name = :Team_Name, 
            Description = :Description 
            WHERE 
            id = :id"; 
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // sanitize 
        $this->Team_ID = htmlspecialchars(strip_tags($this->Team_ID));
        $this->Team_Name = htmlspecialchars(strip_tags($this->Team_Name)); 
        $this->Description = htmlspecialchars(strip_tags($this->Description)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 
        // bind new values 
        $stmt->bindParam(":Team_ID", $this->Team_ID); 
        $stmt->bindParam(":Team_Name", $this->Team_Name); 
        $stmt->bindParam(":Description", $this->Description); 
        $stmt->bindParam(":id", $this->id); 
        // execute the query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete the team 
    function delete(){  
        // delete query 
        $query = "DELETE FROM tbl_team WHERE id = ?"; 
        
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

    // read teams with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        // select query 
        $query = "SELECT * FROM tbl_team ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_team"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search teams 
    function search($keywords){  
        // select all query matching schema fields[cite: 2]
        $query = "SELECT * FROM tbl_team
            WHERE Team_ID LIKE ? OR Team_Name LIKE ? OR Description LIKE ? OR id LIKE ?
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
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>