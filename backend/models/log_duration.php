<?php 
class Log_duration{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $id; 
 public $Employee_ID; 
 public $Log_In_Date; 
 public $Log_In_Time; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read log_duration list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_log_duration ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update log_duration form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_log_duration WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of log_duration to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Employee_ID = $row['Employee_ID']; 
 $this->Log_In_Date = $row['Log_In_Date']; 
 $this->Log_In_Time = $row['Log_In_Time']; 
 } 

// create log_duration 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_log_duration SET
 Employee_ID=:Employee_ID,  
 Log_In_Date=:Log_In_Date,  
 Log_In_Time=:Log_In_Time"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
 $this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date)); 
 $this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
 // bind values 
 $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
 $stmt->bindParam(":Log_In_Date", $this->Log_In_Date); 
 $stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the log_duration 
function update(){  
 // update query 
 $query = "UPDATE tbl_log_duration 
 SET 
 Employee_ID=:Employee_ID,  
 Log_In_Date=:Log_In_Date,  
 Log_In_Time=:Log_In_Time
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date)); 
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
// bind new values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID); 
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date); 
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the log_duration 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_log_duration WHERE id = ?"; 
  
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


 // read log_durations with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_log_duration ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_log_duration"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_log_duration
 WHERE Employee_ID LIKE ? OR Log_In_Date LIKE ? OR id LIKE ?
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
