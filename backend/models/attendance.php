<?php 
class Attendance{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $id; 
 public $Attendance_ID; 
 public $Employee_ID; 
 public $Log_In_Date; 
 public $Log_In_Time; 
 public $Log_Out_Date; 
 public $Log_Out_Time; 
 public $No_Hours_Work; 
 public $No_Hours_OT; 
 public $No_Hours_Late; 
 public $No_Hours_UT; 
 public $Log_In_Remarks; 
 public $Log_Out_Remarks; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read attendance list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_attendance ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update attendance form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_attendance WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of attendance to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id']; 
$this->Attendance_ID = $row['Attendance_ID'];
$this->Employee_ID = $row['Employee_ID'];
$this->Log_In_Date = $row['Log_In_Date'];
$this->Log_In_Time = $row['Log_In_Time'];
$this->Log_Out_Date = $row['Log_Out_Date'];
$this->Log_Out_Time = $row['Log_Out_Time'];
$this->No_Hours_Work = $row['No_Hours_Work'];
$this->No_Hours_OT = $row['No_Hours_OT'];
$this->No_Hours_Late = $row['No_Hours_Late'];
$this->No_Hours_UT = $row['No_Hours_UT'];
$this->Log_In_Remarks = $row['Log_In_Remarks'];
$this->Log_Out_Remarks = $row['Log_Out_Remarks']; 
 } 

// create attendance 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_attendance SET
Attendance_ID=:Attendance_ID,
Employee_ID=:Employee_ID, 
Log_In_Date=:Log_In_Date, 
Log_In_Time=:Log_In_Time, 
Log_Out_Date=:Log_Out_Date, 
Log_Out_Time=:Log_Out_Time, 
No_Hours_Work=:No_Hours_Work, 
No_Hours_OT=:No_Hours_OT, 
No_Hours_Late=:No_Hours_Late, 
No_Hours_UT=:No_Hours_UT, 
Log_In_Remarks=:Log_In_Remarks, 
Log_Out_Remarks=:Log_Out_Remarks"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Attendance_ID=htmlspecialchars(strip_tags($this->Attendance_ID)); 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date)); 
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
$this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date)); 
$this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time)); 
$this->No_Hours_Work=htmlspecialchars(strip_tags($this->No_Hours_Work)); 
$this->No_Hours_OT=htmlspecialchars(strip_tags($this->No_Hours_OT)); 
$this->No_Hours_Late=htmlspecialchars(strip_tags($this->No_Hours_Late)); 
$this->No_Hours_UT=htmlspecialchars(strip_tags($this->No_Hours_UT)); 
$this->Log_In_Remarks=htmlspecialchars(strip_tags($this->Log_In_Remarks)); 
$this->Log_Out_Remarks=htmlspecialchars(strip_tags($this->Log_Out_Remarks)); 
 // bind values 
$stmt->bindParam(":Attendance_ID", $this->Attendance_ID); 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date); 
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 
$stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date); 
$stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time); 
$stmt->bindParam(":No_Hours_Work", $this->No_Hours_Work); 
$stmt->bindParam(":No_Hours_OT", $this->No_Hours_OT); 
$stmt->bindParam(":No_Hours_Late", $this->No_Hours_Late); 
$stmt->bindParam(":No_Hours_UT", $this->No_Hours_UT); 
$stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks); 
$stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the attendance 
function update(){  
 // update query 
 $query = "UPDATE tbl_attendance 
 SET 
Attendance_ID=:Attendance_ID,
Employee_ID=:Employee_ID, 
Log_In_Date=:Log_In_Date, 
Log_In_Time=:Log_In_Time, 
Log_Out_Date=:Log_Out_Date, 
Log_Out_Time=:Log_Out_Time, 
No_Hours_Work=:No_Hours_Work, 
No_Hours_OT=:No_Hours_OT, 
No_Hours_Late=:No_Hours_Late, 
No_Hours_UT=:No_Hours_UT, 
Log_In_Remarks=:Log_In_Remarks, 
Log_Out_Remarks=:Log_Out_Remarks
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Attendance_ID=htmlspecialchars(strip_tags($this->Attendance_ID)); 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date)); 
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
$this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date)); 
$this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time)); 
$this->No_Hours_Work=htmlspecialchars(strip_tags($this->No_Hours_Work)); 
$this->No_Hours_OT=htmlspecialchars(strip_tags($this->No_Hours_OT)); 
$this->No_Hours_Late=htmlspecialchars(strip_tags($this->No_Hours_Late)); 
$this->No_Hours_UT=htmlspecialchars(strip_tags($this->No_Hours_UT)); 
$this->Log_In_Remarks=htmlspecialchars(strip_tags($this->Log_In_Remarks)); 
$this->Log_Out_Remarks=htmlspecialchars(strip_tags($this->Log_Out_Remarks));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Attendance_ID", $this->Attendance_ID); 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date); 
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 
$stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date); 
$stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time); 
$stmt->bindParam(":No_Hours_Work", $this->No_Hours_Work); 
$stmt->bindParam(":No_Hours_OT", $this->No_Hours_OT); 
$stmt->bindParam(":No_Hours_Late", $this->No_Hours_Late); 
$stmt->bindParam(":No_Hours_UT", $this->No_Hours_UT); 
$stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks); 
$stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the attendance 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_attendance WHERE id = ?"; 
  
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


 // read attendance with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_attendance ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_attendance"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_attendance
 WHERE Attendance_ID LIKE ? OR Employee_ID LIKE ? OR id LIKE ?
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
