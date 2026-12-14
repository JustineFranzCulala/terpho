<?php 
class Requirements { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_requirements fields[cite: 15]
    public $id; 
    public $Requirement_ID; 
    public $Employee_ID; 
    public $Requirement_Name; 
    public $Attachment; 
    public $Requirement_List_ID; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read requirements list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_requirements ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_requirements WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 15]
        $this->id = $row['id']; 
        $this->Requirement_ID = $row['Requirement_ID']; 
        $this->Employee_ID = $row['Employee_ID']; 
        $this->Requirement_Name = $row['Requirement_Name']; 
        $this->Attachment = $row['Attachment']; 
        $this->Requirement_List_ID = $row['Requirement_List_ID']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_requirements SET
            Requirement_ID = :Requirement_ID,  
            Employee_ID = :Employee_ID, 
            Requirement_Name = :Requirement_Name, 
            Attachment = :Attachment, 
            Requirement_List_ID = :Requirement_List_ID"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Requirement_ID = htmlspecialchars(strip_tags($this->Requirement_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Requirement_Name = htmlspecialchars(strip_tags($this->Requirement_Name));
        $this->Attachment = htmlspecialchars(strip_tags($this->Attachment));
        $this->Requirement_List_ID = htmlspecialchars(strip_tags($this->Requirement_List_ID)); 

        // bind values 
        $stmt->bindParam(":Requirement_ID", $this->Requirement_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Requirement_Name", $this->Requirement_Name); 
        $stmt->bindParam(":Attachment", $this->Attachment); 
        $stmt->bindParam(":Requirement_List_ID", $this->Requirement_List_ID); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_requirements 
            SET 
            Requirement_ID = :Requirement_ID,
            Employee_ID = :Employee_ID, 
            Requirement_Name = :Requirement_Name, 
            Attachment = :Attachment, 
            Requirement_List_ID = :Requirement_List_ID 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Requirement_ID = htmlspecialchars(strip_tags($this->Requirement_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Requirement_Name = htmlspecialchars(strip_tags($this->Requirement_Name)); 
        $this->Attachment = htmlspecialchars(strip_tags($this->Attachment));
        $this->Requirement_List_ID = htmlspecialchars(strip_tags($this->Requirement_List_ID)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Requirement_ID", $this->Requirement_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Requirement_Name", $this->Requirement_Name); 
        $stmt->bindParam(":Attachment", $this->Attachment); 
        $stmt->bindParam(":Requirement_List_ID", $this->Requirement_List_ID); 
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
        $query = "DELETE FROM tbl_requirements WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_requirements ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_requirements"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 15]
        $query = "SELECT * FROM tbl_requirements
            WHERE Requirement_ID LIKE ? OR Employee_ID LIKE ? OR Requirement_Name LIKE ? OR Attachment LIKE ? OR Requirement_List_ID LIKE ? OR id LIKE ?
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