<?php 
class Emp_type{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $id; 
 public $Employee_Type_ID; 
 public $Employee_Type_Name; 
 public $Employee_Type_Description; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read emp_type list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_emp_type ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update emp_type form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_emp_type WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of emp_type to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Employee_Type_ID = $row['Employee_Type_ID']; 
 $this->Employee_Type_Name = $row['Employee_Type_Name'];  
 $this->Employee_Type_Description = $row['Employee_Type_Description']; 
 } 

// create emp_type 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_emp_type SET
 Employee_Type_ID=:Employee_Type_ID,  
 Employee_Type_Name=:Employee_Type_Name,  
 Employee_Type_Description=:Employee_Type_Description"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Employee_Type_ID=htmlspecialchars(strip_tags($this->Employee_Type_ID)); 
 $this->Employee_Type_Name=htmlspecialchars(strip_tags($this->Employee_Type_Name)); 
 $this->Employee_Type_Description=htmlspecialchars(strip_tags($this->Employee_Type_Description)); 
 // bind values 
 $stmt->bindParam(":Employee_Type_ID", $this->Employee_Type_ID); 
 $stmt->bindParam(":Employee_Type_Name", $this->Employee_Type_Name); 
 $stmt->bindParam(":Employee_Type_Description", $this->Employee_Type_Description); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the emp_type 
function update(){  
 // update query 
 $query = "UPDATE tbl_emp_type 
 SET 
 Employee_Type_ID=:Employee_Type_ID,  
 Employee_Type_Name=:Employee_Type_Name,  
 Employee_Type_Description=:Employee_Type_Description
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
// sanitize 
$this->Employee_Type_ID=htmlspecialchars(strip_tags($this->Employee_Type_ID)); 
$this->Employee_Type_Name=htmlspecialchars(strip_tags($this->Employee_Type_Name)); 
$this->Employee_Type_Description=htmlspecialchars(strip_tags($this->Employee_Type_Description)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Employee_Type_ID", $this->Employee_Type_ID); 
$stmt->bindParam(":Employee_Type_Name", $this->Employee_Type_Name); 
$stmt->bindParam(":Employee_Type_Description", $this->Employee_Type_Description); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the emp_type 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_emp_type WHERE id = ?"; 
  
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


 // read emp_types with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_emp_type ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_emp_type"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_emp_type
 WHERE Employee_Type_ID LIKE ? OR Employee_Type_Name LIKE ? OR id LIKE ?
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
