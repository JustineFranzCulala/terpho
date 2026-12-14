<?php 
class Emp_dept{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Employee_ID; 
public $Department_ID; 
public $Position_ID; 
public $Room_ID; 
public $Deployment_Date; 
public $Deployment_Status; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read emp_dept list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_emp_dept ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update emp_dept form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_emp_dept WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of emp_dept to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Employee_ID = $row['Employee_ID']; 
 $this->Department_ID = $row['Department_ID']; 
 $this->Position_ID = $row['Position_ID']; 
 $this->Room_ID = $row['Room_ID']; 
 $this->Deployment_Date = $row['Deployment_Date']; 
 $this->Deployment_Status = $row['Deployment_Status']; 
 } 

// create emp_dept 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_emp_dept SET
 Employee_ID=:Employee_ID,  
 Department_ID=:Department_ID,  
 Position_ID=:Position_ID,  
 Room_ID=:Room_ID,  
 Deployment_Date=:Deployment_Date,  
 Deployment_Status=:Deployment_Status"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
 $this->Department_ID=htmlspecialchars(strip_tags($this->Department_ID)); 
 $this->Position_ID=htmlspecialchars(strip_tags($this->Position_ID)); 
 $this->Room_ID=htmlspecialchars(strip_tags($this->Room_ID)); 
 $this->Deployment_Date=htmlspecialchars(strip_tags($this->Deployment_Date)); 
 $this->Deployment_Status=htmlspecialchars(strip_tags($this->Deployment_Status)); 
 // bind values 
 $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
 $stmt->bindParam(":Department_ID", $this->Department_ID); 
 $stmt->bindParam(":Position_ID", $this->Position_ID); 
 $stmt->bindParam(":Room_ID", $this->Room_ID); 
 $stmt->bindParam(":Deployment_Date", $this->Deployment_Date); 
 $stmt->bindParam(":Deployment_Status", $this->Deployment_Status); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the emp_dept 
function update(){  
 // update query 
 $query = "UPDATE tbl_emp_dept 
 SET 
 Employee_ID=:Employee_ID,  
 Department_ID=:Department_ID,  
 Position_ID=:Position_ID,  
 Room_ID=:Room_ID,  
 Deployment_Date=:Deployment_Date,  
 Deployment_Status=:Deployment_Status
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
$this->Department_ID=htmlspecialchars(strip_tags($this->Department_ID)); 
$this->Position_ID=htmlspecialchars(strip_tags($this->Position_ID)); 
$this->Room_ID=htmlspecialchars(strip_tags($this->Room_ID)); 
$this->Deployment_Date=htmlspecialchars(strip_tags($this->Deployment_Date)); 
$this->Deployment_Status=htmlspecialchars(strip_tags($this->Deployment_Status)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
// bind new values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID); 
$stmt->bindParam(":Department_ID", $this->Department_ID); 
$stmt->bindParam(":Position_ID", $this->Position_ID); 
$stmt->bindParam(":Room_ID", $this->Room_ID); 
$stmt->bindParam(":Deployment_Date", $this->Deployment_Date); 
$stmt->bindParam(":Deployment_Status", $this->Deployment_Status); 
$stmt->bindParam(":id", $this->id); 
// execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the emp_dept 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_emp_dept WHERE id = ?"; 
  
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


 // read emp_depts with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_emp_dept ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_emp_dept"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_emp_dept
 WHERE Employee_ID LIKE ? OR Department_ID LIKE ? OR id LIKE ?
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
