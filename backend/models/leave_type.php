<?php 
class Leave_type{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $Leave_ID;
public $Leave_Name;
public $Leave_Description;
public $Employee_Status;
public $Status;
public $Remarks;
public $Created_By;
public $Date_Created;
public $Modified_By;
public $Date_Modified;

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read leave_type list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_leave_type ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update leave_type form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_leave_type WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of leave_type to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id'];
$this->Leave_ID = $row['Leave_ID'];
$this->Leave_Name = $row['Leave_Name'];
$this->Leave_Description = $row['Leave_Description'];
$this->Employee_Status = $row['Employee_Status'];
$this->Status = $row['Status'];
$this->Remarks = $row['Remarks'];
$this->Created_By = $row['Created_By'];
$this->Date_Created = $row['Date_Created'];
$this->Modified_By = $row['Modified_By'];
$this->Date_Modified = $row['Date_Modified'];
 } 

// create leave_type 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_leave_type SET
Leave_ID=:Leave_ID,
Leave_Name=:Leave_Name,
Leave_Description=:Leave_Description,
Employee_Status=:Employee_Status,
Status=:Status,
Remarks=:Remarks,
Created_By=:Created_By,
Date_Created=:Date_Created,
Modified_By=:Modified_By,
Date_Modified=:Date_Modified"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Leave_ID=htmlspecialchars(strip_tags($this->Leave_ID));
$this->Leave_Name=htmlspecialchars(strip_tags($this->Leave_Name));
$this->Leave_Description=htmlspecialchars(strip_tags($this->Leave_Description));
$this->Employee_Status=htmlspecialchars(strip_tags($this->Employee_Status));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
 // bind values 
$stmt->bindParam(":Leave_ID", $this->Leave_ID);
$stmt->bindParam(":Leave_Name", $this->Leave_Name);
$stmt->bindParam(":Leave_Description", $this->Leave_Description);
$stmt->bindParam(":Employee_Status", $this->Employee_Status);
$stmt->bindParam(":Status", $this->Status);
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

 // update the leave_type 
function update(){  
 // update query 
 $query = "UPDATE tbl_leave_type 
 SET 
Leave_ID=:Leave_ID,
Leave_Name=:Leave_Name,
Leave_Description=:Leave_Description,
Employee_Status=:Employee_Status,
Status=:Status,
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
$this->Leave_ID=htmlspecialchars(strip_tags($this->Leave_ID));
$this->Leave_Name=htmlspecialchars(strip_tags($this->Leave_Name));
$this->Leave_Description=htmlspecialchars(strip_tags($this->Leave_Description));
$this->Employee_Status=htmlspecialchars(strip_tags($this->Employee_Status));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Leave_ID", $this->Leave_ID);
$stmt->bindParam(":Leave_Name", $this->Leave_Name);
$stmt->bindParam(":Leave_Description", $this->Leave_Description);
$stmt->bindParam(":Employee_Status", $this->Employee_Status);
$stmt->bindParam(":Status", $this->Status);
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


 // delete the leave_type 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_leave_type WHERE id = ?"; 
  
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


 // read leave_types with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_leave_type ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_leave_type"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_leave_type
 WHERE Leave_ID LIKE ? OR Leave_Name LIKE ? OR id LIKE ?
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
