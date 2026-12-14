<?php 
class Services { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_services fields[cite: 10]
    public $id; 
    public $Services_ID; 
    public $Services_Title; 
    public $Services_Date; 
    public $Services_Related_1; 
    public $Services_Related_2; 
    public $Services_Related_3; 
    public $Services_Related_4; 
    public $Deliver_Title_1; 
    public $Deliver_Description_1; 
    public $Deliver_Title_2; 
    public $Deliver_Description_2; 
    public $Deliver_Title_3; 
    public $Deliver_Description_3; 
    public $Services_Description; 
    public $Services_Posted; 
    public $Services_Icon; 
    public $Services_Photo; 
    public $Status; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read services list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_services ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_services WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 10]
        $this->id = $row['id']; 
        $this->Services_ID = $row['Services_ID']; 
        $this->Services_Title = $row['Services_Title']; 
        $this->Services_Date = $row['Services_Date']; 
        $this->Services_Related_1 = $row['Services_Related_1']; 
        $this->Services_Related_2 = $row['Services_Related_2']; 
        $this->Services_Related_3 = $row['Services_Related_3']; 
        $this->Services_Related_4 = $row['Services_Related_4']; 
        $this->Deliver_Title_1 = $row['Deliver_Title_1']; 
        $this->Deliver_Description_1 = $row['Deliver_Description_1']; 
        $this->Deliver_Title_2 = $row['Deliver_Title_2']; 
        $this->Deliver_Description_2 = $row['Deliver_Description_2']; 
        $this->Deliver_Title_3 = $row['Deliver_Title_3']; 
        $this->Deliver_Description_3 = $row['Deliver_Description_3']; 
        $this->Services_Description = $row['Services_Description']; 
        $this->Services_Posted = $row['Services_Posted']; 
        $this->Services_Icon = $row['Services_Icon']; 
        $this->Services_Photo = $row['Services_Photo']; 
        $this->Status = $row['Status']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_services SET
            Services_ID = :Services_ID,  
            Services_Title = :Services_Title, 
            Services_Date = :Services_Date, 
            Services_Related_1 = :Services_Related_1, 
            Services_Related_2 = :Services_Related_2, 
            Services_Related_3 = :Services_Related_3, 
            Services_Related_4 = :Services_Related_4, 
            Deliver_Title_1 = :Deliver_Title_1, 
            Deliver_Description_1 = :Deliver_Description_1, 
            Deliver_Title_2 = :Deliver_Title_2, 
            Deliver_Description_2 = :Deliver_Description_2, 
            Deliver_Title_3 = :Deliver_Title_3, 
            Deliver_Description_3 = :Deliver_Description_3, 
            Services_Description = :Services_Description, 
            Services_Posted = :Services_Posted, 
            Services_Icon = :Services_Icon, 
            Services_Photo = :Services_Photo, 
            Status = :Status"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Services_ID = htmlspecialchars(strip_tags($this->Services_ID)); 
        $this->Services_Title = htmlspecialchars(strip_tags($this->Services_Title)); 
        $this->Services_Date = htmlspecialchars(strip_tags($this->Services_Date)); 
        $this->Services_Related_1 = htmlspecialchars(strip_tags($this->Services_Related_1)); 
        $this->Services_Related_2 = htmlspecialchars(strip_tags($this->Services_Related_2)); 
        $this->Services_Related_3 = htmlspecialchars(strip_tags($this->Services_Related_3)); 
        $this->Services_Related_4 = htmlspecialchars(strip_tags($this->Services_Related_4)); 
        $this->Deliver_Title_1 = htmlspecialchars(strip_tags($this->Deliver_Title_1)); 
        $this->Deliver_Description_1 = htmlspecialchars(strip_tags($this->Deliver_Description_1)); 
        $this->Deliver_Title_2 = htmlspecialchars(strip_tags($this->Deliver_Title_2)); 
        $this->Deliver_Description_2 = htmlspecialchars(strip_tags($this->Deliver_Description_2)); 
        $this->Deliver_Title_3 = htmlspecialchars(strip_tags($this->Deliver_Title_3)); 
        $this->Deliver_Description_3 = htmlspecialchars(strip_tags($this->Deliver_Description_3)); 
        $this->Services_Description = htmlspecialchars(strip_tags($this->Services_Description)); 
        $this->Services_Posted = htmlspecialchars(strip_tags($this->Services_Posted)); 
        $this->Services_Icon = htmlspecialchars(strip_tags($this->Services_Icon)); 
        $this->Services_Photo = htmlspecialchars(strip_tags($this->Services_Photo)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 

        // bind values 
        $stmt->bindParam(":Services_ID", $this->Services_ID); 
        $stmt->bindParam(":Services_Title", $this->Services_Title); 
        $stmt->bindParam(":Services_Date", $this->Services_Date); 
        $stmt->bindParam(":Services_Related_1", $this->Services_Related_1); 
        $stmt->bindParam(":Services_Related_2", $this->Services_Related_2); 
        $stmt->bindParam(":Services_Related_3", $this->Services_Related_3); 
        $stmt->bindParam(":Services_Related_4", $this->Services_Related_4); 
        $stmt->bindParam(":Deliver_Title_1", $this->Deliver_Title_1); 
        $stmt->bindParam(":Deliver_Description_1", $this->Deliver_Description_1); 
        $stmt->bindParam(":Deliver_Title_2", $this->Deliver_Title_2); 
        $stmt->bindParam(":Deliver_Description_2", $this->Deliver_Description_2); 
        $stmt->bindParam(":Deliver_Title_3", $this->Deliver_Title_3); 
        $stmt->bindParam(":Deliver_Description_3", $this->Deliver_Description_3); 
        $stmt->bindParam(":Services_Description", $this->Services_Description); 
        $stmt->bindParam(":Services_Posted", $this->Services_Posted); 
        $stmt->bindParam(":Services_Icon", $this->Services_Icon); 
        $stmt->bindParam(":Services_Photo", $this->Services_Photo); 
        $stmt->bindParam(":Status", $this->Status); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_services 
            SET 
            Services_ID = :Services_ID,
            Services_Title = :Services_Title, 
            Services_Date = :Services_Date, 
            Services_Related_1 = :Services_Related_1, 
            Services_Related_2 = :Services_Related_2, 
            Services_Related_3 = :Services_Related_3, 
            Services_Related_4 = :Services_Related_4, 
            Deliver_Title_1 = :Deliver_Title_1, 
            Deliver_Description_1 = :Deliver_Description_1, 
            Deliver_Title_2 = :Deliver_Title_2, 
            Deliver_Description_2 = :Deliver_Description_2, 
            Deliver_Title_3 = :Deliver_Title_3, 
            Deliver_Description_3 = :Deliver_Description_3, 
            Services_Description = :Services_Description, 
            Services_Posted = :Services_Posted, 
            Services_Icon = :Services_Icon, 
            Services_Photo = :Services_Photo, 
            Status = :Status 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Services_ID = htmlspecialchars(strip_tags($this->Services_ID)); 
        $this->Services_Title = htmlspecialchars(strip_tags($this->Services_Title)); 
        $this->Services_Date = htmlspecialchars(strip_tags($this->Services_Date)); 
        $this->Services_Related_1 = htmlspecialchars(strip_tags($this->Services_Related_1)); 
        $this->Services_Related_2 = htmlspecialchars(strip_tags($this->Services_Related_2)); 
        $this->Services_Related_3 = htmlspecialchars(strip_tags($this->Services_Related_3)); 
        $this->Services_Related_4 = htmlspecialchars(strip_tags($this->Services_Related_4)); 
        $this->Deliver_Title_1 = htmlspecialchars(strip_tags($this->Deliver_Title_1)); 
        $this->Deliver_Description_1 = htmlspecialchars(strip_tags($this->Deliver_Description_1)); 
        $this->Deliver_Title_2 = htmlspecialchars(strip_tags($this->Deliver_Title_2)); 
        $this->Deliver_Description_2 = htmlspecialchars(strip_tags($this->Deliver_Description_2)); 
        $this->Deliver_Title_3 = htmlspecialchars(strip_tags($this->Deliver_Title_3)); 
        $this->Deliver_Description_3 = htmlspecialchars(strip_tags($this->Deliver_Description_3)); 
        $this->Services_Description = htmlspecialchars(strip_tags($this->Services_Description)); 
        $this->Services_Posted = htmlspecialchars(strip_tags($this->Services_Posted)); 
        $this->Services_Icon = htmlspecialchars(strip_tags($this->Services_Icon)); 
        $this->Services_Photo = htmlspecialchars(strip_tags($this->Services_Photo)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Services_ID", $this->Services_ID); 
        $stmt->bindParam(":Services_Title", $this->Services_Title); 
        $stmt->bindParam(":Services_Date", $this->Services_Date); 
        $stmt->bindParam(":Services_Related_1", $this->Services_Related_1); 
        $stmt->bindParam(":Services_Related_2", $this->Services_Related_2); 
        $stmt->bindParam(":Services_Related_3", $this->Services_Related_3); 
        $stmt->bindParam(":Services_Related_4", $this->Services_Related_4); 
        $stmt->bindParam(":Deliver_Title_1", $this->Deliver_Title_1); 
        $stmt->bindParam(":Deliver_Description_1", $this->Deliver_Description_1); 
        $stmt->bindParam(":Deliver_Title_2", $this->Deliver_Title_2); 
        $stmt->bindParam(":Deliver_Description_2", $this->Deliver_Description_2); 
        $stmt->bindParam(":Deliver_Title_3", $this->Deliver_Title_3); 
        $stmt->bindParam(":Deliver_Description_3", $this->Deliver_Description_3); 
        $stmt->bindParam(":Services_Description", $this->Services_Description); 
        $stmt->bindParam(":Services_Posted", $this->Services_Posted); 
        $stmt->bindParam(":Services_Icon", $this->Services_Icon); 
        $stmt->bindParam(":Services_Photo", $this->Services_Photo); 
        $stmt->bindParam(":Status", $this->Status); 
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
        $query = "DELETE FROM tbl_services WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_services ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_services"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 10]
        $query = "SELECT * FROM tbl_services
            WHERE Services_ID LIKE ? OR Services_Title LIKE ? OR Services_Date LIKE ? OR Services_Description LIKE ? OR Status LIKE ? OR id LIKE ?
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