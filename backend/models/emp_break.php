<?php 
class Emp_break{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Employee_ID; 
public $Attendance_Date_In; 
public $Break_Date_Out; 
public $Break_Out_Time; 
public $Break_Date_In; 
public $Break_In_Time; 
public $Total_Hours; 
public $Remarks; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read emp_break list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_emp_break ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update emp_break form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_emp_break WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of emp_break to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Employee_ID = $row['Employee_ID']; 
 $this->Attendance_Date_In = $row['Attendance_Date_In'];  
 $this->Break_Date_Out = $row['Break_Date_Out']; 
 $this->Break_Out_Time = $row['Break_Out_Time']; 
 $this->Break_Date_In = $row['Break_Date_In'];  
 $this->Break_In_Time = $row['Break_In_Time']; 
 $this->Total_Hours = $row['Total_Hours']; 
 $this->Remarks = $row['Remarks']; 
 } 

// create emp_break 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_emp_break SET
 Employee_ID=:Employee_ID,  
 Attendance_Date_In=:Attendance_Date_In,  
 Break_Date_Out=:Break_Date_Out,  
 Break_Out_Time=:Break_Out_Time,  
 Break_Date_In=:Break_Date_In,  
 Break_In_Time=:Break_In_Time,  
 Total_Hours=:Total_Hours,  
 Remarks=:Remarks"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
 $this->Attendance_Date_In=htmlspecialchars(strip_tags($this->Attendance_Date_In)); 
 $this->Break_Date_Out=htmlspecialchars(strip_tags($this->Break_Date_Out)); 
 $this->Break_Out_Time=htmlspecialchars(strip_tags($this->Break_Out_Time)); 
 $this->Break_Date_In=htmlspecialchars(strip_tags($this->Break_Date_In)); 
 $this->Break_In_Time=htmlspecialchars(strip_tags($this->Break_In_Time)); 
 $this->Total_Hours=htmlspecialchars(strip_tags($this->Total_Hours)); 
 $this->Remarks=htmlspecialchars(strip_tags($this->Remarks)); 
 // bind values 
 $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
 $stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In); 
 $stmt->bindParam(":Break_Date_Out", $this->Break_Date_Out); 
 $stmt->bindParam(":Break_Out_Time", $this->Break_Out_Time); 
 $stmt->bindParam(":Break_Date_In", $this->Break_Date_In); 
 $stmt->bindParam(":Break_In_Time", $this->Break_In_Time); 
 $stmt->bindParam(":Total_Hours", $this->Total_Hours); 
 $stmt->bindParam(":Remarks", $this->Remarks); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the emp_break 
function update(){  
 // update query 
 $query = "UPDATE tbl_emp_break 
 SET 
Employee_ID=:Employee_ID,  
 Attendance_Date_In=:Attendance_Date_In,  
 Break_Date_Out=:Break_Date_Out,  
 Break_Out_Time=:Break_Out_Time,  
 Break_Date_In=:Break_Date_In,  
 Break_In_Time=:Break_In_Time,  
 Total_Hours=:Total_Hours,  
 Remarks=:Remarks
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
$this->Attendance_Date_In=htmlspecialchars(strip_tags($this->Attendance_Date_In)); 
$this->Break_Date_Out=htmlspecialchars(strip_tags($this->Break_Date_Out)); 
$this->Break_Out_Time=htmlspecialchars(strip_tags($this->Break_Out_Time)); 
$this->Break_Date_In=htmlspecialchars(strip_tags($this->Break_Date_In)); 
$this->Break_In_Time=htmlspecialchars(strip_tags($this->Break_In_Time)); 
$this->Total_Hours=htmlspecialchars(strip_tags($this->Total_Hours)); 
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
// bind new values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID); 
$stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In); 
$stmt->bindParam(":Break_Date_Out", $this->Break_Date_Out); 
$stmt->bindParam(":Break_Out_Time", $this->Break_Out_Time); 
$stmt->bindParam(":Break_Date_In", $this->Break_Date_In); 
$stmt->bindParam(":Break_In_Time", $this->Break_In_Time); 
$stmt->bindParam(":Total_Hours", $this->Total_Hours); 
$stmt->bindParam(":Remarks", $this->Remarks); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the emp_break 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_emp_break WHERE id = ?"; 
  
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


 // read emp_breaks with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_emp_break ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_emp_break"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_emp_break
 WHERE Employee_ID LIKE ? OR Attendance_Date_In LIKE ? OR id LIKE ?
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
