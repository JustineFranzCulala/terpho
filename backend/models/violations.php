<?php 
class Violations { 
    // database connection and table name 
    private $conn; 
    
    // object properties 
    public $id; 
    public $Violation_ID; 
    public $Violation_Name; 
    public $Description; 
    public $Points; 
    public $Offense_Class_ID; 
    public $Remarks; 
    public $Created_By; 
    public $Date_Created; 
    public $Modified_By; 
    public $Date_Modified; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read violation list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_violations ORDER BY id ASC"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
         
        // execute query 
        $stmt->execute(); 
         
        return $stmt; 
    } 

    // used when filling up the update violation form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_violations WHERE id = ?"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id of violation to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties 
        $this->id = $row['id']; 
        $this->Violation_ID = $row['Violation_ID']; 
        $this->Violation_Name = $row['Violation_Name']; 
        $this->Description = $row['Description']; 
        $this->Points = $row['Points']; 
        $this->Offense_Class_ID = $row['Offense_Class_ID']; 
        $this->Remarks = $row['Remarks']; 
        $this->Created_By = $row['Created_By']; 
        $this->Date_Created = $row['Date_Created']; 
        $this->Modified_By = $row['Modified_By']; 
        $this->Date_Modified = $row['Date_Modified']; 
    } 

    // create violation 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_violations SET
            Violation_ID=:Violation_ID,  
            Violation_Name=:Violation_Name, 
            Description=:Description, 
            Points=:Points, 
            Offense_Class_ID=:Offense_Class_ID, 
            Remarks=:Remarks, 
            Created_By=:Created_By, 
            Date_Created=:Date_Created, 
            Modified_By=:Modified_By, 
            Date_Modified=:Date_Modified"; 
         
        // prepare query 
        $stmt = $this->conn->prepare($query); 
         
        // sanitize 
        $this->Violation_ID=htmlspecialchars(strip_tags($this->Violation_ID)); 
        $this->Violation_Name=htmlspecialchars(strip_tags($this->Violation_Name)); 
        $this->Description=htmlspecialchars(strip_tags($this->Description)); 
        $this->Points=htmlspecialchars(strip_tags($this->Points)); 
        $this->Offense_Class_ID=htmlspecialchars(strip_tags($this->Offense_Class_ID)); 
        $this->Remarks=htmlspecialchars(strip_tags($this->Remarks)); 
        $this->Created_By=htmlspecialchars(strip_tags($this->Created_By)); 
        $this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created)); 
        $this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By)); 
        $this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified)); 
         
        // bind values 
        $stmt->bindParam(":Violation_ID", $this->Violation_ID); 
        $stmt->bindParam(":Violation_Name", $this->Violation_Name); 
        $stmt->bindParam(":Description", $this->Description); 
        $stmt->bindParam(":Points", $this->Points); 
        $stmt->bindParam(":Offense_Class_ID", $this->Offense_Class_ID); 
        $stmt->bindParam(":Remarks", $this->Remarks); 
        $stmt->bindParam(":Created_By", $this->Created_By); 
        $stmt->bindParam(":Date_Created", $this->Date_Created); 
        $stmt->bindParam(":Modified_By", $this->Modified_By); 
        $stmt->bindParam(":Date_Modified", $this->Date_Modified); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update the violation 
    function update(){  
        // update query 
        $query = "UPDATE tbl_violations 
            SET 
            Violation_ID=:Violation_ID,
            Violation_Name=:Violation_Name, 
            Description=:Description, 
            Points=:Points, 
            Offense_Class_ID=:Offense_Class_ID, 
            Remarks=:Remarks, 
            Created_By=:Created_By, 
            Date_Created=:Date_Created, 
            Modified_By=:Modified_By, 
            Date_Modified=:Date_Modified 
            WHERE 
            id = :id"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
         
        // sanitize 
        $this->Violation_ID=htmlspecialchars(strip_tags($this->Violation_ID)); 
        $this->Violation_Name=htmlspecialchars(strip_tags($this->Violation_Name)); 
        $this->Description=htmlspecialchars(strip_tags($this->Description)); 
        $this->Points=htmlspecialchars(strip_tags($this->Points)); 
        $this->Offense_Class_ID=htmlspecialchars(strip_tags($this->Offense_Class_ID)); 
        $this->Remarks=htmlspecialchars(strip_tags($this->Remarks)); 
        $this->Created_By=htmlspecialchars(strip_tags($this->Created_By)); 
        $this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created)); 
        $this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By)); 
        $this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified)); 
        $this->id=htmlspecialchars(strip_tags($this->id)); 
         
        // bind new values 
        $stmt->bindParam(":Violation_ID", $this->Violation_ID); 
        $stmt->bindParam(":Violation_Name", $this->Violation_Name); 
        $stmt->bindParam(":Description", $this->Description); 
        $stmt->bindParam(":Points", $this->Points); 
        $stmt->bindParam(":Offense_Class_ID", $this->Offense_Class_ID); 
        $stmt->bindParam(":Remarks", $this->Remarks); 
        $stmt->bindParam(":Created_By", $this->Created_By); 
        $stmt->bindParam(":Date_Created", $this->Date_Created); 
        $stmt->bindParam(":Modified_By", $this->Modified_By); 
        $stmt->bindParam(":Date_Modified", $this->Date_Modified); 
        $stmt->bindParam(":id", $this->id); 

        // execute the query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete the violation 
    function delete(){  
        // delete query 
        $query = "DELETE FROM tbl_violations WHERE id = ?"; 
         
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

    // read violations with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        // select query 
        $query = "SELECT * FROM tbl_violations ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_violations"; 
         
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
         
        return $row['total_rows']; 
    } 

    // search violations 
    function search($keywords){  
        // select all query 
        $query = "SELECT * FROM tbl_violations
            WHERE Violation_ID LIKE ? OR Violation_Name LIKE ? OR Description LIKE ? OR Points LIKE ? OR Offense_Class_ID LIKE ? OR Remarks LIKE ? OR id LIKE ?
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