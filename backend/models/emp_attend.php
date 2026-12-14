<?php 
class Emp_attend{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $Employee_ID; 
public $Log_In_Day; 
public $Log_In_Date;
public $Log_In_Time; 
public $Log_Out_Date; 
public $Log_Out_Time; 
public $No_Hours_Late; 
public $No_Hours_UT; 
public $No_Hours_Work; 
public $Log_Status; 
public $Work_Hour; 
public $Work_Hour_Remarks; 
public $In_Remarks; 
public $Out_Remarks; 


 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read account list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_emp_attend ORDER BY Employee_ID ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update account form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_emp_attend WHERE Employee_ID = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of account to be updated 
 $stmt->bindParam(1, $this->Employee_ID); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->Employee_ID = $row['Employee_ID']; 
$this->Log_In_Day = $row['Log_In_Day']; 
$this->Log_In_Date = $row['Log_In_Date']; 
$this->Log_In_Time = $row['Log_In_Time']; 
$this->Log_Out_Date = $row['Log_Out_Date']; 
$this->Log_Out_Time = $row['Log_Out_Time']; 
$this->No_Hours_Late = $row['No_Hours_Late']; 
$this->No_Hours_UT = $row['No_Hours_UT']; 
$this->No_Hours_Work = $row['No_Hours_Work']; 
$this->Log_Status = $row['Log_Status']; 
$this->Work_Hour = $row['Work_Hour']; 
$this->Work_Hour_Remarks = $row['Work_Hour_Remarks']; 
$this->In_Remarks = $row['In_Remarks']; 
$this->Out_Remarks = $row['Out_Remarks']; 

 } 

// create account 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_emp_attend SET
 Log_In_Day=:Log_In_Day,  
 Log_In_Date=:Log_In_Date,  
 Log_In_Time=:Log_In_Time,  
 Log_Out_Date=:Log_Out_Date,  
 Log_Out_Time=:Log_Out_Time,  
 No_Hours_Late=:No_Hours_Late,  
 No_Hours_UT=:No_Hours_UT,  
 No_Hours_Work=:No_Hours_Work,  
 Log_Status=:Log_Status,  
 Work_Hour=:Work_Hour,  
 Work_Hour_Remarks=:Work_Hour_Remarks,  
 In_Remarks=:In_Remarks,  
 Out_Remarks=:Out_Remarks"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Log_In_Day=htmlspecialchars(strip_tags($this->Log_In_Day)); 
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date));
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
$this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date)); 
$this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time)); 
$this->No_Hours_Late=htmlspecialchars(strip_tags($this->No_Hours_Late)); 
$this->No_Hours_UT=htmlspecialchars(strip_tags($this->No_Hours_UT)); 
$this->No_Hours_Work=htmlspecialchars(strip_tags($this->No_Hours_Work)); 
$this->Log_Status=htmlspecialchars(strip_tags($this->Log_Status)); 
$this->Work_Hour=htmlspecialchars(strip_tags($this->Work_Hour)); 
$this->Work_Hour_Remarks=htmlspecialchars(strip_tags($this->Work_Hour_Remarks)); 
$this->In_Remarks=htmlspecialchars(strip_tags($this->In_Remarks)); 
$this->Out_Remarks=htmlspecialchars(strip_tags($this->Out_Remarks));
 // bind values 
$stmt->bindParam(":Log_In_Day", $this->Log_In_Day); 
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 
$stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date); 
$stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time); 
$stmt->bindParam(":No_Hours_Late", $this->No_Hours_Late); 
$stmt->bindParam(":No_Hours_UT", $this->No_Hours_UT); 
$stmt->bindParam(":No_Hours_Work", $this->No_Hours_Work); 
$stmt->bindParam(":Log_Status", $this->Log_Status); 
$stmt->bindParam(":Work_Hour", $this->Work_Hour); 
$stmt->bindParam(":Work_Hour_Remarks", $this->Work_Hour_Remarks);
$stmt->bindParam(":In_Remarks", $this->In_Remarks); 
$stmt->bindParam(":Out_Remarks", $this->Out_Remarks); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the account 
function update(){  
 // update query 
 $query = "UPDATE tbl_emp_attend 
 SET 
 Log_In_Day=:Log_In_Day,  
 Log_In_Date=:Log_In_Date,  
 Log_In_Time=:Log_In_Time,  
 Log_Out_Date=:Log_Out_Date,  
 Log_Out_Time=:Log_Out_Time,  
 No_Hours_Late=:No_Hours_Late,  
 No_Hours_UT=:No_Hours_UT,  
 No_Hours_Work=:No_Hours_Work,  
 Log_Status=:Log_Status,  
 Work_Hour=:Work_Hour,  
 Work_Hour_Remarks=:Work_Hour_Remarks,  
 In_Remarks=:In_Remarks,  
 Out_Remarks=:Out_Remarks
 WHERE 
 Employee_ID = :Employee_ID"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Log_In_Day=htmlspecialchars(strip_tags($this->Log_In_Day)); 
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date));
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
$this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date)); 
$this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time)); 
$this->No_Hours_Late=htmlspecialchars(strip_tags($this->No_Hours_Late)); 
$this->No_Hours_UT=htmlspecialchars(strip_tags($this->No_Hours_UT)); 
$this->No_Hours_Work=htmlspecialchars(strip_tags($this->No_Hours_Work)); 
$this->Log_Status=htmlspecialchars(strip_tags($this->Log_Status)); 
$this->Work_Hour=htmlspecialchars(strip_tags($this->Work_Hour)); 
$this->Work_Hour_Remarks=htmlspecialchars(strip_tags($this->Work_Hour_Remarks)); 
$this->In_Remarks=htmlspecialchars(strip_tags($this->In_Remarks)); 
$this->Out_Remarks=htmlspecialchars(strip_tags($this->Out_Remarks));
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
 // bind new values 
$stmt->bindParam(":Log_In_Day", $this->Log_In_Day); 
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 
$stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date); 
$stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time); 
$stmt->bindParam(":No_Hours_Late", $this->No_Hours_Late); 
$stmt->bindParam(":No_Hours_UT", $this->No_Hours_UT); 
$stmt->bindParam(":No_Hours_Work", $this->No_Hours_Work); 
$stmt->bindParam(":Log_Status", $this->Log_Status); 
$stmt->bindParam(":Work_Hour", $this->Work_Hour); 
$stmt->bindParam(":Work_Hour_Remarks", $this->Work_Hour_Remarks);
$stmt->bindParam(":In_Remarks", $this->In_Remarks); 
$stmt->bindParam(":Out_Remarks", $this->Out_Remarks);  
$stmt->bindParam("Employee_ID", $this->Employee_ID); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the account 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_emp_attend WHERE Employee_ID = ?"; 
  
 // prepare query 
 $stmt = $this->conn->prepare($query); 
  
 // sanitize 
 $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
  
 // bind id of record to delete 
 $stmt->bindParam(1, $this->Employee_ID); 
  
 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
  
 return false; 
  
 }


 // read accounts with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_emp_attend ORDER BY Employee_ID DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_emp_attend"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_emp_attend
 WHERE Log_In_Day LIKE ? OR Log_In_Date LIKE ? OR Employee_ID LIKE ?
 ORDER BY Employee_ID DESC"; 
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
