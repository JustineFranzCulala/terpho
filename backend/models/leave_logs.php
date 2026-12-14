<?php 
class Leave_logs{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $LeaveReq_ID;
public $Employee_ID;
public $Attendance_Date_In;
public $Log_In_Date;
public $Log_In_Time;
public $Log_Out_Date;
public $Log_Out_Time;
public $Log_In_Remarks;
public $Log_Out_Remarks;
public $Leave_Pay;
public $Status;
public $Remarks;

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read leave_logs list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_leave_logs ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update leave_logs form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_leave_logs WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of leave_logs to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id'];
$this->LeaveReq_ID = $row['LeaveReq_ID'];
$this->Employee_ID = $row['Employee_ID'];
$this->Attendance_Date_In = $row['Attendance_Date_In'];
$this->Log_In_Date = $row['Log_In_Date'];
$this->Log_In_Time = $row['Log_In_Time'];
$this->Log_Out_Date = $row['Log_Out_Date'];
$this->Log_Out_Time = $row['Log_Out_Time'];
$this->Log_In_Remarks = $row['Log_In_Remarks'];
$this->Log_Out_Remarks = $row['Log_Out_Remarks'];
$this->Leave_Pay = $row['Leave_Pay'];
$this->Status = $row['Status'];
$this->Remarks = $row['Remarks'];
 } 

// create leave_logs 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_leave_logs SET
LeaveReq_ID=:LeaveReq_ID,
Employee_ID=:Employee_ID,
Attendance_Date_In=:Attendance_Date_In,
Log_In_Date=:Log_In_Date,
Log_In_Time=:Log_In_Time,
Log_Out_Date=:Log_Out_Date,
Log_Out_Time=:Log_Out_Time,
Log_In_Remarks=:Log_In_Remarks,
Log_Out_Remarks=:Log_Out_Remarks,
Leave_Pay=:Leave_Pay,
Status=:Status,
Remarks=:Remarks"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->LeaveReq_ID=htmlspecialchars(strip_tags($this->LeaveReq_ID));
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Attendance_Date_In=htmlspecialchars(strip_tags($this->Attendance_Date_In));
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date));
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time));
$this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date));
$this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time));
$this->Log_In_Remarks=htmlspecialchars(strip_tags($this->Log_In_Remarks));
$this->Log_Out_Remarks=htmlspecialchars(strip_tags($this->Log_Out_Remarks));
$this->Leave_Pay=htmlspecialchars(strip_tags($this->Leave_Pay));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
 // bind values 
$stmt->bindParam(":LeaveReq_ID", $this->LeaveReq_ID);
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In);
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time);
$stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date);
$stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time);
$stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks);
$stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks);
$stmt->bindParam(":Leave_Pay", $this->Leave_Pay);
$stmt->bindParam(":Status", $this->Status);
$stmt->bindParam(":Remarks", $this->Remarks);

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the leave_logs 
function update(){  
 // update query 
 $query = "UPDATE tbl_leave_logs 
 SET 
LeaveReq_ID=:LeaveReq_ID,
Employee_ID=:Employee_ID,
Attendance_Date_In=:Attendance_Date_In,
Log_In_Date=:Log_In_Date,
Log_In_Time=:Log_In_Time,
Log_Out_Date=:Log_Out_Date,
Log_Out_Time=:Log_Out_Time,
Log_In_Remarks=:Log_In_Remarks,
Log_Out_Remarks=:Log_Out_Remarks,
Leave_Pay=:Leave_Pay,
Status=:Status,
Remarks=:Remarks
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->LeaveReq_ID=htmlspecialchars(strip_tags($this->LeaveReq_ID));
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Attendance_Date_In=htmlspecialchars(strip_tags($this->Attendance_Date_In));
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date));
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time));
$this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date));
$this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time));
$this->Log_In_Remarks=htmlspecialchars(strip_tags($this->Log_In_Remarks));
$this->Log_Out_Remarks=htmlspecialchars(strip_tags($this->Log_Out_Remarks));
$this->Leave_Pay=htmlspecialchars(strip_tags($this->Leave_Pay));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":LeaveReq_ID", $this->LeaveReq_ID);
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In);
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time);
$stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date);
$stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time);
$stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks);
$stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks);
$stmt->bindParam(":Leave_Pay", $this->Leave_Pay);
$stmt->bindParam(":Status", $this->Status);
$stmt->bindParam(":Remarks", $this->Remarks);
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the leave_logs 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_leave_logs WHERE id = ?"; 
  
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


 // read leave_logss with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_leave_logs ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_leave_logs"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_leave_logs
 WHERE LeaveReq_ID LIKE ? OR Employee_ID LIKE ? OR id LIKE ?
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
