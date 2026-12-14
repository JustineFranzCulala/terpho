<?php 
class Audit{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Employee_ID; 
public $Module_Name;
public $Action_Taken; 
public $Date; 
public $Time; 
public $Reference_ID; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read audit list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_audit ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update audit form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_audit WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of audit to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id']; 
$this->Employee_ID = $row['Employee_ID']; 
$this->Module_Name = $row['Module_Name'];
$this->Action_Taken = $row['Action_Taken']; 
$this->Date = $row['Date']; 
$this->Time = $row['Time']; 
$this->Reference_ID = $row['Reference_ID'];
 } 

// create audit 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_audit SET
 Employee_ID=:Employee_ID,  
 Module_Name=:Module_Name,  
 Action_Taken=:Action_Taken,  
 Date=:Date,  
 Time=:Time,  
 Reference_ID=:Reference_ID"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
$this->Module_Name=htmlspecialchars(strip_tags($this->Module_Name));
$this->Action_Taken=htmlspecialchars(strip_tags($this->Action_Taken)); 
$this->Date=htmlspecialchars(strip_tags($this->Date)); 
$this->Time=htmlspecialchars(strip_tags($this->Time)); 
$this->Reference_ID=htmlspecialchars(strip_tags($this->Reference_ID)); 
// bind values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID); 
$stmt->bindParam(":Module_Name", $this->Module_Name);
$stmt->bindParam(":Action_Taken", $this->Action_Taken); 
$stmt->bindParam(":Date", $this->Date); 
$stmt->bindParam(":Time", $this->Time); 
$stmt->bindParam(":Reference_ID", $this->Reference_ID); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the audit 
function update(){  
 // update query 
 $query = "UPDATE tbl_audit 
 SET 
 Employee_ID=:Employee_ID,  
 Module_Name=:Module_Name,  
 Action_Taken=:Action_Taken,  
 Date=:Date,  
 Time=:Time,  
 Reference_ID=:Reference_ID
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
$this->Module_Name=htmlspecialchars(strip_tags($this->Module_Name));
$this->Action_Taken=htmlspecialchars(strip_tags($this->Action_Taken)); 
$this->Date=htmlspecialchars(strip_tags($this->Date)); 
$this->Time=htmlspecialchars(strip_tags($this->Time)); 
$this->Reference_ID=htmlspecialchars(strip_tags($this->Reference_ID)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID); 
$stmt->bindParam(":Module_Name", $this->Module_Name);
$stmt->bindParam(":Action_Taken", $this->Action_Taken); 
$stmt->bindParam(":Date", $this->Date); 
$stmt->bindParam(":Time", $this->Time); 
$stmt->bindParam(":Reference_ID", $this->Reference_ID); 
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
 $query = "DELETE FROM tbl_audit WHERE id = ?"; 
  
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


 // read audit with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_audit ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_audit"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_audit
 WHERE Employee_ID LIKE ? OR Module_Name LIKE ? OR id LIKE ?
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
