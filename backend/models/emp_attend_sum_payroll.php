<?php 
class Emp_attend_sum_payroll{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $id; 
 public $Employee_ID; 
 public $Attendance_Date_In;  
 public $Log_In_Date;  
 public $Log_In_Time;  
 public $Log_Out_Date;  
 public $Log_Out_Time;  
 public $No_Hours_Late;  
 public $No_Hours_UT;  
 public $No_Hours_OT;  
 public $No_Hours_OB;  
 public $No_Hours_PTO;  
 public $No_Hours_Work;  
 public $No_Hours_Absent;  
 public $No_Hours_Reg_Holiday;  
 public $No_Hours_Spec_Holiday;  
 public $Regular_Holiday;  
 public $Special_Holiday;  
 public $Ordinary_Day;  
 public $Rest_Day;  
 public $Work_Hour;  
 public $Log_Status;  
 public $Log_In_Remarks;  
 public $Log_Out_Remarks;  
 public $Overtime_Pay;  
 public $Holiday_Pay;  
 public $Regular_Pay;  
 public $Daily_Wage;  
 public $User_ID; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read account list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_emp_attend_sum_payroll ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update account form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_emp_attend_sum_payroll WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of account to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Employee_ID = $row['Employee_ID']; 
 $this->Attendance_Date_In = $row['Attendance_Date_In'];  
 $this->Log_In_Date = $row['Log_In_Date'];  
 $this->Log_In_Time = $row['Log_In_Time'];  
 $this->Log_Out_Date = $row['Log_Out_Date'];  
 $this->Log_Out_Time = $row['Log_Out_Time'];  
 $this->No_Hours_Late = $row['No_Hours_Late'];  
 $this->No_Hours_UT = $row['No_Hours_UT'];  
 $this->No_Hours_OT = $row['No_Hours_OT'];  
 $this->No_Hours_OB = $row['No_Hours_OB'];  
 $this->No_Hours_PTO = $row['No_Hours_PTO'];  
 $this->No_Hours_Work = $row['No_Hours_Work'];  
 $this->No_Hours_Absent = $row['No_Hours_Absent'];  
 $this->No_Hours_Reg_Holiday = $row['No_Hours_Reg_Holiday'];  
 $this->No_Hours_Spec_Holiday = $row['No_Hours_Spec_Holiday'];  
 $this->Regular_Holiday = $row['Regular_Holiday'];  
 $this->Special_Holiday = $row['Special_Holiday'];  
 $this->Ordinary_Day = $row['Ordinary_Day'];  
 $this->Rest_Day = $row['Rest_Day'];  
 $this->Work_Hour = $row['Work_Hour'];  
 $this->Log_Status = $row['Log_Status'];  
 $this->Log_In_Remarks = $row['Log_In_Remarks'];  
 $this->Log_Out_Remarks = $row['Log_Out_Remarks'];  
 $this->Overtime_Pay = $row['Overtime_Pay'];  
 $this->Holiday_Pay = $row['Holiday_Pay'];  
 $this->Regular_Pay = $row['Regular_Pay'];  
 $this->Daily_Wage = $row['Daily_Wage'];  
 $this->User_ID = $row['User_ID']; 
 } 

