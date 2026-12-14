<?php 
class Leave_request{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $LeaveReq_ID;
public $Employee_ID;
public $Leave_ID;
public $Date_Requested;
public $Date_From;
public $Date_To;
public $Time_From;
public $Time_To;
public $No_Of_Days;
public $No_Of_Hours;
public $Approved_1;
public $Approved_2;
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
 //read leave_request list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_leave_request ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update leave_request form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_leave_request WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of leave_request to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id'];
$this->LeaveReq_ID = $row['LeaveReq_ID'];
$this->Employee_ID = $row['Employee_ID'];
$this->Leave_ID = $row['Leave_ID'];
$this->Date_Requested = $row['Date_Requested'];
$this->Date_From = $row['Date_From'];
$this->Date_To = $row['Date_To'];
$this->Time_From = $row['Time_From'];
$this->Time_To = $row['Time_To'];
$this->No_Of_Days = $row['No_Of_Days'];
$this->No_Of_Hours = $row['No_Of_Hours'];
$this->Approved_1 = $row['Approved_1'];
$this->Approved_2 = $row['Approved_2'];
$this->Status = $row['Status'];
$this->Remarks = $row['Remarks'];
$this->Created_By = $row['Created_By'];
$this->Date_Created = $row['Date_Created'];
$this->Modified_By = $row['Modified_By'];
$this->Date_Modified = $row['Date_Modified'];
 } 

// create leave_request 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_leave_request SET
LeaveReq_ID=:LeaveReq_ID,
Employee_ID=:Employee_ID,
Leave_ID=:Leave_ID,
Date_Requested=:Date_Requested,
Date_From=:Date_From,
Date_To=:Date_To,
Time_From=:Time_From,
Time_To=:Time_To,
No_Of_Days=:No_Of_Days,
No_Of_Hours=:No_Of_Hours,
Approved_1=:Approved_1,
Approved_2=:Approved_2,
Status=:Status,
Remarks=:Remarks,
Created_By=:Created_By,
Date_Created=:Date_Created,
Modified_By=:Modified_By,
Date_Modified=:Date_Modified"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->LeaveReq_ID=htmlspecialchars(strip_tags($this->LeaveReq_ID));
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Leave_ID=htmlspecialchars(strip_tags($this->Leave_ID));
$this->Date_Requested=htmlspecialchars(strip_tags($this->Date_Requested));
$this->Date_From=htmlspecialchars(strip_tags($this->Date_From));
$this->Date_To=htmlspecialchars(strip_tags($this->Date_To));
$this->Time_From=htmlspecialchars(strip_tags($this->Time_From));
$this->Time_To=htmlspecialchars(strip_tags($this->Time_To));
$this->No_Of_Days=htmlspecialchars(strip_tags($this->No_Of_Days));
$this->No_Of_Hours=htmlspecialchars(strip_tags($this->No_Of_Hours));
$this->Approved_1=htmlspecialchars(strip_tags($this->Approved_1));
$this->Approved_2=htmlspecialchars(strip_tags($this->Approved_2));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
 // bind values 
$stmt->bindParam(":LeaveReq_ID", $this->LeaveReq_ID);
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Leave_ID", $this->Leave_ID);
$stmt->bindParam(":Date_Requested", $this->Date_Requested);
$stmt->bindParam(":Date_From", $this->Date_From);
$stmt->bindParam(":Date_To", $this->Date_To);
$stmt->bindParam(":Time_From", $this->Time_From);
$stmt->bindParam(":Time_To", $this->Time_To);
$stmt->bindParam(":No_Of_Days", $this->No_Of_Days);
$stmt->bindParam(":No_Of_Hours", $this->No_Of_Hours);
$stmt->bindParam(":Approved_1", $this->Approved_1);
$stmt->bindParam(":Approved_2", $this->Approved_2);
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

 // update the leave_request 
function update(){  
 // update query 
 $query = "UPDATE tbl_leave_request 
 SET 
LeaveReq_ID=:LeaveReq_ID,
Employee_ID=:Employee_ID,
Leave_ID=:Leave_ID,
Date_Requested=:Date_Requested,
Date_From=:Date_From,
Date_To=:Date_To,
Time_From=:Time_From,
Time_To=:Time_To,
No_Of_Days=:No_Of_Days,
No_Of_Hours=:No_Of_Hours,
Approved_1=:Approved_1,
Approved_2=:Approved_2,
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
$this->LeaveReq_ID=htmlspecialchars(strip_tags($this->LeaveReq_ID));
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Leave_ID=htmlspecialchars(strip_tags($this->Leave_ID));
$this->Date_Requested=htmlspecialchars(strip_tags($this->Date_Requested));
$this->Date_From=htmlspecialchars(strip_tags($this->Date_From));
$this->Date_To=htmlspecialchars(strip_tags($this->Date_To));
$this->Time_From=htmlspecialchars(strip_tags($this->Time_From));
$this->Time_To=htmlspecialchars(strip_tags($this->Time_To));
$this->No_Of_Days=htmlspecialchars(strip_tags($this->No_Of_Days));
$this->No_Of_Hours=htmlspecialchars(strip_tags($this->No_Of_Hours));
$this->Approved_1=htmlspecialchars(strip_tags($this->Approved_1));
$this->Approved_2=htmlspecialchars(strip_tags($this->Approved_2));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":LeaveReq_ID", $this->LeaveReq_ID);
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Leave_ID", $this->Leave_ID);
$stmt->bindParam(":Date_Requested", $this->Date_Requested);
$stmt->bindParam(":Date_From", $this->Date_From);
$stmt->bindParam(":Date_To", $this->Date_To);
$stmt->bindParam(":Time_From", $this->Time_From);
$stmt->bindParam(":Time_To", $this->Time_To);
$stmt->bindParam(":No_Of_Days", $this->No_Of_Days);
$stmt->bindParam(":No_Of_Hours", $this->No_Of_Hours);
$stmt->bindParam(":Approved_1", $this->Approved_1);
$stmt->bindParam(":Approved_2", $this->Approved_2);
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


 // delete the leave_request 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_leave_request WHERE id = ?"; 
  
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


 // read leave_requests with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_leave_request ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_leave_request"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_leave_request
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
