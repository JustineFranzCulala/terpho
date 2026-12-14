<?php 
class Holiday{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Holiday_ID; 
public $Holiday_Date;
public $Holiday_Name; 
public $Holiday_Description; 
public $Holiday_Rate; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read holiday list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_holiday ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update holiday form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_holiday WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of holiday to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id']; 
$this->Holiday_ID = $row['Holiday_ID']; 
$this->Holiday_Date = $row['Holiday_Date'];
$this->Holiday_Name = $row['Holiday_Name']; 
$this->Holiday_Description = $row['Holiday_Description']; 
$this->Holiday_Rate = $row['Holiday_Rate'];
 } 

// create holiday 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_holiday SET
 Holiday_ID=:Holiday_ID,  
 Holiday_Date=:Holiday_Date,  
 Holiday_Name=:Holiday_Name,    
 Holiday_Description=:Holiday_Description,  
 Holiday_Rate=:Holiday_Rate"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Holiday_ID=htmlspecialchars(strip_tags($this->Holiday_ID)); 
$this->Holiday_Date=htmlspecialchars(strip_tags($this->Holiday_Date));
$this->Holiday_Name=htmlspecialchars(strip_tags($this->Holiday_Name)); 
$this->Holiday_Description=htmlspecialchars(strip_tags($this->Holiday_Description)); 
$this->Holiday_Rate=htmlspecialchars(strip_tags($this->Holiday_Rate)); 
// bind values 
$stmt->bindParam(":Holiday_ID", $this->Holiday_ID); 
$stmt->bindParam(":Holiday_Date", $this->Holiday_Date);
$stmt->bindParam(":Holiday_Name", $this->Holiday_Name); 
$stmt->bindParam(":Holiday_Description", $this->Holiday_Description); 
$stmt->bindParam(":Holiday_Rate", $this->Holiday_Rate); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the holiday 
function update(){  
 // update query 
 $query = "UPDATE tbl_holiday 
 SET 
 Holiday_ID=:Holiday_ID,  
 Holiday_Date=:Holiday_Date,  
 Holiday_Name=:Holiday_Name,  
 Holiday_Description=:Holiday_Description,  
 Holiday_Rate=:Holiday_Rate
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Holiday_ID=htmlspecialchars(strip_tags($this->Holiday_ID)); 
$this->Holiday_Date=htmlspecialchars(strip_tags($this->Holiday_Date));
$this->Holiday_Name=htmlspecialchars(strip_tags($this->Holiday_Name)); 
$this->Holiday_Description=htmlspecialchars(strip_tags($this->Holiday_Description)); 
$this->Holiday_Rate=htmlspecialchars(strip_tags($this->Holiday_Rate)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Holiday_ID", $this->Holiday_ID); 
$stmt->bindParam(":Holiday_Date", $this->Holiday_Date);
$stmt->bindParam(":Holiday_Name", $this->Holiday_Name); 
$stmt->bindParam(":Holiday_Description", $this->Holiday_Description); 
$stmt->bindParam(":Holiday_Rate", $this->Holiday_Rate); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the holiday 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_holiday WHERE id = ?"; 
  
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


 // read holiday with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_holiday ORDER BY id DESC LIMIT ?, ?"; 
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind variable values 
 $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT); 
 $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT); 
 // execute query 
 $stmt->execute(); 
 // return values from database 
 return $stmt; 
 } 

  // used for paging products 
 public function count(){ 
 $query = "SELECT COUNT(*) as total_rows FROM tbl_holiday"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_holiday
 WHERE Holiday_ID LIKE ? OR Holiday_Date LIKE ? OR id LIKE ?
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
 // execute query 
 $stmt->execute(); 
 return $stmt; 
 } 

} 
?> 
