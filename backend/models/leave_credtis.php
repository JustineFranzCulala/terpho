<?php 
class Leave_credits{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $Employee_ID;
public $Paid_Time_Off;
public $Sick_Leave;
public $Maternity_Leave;
public $Paternity_Leave;
public $Parental_Leave;
public $Rehabilitation_Leave;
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
 //read leave_credits list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_leave_credits ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update leave_credits form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_leave_credits WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of leave_credits to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id'];
$this->Employee_ID = $row['Employee_ID'];
$this->Paid_Time_Off = $row['Paid_Time_Off'];
$this->Sick_Leave = $row['Sick_Leave'];
$this->Maternity_Leave = $row['Maternity_Leave'];
$this->Paternity_Leave = $row['Paternity_Leave'];
$this->Parental_Leave = $row['Parental_Leave'];
$this->Rehabilitation_Leave = $row['Rehabilitation_Leave'];
$this->Status = $row['Status'];
$this->Remarks = $row['Remarks'];
$this->Created_By = $row['Created_By'];
$this->Date_Created = $row['Date_Created'];
$this->Modified_By = $row['Modified_By'];
$this->Date_Modified = $row['Date_Modified'];
 } 

// create leave_credits 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_leave_credits SET
Employee_ID=:Employee_ID,
Paid_Time_Off=:Paid_Time_Off,
Sick_Leave=:Sick_Leave,
Maternity_Leave=:Maternity_Leave,
Paternity_Leave=:Paternity_Leave,
Parental_Leave=:Parental_Leave,
Rehabilitation_Leave=:Rehabilitation_Leave,
Status=:Status,
Remarks=:Remarks,
Created_By=:Created_By,
Date_Created=:Date_Created,
Modified_By=:Modified_By,
Date_Modified=:Date_Modified"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Paid_Time_Off=htmlspecialchars(strip_tags($this->Paid_Time_Off));
$this->Sick_Leave=htmlspecialchars(strip_tags($this->Sick_Leave));
$this->Maternity_Leave=htmlspecialchars(strip_tags($this->Maternity_Leave));
$this->Paternity_Leave=htmlspecialchars(strip_tags($this->Paternity_Leave));
$this->Parental_Leave=htmlspecialchars(strip_tags($this->Parental_Leave));
$this->Rehabilitation_Leave=htmlspecialchars(strip_tags($this->Rehabilitation_Leave));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
 // bind values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Paid_Time_Off", $this->Paid_Time_Off);
$stmt->bindParam(":Sick_Leave", $this->Sick_Leave);
$stmt->bindParam(":Maternity_Leave", $this->Maternity_Leave);
$stmt->bindParam(":Paternity_Leave", $this->Paternity_Leave);
$stmt->bindParam(":Parental_Leave", $this->Parental_Leave);
$stmt->bindParam(":Rehabilitation_Leave", $this->Rehabilitation_Leave);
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

 // update the leave_credits 
function update(){  
 // update query 
 $query = "UPDATE tbl_leave_credits 
 SET 
Employee_ID=:Employee_ID,
Paid_Time_Off=:Paid_Time_Off,
Sick_Leave=:Sick_Leave,
Maternity_Leave=:Maternity_Leave,
Paternity_Leave=:Paternity_Leave,
Parental_Leave=:Parental_Leave,
Rehabilitation_Leave=:Rehabilitation_Leave,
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
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Paid_Time_Off=htmlspecialchars(strip_tags($this->Paid_Time_Off));
$this->Sick_Leave=htmlspecialchars(strip_tags($this->Sick_Leave));
$this->Maternity_Leave=htmlspecialchars(strip_tags($this->Maternity_Leave));
$this->Paternity_Leave=htmlspecialchars(strip_tags($this->Paternity_Leave));
$this->Parental_Leave=htmlspecialchars(strip_tags($this->Parental_Leave));
$this->Rehabilitation_Leave=htmlspecialchars(strip_tags($this->Rehabilitation_Leave));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Paid_Time_Off", $this->Paid_Time_Off);
$stmt->bindParam(":Sick_Leave", $this->Sick_Leave);
$stmt->bindParam(":Maternity_Leave", $this->Maternity_Leave);
$stmt->bindParam(":Paternity_Leave", $this->Paternity_Leave);
$stmt->bindParam(":Parental_Leave", $this->Parental_Leave);
$stmt->bindParam(":Rehabilitation_Leave", $this->Rehabilitation_Leave);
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


 // delete the leave_credits 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_leave_credits WHERE id = ?"; 
  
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


 // read leave_creditss with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_leave_credits ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_leave_credits"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_leave_credits
 WHERE Employee_ID LIKE ? OR Created_By LIKE ? OR id LIKE ?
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
