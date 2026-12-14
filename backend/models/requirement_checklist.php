<?php 
class Requirement_checklist { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_requirement_checklist fields[cite: 16]
    public $id; 
    public $Requirement_List_ID; 
    public $Requirement_Name; 
    public $Remarks; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read requirement checklist list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_requirement_checklist ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_requirement_checklist WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 16]
        $this->id = $row['id']; 
        $this->Requirement_List_ID = $row['Requirement_List_ID']; 
        $this->Requirement_Name = $row['Requirement_Name']; 
        $this->Remarks = $row['Remarks']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_requirement_checklist SET
            Requirement_List_ID = :Requirement_List_ID,  
            Requirement_Name = :Requirement_Name, 
            Remarks = :Remarks"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Requirement_List_ID = htmlspecialchars(strip_tags($this->Requirement_List_ID)); 
        $this->Requirement_Name = htmlspecialchars(strip_tags($this->Requirement_Name)); 
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks)); 

        // bind values 
        $stmt->bindParam(":Requirement_List_ID", $this->Requirement_List_ID); 
        $stmt->bindParam(":Requirement_Name", $this->Requirement_Name); 
        $stmt->bindParam(":Remarks", $this->Remarks); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_requirement_checklist 
            SET 
            Requirement_List_ID = :Requirement_List_ID,
            Requirement_Name = :Requirement_Name, 
            Remarks = :Remarks 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Requirement_List_ID = htmlspecialchars(strip_tags($this->Requirement_List_ID)); 
        $this->Requirement_Name = htmlspecialchars(strip_tags($this->Requirement_Name)); 
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Requirement_List_ID", $this->Requirement_List_ID); 
        $stmt->bindParam(":Requirement_Name", $this->Requirement_Name); 
        $stmt->bindParam(":Remarks", $this->Remarks); 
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
        $query = "DELETE FROM tbl_requirement_checklist WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_requirement_checklist ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_requirement_checklist"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 16]
        $query = "SELECT * FROM tbl_requirement_checklist
            WHERE Requirement_List_ID LIKE ? OR Requirement_Name LIKE ? OR Remarks LIKE ? OR id LIKE ?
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