// create account 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_emp_attend_sum_payroll SET
 Employee_ID=:Employee_ID,  
 Attendance_Date_In=:Attendance_Date_In,  
 Log_In_Date=:Log_In_Date,  
 Log_In_Time=:Log_In_Time,  
 Log_Out_Date=:Log_Out_Date,  
 Log_Out_Time=:Log_Out_Time,  
 No_Hours_Late=:No_Hours_Late,  
 No_Hours_UT=:No_Hours_UT,  
 No_Hours_OT=:No_Hours_OT,  
 No_Hours_OB=:No_Hours_OB,  
 No_Hours_PTO=:No_Hours_PTO,  
 No_Hours_Work=:No_Hours_Work,  
 No_Hours_Absent=:No_Hours_Absent,  
 No_Hours_Reg_Holiday=:No_Hours_Reg_Holiday,  
 No_Hours_Spec_Holiday=:No_Hours_Spec_Holiday,  
 Regular_Holiday=:Regular_Holiday,  
 Special_Holiday=:Special_Holiday,  
 Ordinary_Day=:Ordinary_Day,  
 Rest_Day=:Rest_Day,  
 Work_Hour=:Work_Hour,  
 Log_Status=:Log_Status,  
 Log_In_Remarks=:Log_In_Remarks,  
 Log_Out_Remarks=:Log_Out_Remarks,  
 Overtime_Pay=:Overtime_Pay,  
 Holiday_Pay=:Holiday_Pay,  
 Regular_Pay=:Regular_Pay,  
 Daily_Wage=:Daily_Wage,  
 User_ID=:User_ID"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
 $this->Attendance_Date_In=htmlspecialchars(strip_tags($this->Attendance_Date_In)); 
 $this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date)); 
 $this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
 $this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date)); 
 $this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time)); 
 $this->No_Hours_Late=htmlspecialchars(strip_tags($this->No_Hours_Late)); 
 $this->No_Hours_UT=htmlspecialchars(strip_tags($this->No_Hours_UT)); 
 $this->No_Hours_OT=htmlspecialchars(strip_tags($this->No_Hours_OT)); 
 $this->No_Hours_OB=htmlspecialchars(strip_tags($this->No_Hours_OB)); 
 $this->No_Hours_PTO=htmlspecialchars(strip_tags($this->No_Hours_PTO)); 
 $this->No_Hours_Work=htmlspecialchars(strip_tags($this->No_Hours_Work)); 
 $this->No_Hours_Absent=htmlspecialchars(strip_tags($this->No_Hours_Absent)); 
 $this->No_Hours_Reg_Holiday=htmlspecialchars(strip_tags($this->No_Hours_Reg_Holiday)); 
 $this->No_Hours_Spec_Holiday=htmlspecialchars(strip_tags($this->No_Hours_Spec_Holiday)); 
 $this->Regular_Holiday=htmlspecialchars(strip_tags($this->Regular_Holiday)); 
 $this->Special_Holiday=htmlspecialchars(strip_tags($this->Special_Holiday)); 
 $this->Ordinary_Day=htmlspecialchars(strip_tags($this->Ordinary_Day)); 
 $this->Rest_Day=htmlspecialchars(strip_tags($this->Rest_Day)); 
 $this->Work_Hour=htmlspecialchars(strip_tags($this->Work_Hour)); 
 $this->Log_Status=htmlspecialchars(strip_tags($this->Log_Status)); 
 $this->Log_In_Remarks=htmlspecialchars(strip_tags($this->Log_In_Remarks)); 
 $this->Log_Out_Remarks=htmlspecialchars(strip_tags($this->Log_Out_Remarks)); 
 $this->Overtime_Pay=htmlspecialchars(strip_tags($this->Overtime_Pay)); 
 $this->Holiday_Pay=htmlspecialchars(strip_tags($this->Holiday_Pay)); 
 $this->Regular_Pay=htmlspecialchars(strip_tags($this->Regular_Pay)); 
 $this->Daily_Wage=htmlspecialchars(strip_tags($this->Daily_Wage)); 
 $this->User_ID=htmlspecialchars(strip_tags($this->User_ID)); 
 // bind values 
 $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
 $stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In); 
 $stmt->bindParam(":Log_In_Date", $this->Log_In_Date); 
 $stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 
 $stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date); 
 $stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time); 
 $stmt->bindParam(":No_Hours_Late", $this->No_Hours_Late); 
 $stmt->bindParam(":No_Hours_UT", $this->No_Hours_UT); 
 $stmt->bindParam(":No_Hours_OT", $this->No_Hours_OT); 
 $stmt->bindParam(":No_Hours_OB", $this->No_Hours_OB); 
 $stmt->bindParam(":No_Hours_PTO", $this->No_Hours_PTO); 
 $stmt->bindParam(":No_Hours_Work", $this->No_Hours_Work); 
 $stmt->bindParam(":No_Hours_Absent", $this->No_Hours_Absent); 
 $stmt->bindParam(":No_Hours_Reg_Holiday", $this->No_Hours_Reg_Holiday); 
 $stmt->bindParam(":No_Hours_Spec_Holiday", $this->No_Hours_Spec_Holiday); 
 $stmt->bindParam(":Regular_Holiday", $this->Regular_Holiday); 
 $stmt->bindParam(":Special_Holiday", $this->Special_Holiday); 
 $stmt->bindParam(":Ordinary_Day", $this->Ordinary_Day); 
 $stmt->bindParam(":Rest_Day", $this->Rest_Day); 
 $stmt->bindParam(":Work_Hour", $this->Work_Hour); 
 $stmt->bindParam(":Log_Status", $this->Log_Status); 
 $stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks); 
 $stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks); 
 $stmt->bindParam(":Overtime_Pay", $this->Overtime_Pay); 
 $stmt->bindParam(":Holiday_Pay", $this->Holiday_Pay); 
 $stmt->bindParam(":Regular_Pay", $this->Regular_Pay); 
 $stmt->bindParam(":Daily_Wage", $this->Daily_Wage); 
 $stmt->bindParam(":User_ID", $this->User_ID); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the account 
