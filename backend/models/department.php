<?php 
class Department{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Department_ID; 
public $Department_Name; 
public $Department_Description; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read department list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_department ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update department form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_department WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of department to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Department_ID = $row['Department_ID']; 
 $this->Department_Name = $row['Department_Name'];
  $this->Department_Description = $row['Department_Description']; 
 } 

// create department 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_department SET
 Department_ID=:Department_ID,  
 Department_Name=:Department_Name,  
 Department_Description=:Department_Description"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Department_ID=htmlspecialchars(strip_tags($this->Department_ID)); 
$this->Department_Name=htmlspecialchars(strip_tags($this->Department_Name)); 
$this->Department_Description=htmlspecialchars(strip_tags($this->Department_Description)); 
// bind values 
$stmt->bindParam(":Department_ID", $this->Department_ID); 
$stmt->bindParam(":Department_Name", $this->Department_Name); 
$stmt->bindParam(":Department_Description", $this->Department_Description); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the department 
function update(){  
 // update query 
 $query = "UPDATE tbl_department 
 SET 
 Department_ID=:Department_ID,
 Department_Name=:Department_Name ,
 Department_Description=:Department_Description 
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Department_ID=htmlspecialchars(strip_tags($this->Department_ID)); 
$this->Department_Name=htmlspecialchars(strip_tags($this->Department_Name)); 
$this->Department_Description=htmlspecialchars(strip_tags($this->Department_Description)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Department_ID", $this->Department_ID); 
$stmt->bindParam(":Department_Name", $this->Department_Name); 
$stmt->bindParam(":Department_Description", $this->Department_Description); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the department 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_department WHERE id = ?"; 
  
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


 // read department with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_department ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_department"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_department
 WHERE Department_ID LIKE ? OR Department_Name LIKE ? OR id LIKE ?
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
