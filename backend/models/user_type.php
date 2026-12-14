<?php 
class User_type {  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $id; 
 public $Type_ID; 
 public $Type_Name; 
 public $Type_Description; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read user_type list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_user_type ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update user_type form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_user_type WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of user_type to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Type_ID = $row['Type_ID']; 
 $this->Type_Name = $row['Type_Name']; 
 $this->Type_Description = $row['Type_Description']; 
 } 

// create user_type 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_user_type SET
 Type_ID=:Type_ID,  
 Type_Name=:Type_Name, 
 Type_Description=:Type_Description"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Type_ID=htmlspecialchars(strip_tags($this->Type_ID)); 
 $this->Type_Name=htmlspecialchars(strip_tags($this->Type_Name)); 
 $this->Type_Description=htmlspecialchars(strip_tags($this->Type_Description)); 
 // bind values 
 $stmt->bindParam(":Type_ID", $this->Type_ID); 
 $stmt->bindParam(":Type_Name", $this->Type_Name); 
 $stmt->bindParam(":Type_Description", $this->Type_Description); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the user_type 
function update(){  
 // update query 
 $query = "UPDATE tbl_user_type 
 SET 
 Type_ID=:Type_ID,
 Type_Name=:Type_Name, 
 Type_Description=:Type_Description 
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Type_ID=htmlspecialchars(strip_tags($this->Type_ID));
$this->Type_Name=htmlspecialchars(strip_tags($this->Type_Name)); 
$this->Type_Description=htmlspecialchars(strip_tags($this->Type_Description)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Type_ID", $this->Type_ID); 
$stmt->bindParam(":Type_Name", $this->Type_Name); 
$stmt->bindParam(":Type_Description", $this->Type_Description); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the user_type 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_user_type WHERE id = ?"; 
  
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


 // read user_types with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_user_type ORDER BY id DESC LIMIT ?, ?"; 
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

  // used for paging count 
 public function count(){ 
 $query = "SELECT COUNT(*) as total_rows FROM tbl_user_type"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search user_types 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_user_type
 WHERE Type_ID LIKE ? OR Type_Name LIKE ? OR Type_Description LIKE ? OR id LIKE ?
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