function update(){  
 // update query 
 $query = "UPDATE tbl_emp_attend_sum_payroll 
 SET 
 Employee_ID=:Employee_ID,  
 Attendance_Date_In=:Attendance_Date_In,  
 Log_In_Date=:Log_In_Date,  
 Log_In_Time=:Log_In_Time,  
 Log_Out_Date=:Log_Out_Date,  
 Log_Out_Time=:Log_Out_Time,  
 No_Hours_Late=:No_Hours_Late,  
 No_Hours_UT=:No_Hours_UT,  
 No_Hours_OT=:No_Hours_OT,  
 No_Hours_OB=:No_Hours_OB,  
 No_Hours_PTO=:No_Hours_PTO,  
 No_Hours_Work=:No_Hours_Work,  
 No_Hours_Absent=:No_Hours_Absent,  
 No_Hours_Reg_Holiday=:No_Hours_Reg_Holiday,  
 No_Hours_Spec_Holiday=:No_Hours_Spec_Holiday,  
 Regular_Holiday=:Regular_Holiday,  
 Special_Holiday=:Special_Holiday,  
 Ordinary_Day=:Ordinary_Day,  
 Rest_Day=:Rest_Day,  
 Work_Hour=:Work_Hour,  
 Log_Status=:Log_Status,  
 Log_In_Remarks=:Log_In_Remarks,  
 Log_Out_Remarks=:Log_Out_Remarks,  
 Overtime_Pay=:Overtime_Pay,  
 Holiday_Pay=:Holiday_Pay,  
 Regular_Pay=:Regular_Pay,  
 Daily_Wage=:Daily_Wage,  
 User_ID=:User_ID
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
$this->Attendance_Date_In=htmlspecialchars(strip_tags($this->Attendance_Date_In)); 
$this->Log_In_Date=htmlspecialchars(strip_tags($this->Log_In_Date)); 
$this->Log_In_Time=htmlspecialchars(strip_tags($this->Log_In_Time)); 
$this->Log_Out_Date=htmlspecialchars(strip_tags($this->Log_Out_Date)); 
$this->Log_Out_Time=htmlspecialchars(strip_tags($this->Log_Out_Time)); 
$this->No_Hours_Late=htmlspecialchars(strip_tags($this->No_Hours_Late)); 
$this->No_Hours_UT=htmlspecialchars(strip_tags($this->No_Hours_UT)); 
$this->No_Hours_OT=htmlspecialchars(strip_tags($this->No_Hours_OT)); 
$this->No_Hours_OB=htmlspecialchars(strip_tags($this->No_Hours_OB)); 
$this->No_Hours_PTO=htmlspecialchars(strip_tags($this->No_Hours_PTO)); 
$this->No_Hours_Work=htmlspecialchars(strip_tags($this->No_Hours_Work)); 
$this->No_Hours_Absent=htmlspecialchars(strip_tags($this->No_Hours_Absent)); 
$this->No_Hours_Reg_Holiday=htmlspecialchars(strip_tags($this->No_Hours_Reg_Holiday)); 
$this->No_Hours_Spec_Holiday=htmlspecialchars(strip_tags($this->No_Hours_Spec_Holiday)); 
$this->Regular_Holiday=htmlspecialchars(strip_tags($this->Regular_Holiday)); 
$this->Special_Holiday=htmlspecialchars(strip_tags($this->Special_Holiday)); 
$this->Ordinary_Day=htmlspecialchars(strip_tags($this->Ordinary_Day)); 
$this->Rest_Day=htmlspecialchars(strip_tags($this->Rest_Day)); 
$this->Work_Hour=htmlspecialchars(strip_tags($this->Work_Hour)); 
$this->Log_Status=htmlspecialchars(strip_tags($this->Log_Status)); 
$this->Log_In_Remarks=htmlspecialchars(strip_tags($this->Log_In_Remarks)); 
$this->Log_Out_Remarks=htmlspecialchars(strip_tags($this->Log_Out_Remarks)); 
$this->Overtime_Pay=htmlspecialchars(strip_tags($this->Overtime_Pay)); 
$this->Holiday_Pay=htmlspecialchars(strip_tags($this->Holiday_Pay)); 
$this->Regular_Pay=htmlspecialchars(strip_tags($this->Regular_Pay)); 
$this->Daily_Wage=htmlspecialchars(strip_tags($this->Daily_Wage)); 
$this->User_ID=htmlspecialchars(strip_tags($this->User_ID)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID); 
$stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In); 
$stmt->bindParam(":Log_In_Date", $this->Log_In_Date); 
$stmt->bindParam(":Log_In_Time", $this->Log_In_Time); 
$stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date); 
$stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time); 
$stmt->bindParam(":No_Hours_Late", $this->No_Hours_Late); 
$stmt->bindParam(":No_Hours_UT", $this->No_Hours_UT); 
$stmt->bindParam(":No_Hours_OT", $this->No_Hours_OT); 
$stmt->bindParam(":No_Hours_OB", $this->No_Hours_OB); 
$stmt->bindParam(":No_Hours_PTO", $this->No_Hours_PTO); 
$stmt->bindParam(":No_Hours_Work", $this->No_Hours_Work); 
$stmt->bindParam(":No_Hours_Absent", $this->No_Hours_Absent); 
$stmt->bindParam(":No_Hours_Reg_Holiday", $this->No_Hours_Reg_Holiday); 
$stmt->bindParam(":No_Hours_Spec_Holiday", $this->No_Hours_Spec_Holiday); 
$stmt->bindParam(":Regular_Holiday", $this->Regular_Holiday); 
$stmt->bindParam(":Special_Holiday", $this->Special_Holiday); 
$stmt->bindParam(":Ordinary_Day", $this->Ordinary_Day); 
$stmt->bindParam(":Rest_Day", $this->Rest_Day); 
$stmt->bindParam(":Work_Hour", $this->Work_Hour); 
$stmt->bindParam(":Log_Status", $this->Log_Status); 
$stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks); 
$stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks); 
$stmt->bindParam(":Overtime_Pay", $this->Overtime_Pay); 
$stmt->bindParam(":Holiday_Pay", $this->Holiday_Pay); 
$stmt->bindParam(":Regular_Pay", $this->Regular_Pay); 
$stmt->bindParam(":Daily_Wage", $this->Daily_Wage); 
$stmt->bindParam(":User_ID", $this->User_ID); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the account 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_emp_attend_sum_payroll WHERE id = ?"; 
  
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


 // read accounts with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_emp_attend_sum_payroll ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_emp_attend_sum_payroll"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_emp_attend_sum_payroll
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
