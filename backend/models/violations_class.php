<?php 
class Violations_class {  
    // database connection and table name 
    private $conn; 
     
    // object properties 
    public $id; 
    public $Offense_Class_ID; 
    public $Offense_Class_Code; 
    public $Offense_Class_Description; 
    public $Offense_Class_Period; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read violation class list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_violations_class ORDER BY id ASC"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
         
        // execute query 
        $stmt->execute(); 
         
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_violations_class WHERE id = ?"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties 
        $this->id = $row['id']; 
        $this->Offense_Class_ID = $row['Offense_Class_ID']; 
        $this->Offense_Class_Code = $row['Offense_Class_Code']; 
        $this->Offense_Class_Description = $row['Offense_Class_Description']; 
        $this->Offense_Class_Period = $row['Offense_Class_Period']; 
    } 

    // create violation class 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_violations_class SET 
            Offense_Class_ID=:Offense_Class_ID,  
            Offense_Class_Code=:Offense_Class_Code, 
            Offense_Class_Description=:Offense_Class_Description, 
            Offense_Class_Period=:Offense_Class_Period"; 
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        // sanitize 
        $this->Offense_Class_ID=htmlspecialchars(strip_tags($this->Offense_Class_ID)); 
        $this->Offense_Class_Code=htmlspecialchars(strip_tags($this->Offense_Class_Code)); 
        $this->Offense_Class_Description=htmlspecialchars(strip_tags($this->Offense_Class_Description)); 
        $this->Offense_Class_Period=htmlspecialchars(strip_tags($this->Offense_Class_Period)); 
        // bind values 
        $stmt->bindParam(":Offense_Class_ID", $this->Offense_Class_ID); 
        $stmt->bindParam(":Offense_Class_Code", $this->Offense_Class_Code); 
        $stmt->bindParam(":Offense_Class_Description", $this->Offense_Class_Description); 
        $stmt->bindParam(":Offense_Class_Period", $this->Offense_Class_Period); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update the violation class 
    function update(){  
        // update query 
        $query = "UPDATE tbl_violations_class 
            SET 
                Offense_Class_ID=:Offense_Class_ID, 
                Offense_Class_Code=:Offense_Class_Code, 
                Offense_Class_Description=:Offense_Class_Description, 
                Offense_Class_Period=:Offense_Class_Period 
            WHERE 
                id = :id"; 
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // sanitize 
        $this->Offense_Class_ID=htmlspecialchars(strip_tags($this->Offense_Class_ID)); 
        $this->Offense_Class_Code=htmlspecialchars(strip_tags($this->Offense_Class_Code)); 
        $this->Offense_Class_Description=htmlspecialchars(strip_tags($this->Offense_Class_Description)); 
        $this->Offense_Class_Period=htmlspecialchars(strip_tags($this->Offense_Class_Period)); 
        $this->id=htmlspecialchars(strip_tags($this->id)); 
        // bind new values 
        $stmt->bindParam(":Offense_Class_ID", $this->Offense_Class_ID); 
        $stmt->bindParam(":Offense_Class_Code", $this->Offense_Class_Code); 
        $stmt->bindParam(":Offense_Class_Description", $this->Offense_Class_Description); 
        $stmt->bindParam(":Offense_Class_Period", $this->Offense_Class_Period); 
        $stmt->bindParam(":id", $this->id); 
        // execute the query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete the violation class 
    function delete(){  
        // delete query 
        $query = "DELETE FROM tbl_violations_class WHERE id = ?"; 
         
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

    // read violation classes with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        // select query 
        $query = "SELECT * FROM tbl_violations_class ORDER BY id DESC LIMIT ?, ?"; 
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

    // used for paging 
    public function count(){ 
        $query = "SELECT COUNT(*) as total_rows FROM tbl_violations_class"; 
         
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
         
        return $row['total_rows']; 
    } 

    // search violation classes 
    function search($keywords){  
        // select all query 
        $query = "SELECT * FROM tbl_violations_class 
            WHERE Offense_Class_ID LIKE ? OR Offense_Class_Code LIKE ? OR Offense_Class_Description LIKE ? OR id LIKE ? 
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
// execute query 
$stmt->execute(); 
return $stmt; 
} 
} 
?>