<?php 
class Interview_ksa{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $Application_ID;
public $English;
public $Attention;
public $Communication;
public $Total_Score;
public $Typing_Test;
public $Initial_Inteview_Result;
public $Initial_Inteview_Remarks;
public $Final_Inteview_Result;
public $Final_Inteview_Remarks;
public $Initial_Interview_Date;
public $Assessment_Date;
public $Final_Interview_Date;
public $Employee_ID;


 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read interview_ksa list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_interview_ksa ORDER BY Application_ID ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update interview_ksa form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_interview_ksa WHERE Application_ID = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of interview_ksa to be updated 
 $stmt->bindParam(1, $this->Application_ID); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->Application_ID = $row['Application_ID']; 
$this->English = $row['English']; 
$this->Attention = $row['Attention']; 
$this->Communication = $row['Communication']; 
$this->Total_Score = $row['Total_Score']; 
$this->Typing_Test = $row['Typing_Test']; 
$this->Initial_Inteview_Result = $row['Initial_Inteview_Result']; 
$this->Initial_Inteview_Remarks = $row['Initial_Inteview_Remarks']; 
$this->Final_Inteview_Result = $row['Final_Inteview_Result']; 
$this->Final_Inteview_Remarks = $row['Final_Inteview_Remarks']; 
$this->Initial_Interview_Date = $row['Initial_Interview_Date']; 
$this->Assessment_Date = $row['Assessment_Date']; 
$this->Final_Interview_Date = $row['Final_Interview_Date']; 
$this->Employee_ID = $row['Employee_ID'];

 } 

// create interview_ksa 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_interview_ksa SET
English=:English, 
Attention=:Attention, 
Communication=:Communication, 
Total_Score=:Total_Score, 
Typing_Test=:Typing_Test, 
Initial_Inteview_Result=:Initial_Inteview_Result, 
Initial_Inteview_Remarks=:Initial_Inteview_Remarks, 
Final_Inteview_Result=:Final_Inteview_Result, 
Final_Inteview_Remarks=:Final_Inteview_Remarks, 
Initial_Interview_Date=:Initial_Interview_Date, 
Assessment_Date=:Assessment_Date, 
Final_Interview_Date=:Final_Interview_Date, 
Employee_ID=:Employee_ID"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->English = htmlspecialchars(strip_tags($this->English)); 
$this->Attention = htmlspecialchars(strip_tags($this->Attention)); 
$this->Communication = htmlspecialchars(strip_tags($this->Communication)); 
$this->Total_Score = htmlspecialchars(strip_tags($this->Total_Score)); 
$this->Typing_Test = htmlspecialchars(strip_tags($this->Typing_Test)); 
$this->Initial_Inteview_Result = htmlspecialchars(strip_tags($this->Initial_Inteview_Result)); 
$this->Initial_Inteview_Remarks = htmlspecialchars(strip_tags($this->Initial_Inteview_Remarks)); 
$this->Final_Inteview_Result = htmlspecialchars(strip_tags($this->Final_Inteview_Result)); 
$this->Final_Inteview_Remarks = htmlspecialchars(strip_tags($this->Final_Inteview_Remarks)); 
$this->Initial_Interview_Date = htmlspecialchars(strip_tags($this->Initial_Interview_Date)); 
$this->Assessment_Date = htmlspecialchars(strip_tags($this->Assessment_Date)); 
$this->Final_Interview_Date = htmlspecialchars(strip_tags($this->Final_Interview_Date)); 
$this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
 // bind values 
$stmt->bindParam(":English", $this->English); 
$stmt->bindParam(":Attention", $this->Attention); 
$stmt->bindParam(":Communication", $this->Communication); 
$stmt->bindParam(":Total_Score", $this->Total_Score); 
$stmt->bindParam(":Typing_Test", $this->Typing_Test); 
$stmt->bindParam(":Initial_Inteview_Result", $this->Initial_Inteview_Result); 
$stmt->bindParam(":Initial_Inteview_Remarks", $this->Initial_Inteview_Remarks); 
$stmt->bindParam(":Final_Inteview_Result", $this->Final_Inteview_Result); 
$stmt->bindParam(":Final_Inteview_Remarks", $this->Final_Inteview_Remarks); 
$stmt->bindParam(":Initial_Interview_Date", $this->Initial_Interview_Date); 
$stmt->bindParam(":Assessment_Date", $this->Assessment_Date); 
$stmt->bindParam(":Final_Interview_Date", $this->Final_Interview_Date); 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the interview_ksa 
function update(){  
 // update query 
 $query = "UPDATE tbl_interview_ksa 
 SET 
English=:English, 
Attention=:Attention, 
Communication=:Communication, 
Total_Score=:Total_Score, 
Typing_Test=:Typing_Test, 
Initial_Inteview_Result=:Initial_Inteview_Result, 
Initial_Inteview_Remarks=:Initial_Inteview_Remarks, 
Final_Inteview_Result=:Final_Inteview_Result, 
Final_Inteview_Remarks=:Final_Inteview_Remarks, 
Initial_Interview_Date=:Initial_Interview_Date, 
Assessment_Date=:Assessment_Date, 
Final_Interview_Date=:Final_Interview_Date, 
Employee_ID=:Employee_ID
 WHERE 
 Application_ID = :Application_ID"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->English = htmlspecialchars(strip_tags($this->English)); 
$this->Attention = htmlspecialchars(strip_tags($this->Attention)); 
$this->Communication = htmlspecialchars(strip_tags($this->Communication)); 
$this->Total_Score = htmlspecialchars(strip_tags($this->Total_Score)); 
$this->Typing_Test = htmlspecialchars(strip_tags($this->Typing_Test)); 
$this->Initial_Inteview_Result = htmlspecialchars(strip_tags($this->Initial_Inteview_Result)); 
$this->Initial_Inteview_Remarks = htmlspecialchars(strip_tags($this->Initial_Inteview_Remarks)); 
$this->Final_Inteview_Result = htmlspecialchars(strip_tags($this->Final_Inteview_Result)); 
$this->Final_Inteview_Remarks = htmlspecialchars(strip_tags($this->Final_Inteview_Remarks)); 
$this->Initial_Interview_Date = htmlspecialchars(strip_tags($this->Initial_Interview_Date)); 
$this->Assessment_Date = htmlspecialchars(strip_tags($this->Assessment_Date)); 
$this->Final_Interview_Date = htmlspecialchars(strip_tags($this->Final_Interview_Date)); 
$this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
$this->Application_ID=htmlspecialchars(strip_tags($this->Application_ID)); 
 // bind new values 
$stmt->bindParam(":English", $this->English); 
$stmt->bindParam(":Attention", $this->Attention); 
$stmt->bindParam(":Communication", $this->Communication); 
$stmt->bindParam(":Total_Score", $this->Total_Score); 
$stmt->bindParam(":Typing_Test", $this->Typing_Test); 
$stmt->bindParam(":Initial_Inteview_Result", $this->Initial_Inteview_Result); 
$stmt->bindParam(":Initial_Inteview_Remarks", $this->Initial_Inteview_Remarks); 
$stmt->bindParam(":Final_Inteview_Result", $this->Final_Inteview_Result); 
$stmt->bindParam(":Final_Inteview_Remarks", $this->Final_Inteview_Remarks); 
$stmt->bindParam(":Initial_Interview_Date", $this->Initial_Interview_Date); 
$stmt->bindParam(":Assessment_Date", $this->Assessment_Date); 
$stmt->bindParam(":Final_Interview_Date", $this->Final_Interview_Date); 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam("Application_ID", $this->Application_ID); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the interview_ksa 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_interview_ksa WHERE Application_ID = ?"; 
  
 // prepare query 
 $stmt = $this->conn->prepare($query); 
  
 // sanitize 
 $this->Application_ID=htmlspecialchars(strip_tags($this->Application_ID)); 
  
 // bind id of record to delete 
 $stmt->bindParam(1, $this->Application_ID); 
  
 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
  
 return false; 
  
 }


 // read interview_ksas with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_interview_ksa ORDER BY Application_ID DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_interview_ksa"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_interview_ksa
 WHERE Employee_ID LIKE ? OR Assessment_Date LIKE ? OR Application_ID LIKE ?
 ORDER BY Application_ID DESC"; 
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
