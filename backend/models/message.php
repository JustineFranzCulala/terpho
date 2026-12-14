<?php 
class Message{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $Message_ID; 
 public $Customer_Name; 
 public $Customer_Email; 
 public $Customer_Subject; 
 public $Customer_Message; 
 public $Message_Date; 
 public $Message_Time; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read message list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_message ORDER BY Message_ID ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update message form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_message WHERE Message_ID = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind Message_ID of message to be updated 
 $stmt->bindParam(1, $this->Message_ID); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->Message_ID = $row['Message_ID'];
$this->Customer_Name = $row['Customer_Name'];
$this->Customer_Email = $row['Customer_Email'];
$this->Customer_Subject = $row['Customer_Subject'];
$this->Customer_Message = $row['Customer_Message'];
$this->Message_Date = $row['Message_Date'];
$this->Message_Time = $row['Message_Time'];
 } 

// create message 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_message SET
Customer_Name=:Customer_Name,
Customer_Email=:Customer_Email,
Customer_Subject=:Customer_Subject,
Customer_Message=:Customer_Message,
Message_Date=:Message_Date,
Message_Time=:Message_Time"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Customer_Name=htmlspecialchars(strip_tags($this->Customer_Name));
$this->Customer_Email=htmlspecialchars(strip_tags($this->Customer_Email));
$this->Customer_Subject=htmlspecialchars(strip_tags($this->Customer_Subject));
$this->Customer_Message=htmlspecialchars(strip_tags($this->Customer_Message));
$this->Message_Date=htmlspecialchars(strip_tags($this->Message_Date));
$this->Message_Time=htmlspecialchars(strip_tags($this->Message_Time));
 // bind values
$stmt->bindParam(":Customer_Name", $this->Customer_Name);
$stmt->bindParam(":Customer_Email", $this->Customer_Email);
$stmt->bindParam(":Customer_Subject", $this->Customer_Subject);
$stmt->bindParam(":Customer_Message", $this->Customer_Message);
$stmt->bindParam(":Message_Date", $this->Message_Date);
$stmt->bindParam(":Message_Time", $this->Message_Time);

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the message 
function update(){  
 // update query 
 $query = "UPDATE tbl_message 
 SET 
Customer_Name=:Customer_Name,
Customer_Email=:Customer_Email,
Customer_Subject=:Customer_Subject,
Customer_Message=:Customer_Message,
Message_Date=:Message_Date,
Message_Time=:Message_Time
 WHERE 
 Message_ID = :Message_ID"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Customer_Name=htmlspecialchars(strip_tags($this->Customer_Name));
$this->Customer_Email=htmlspecialchars(strip_tags($this->Customer_Email));
$this->Customer_Subject=htmlspecialchars(strip_tags($this->Customer_Subject));
$this->Customer_Message=htmlspecialchars(strip_tags($this->Customer_Message));
$this->Message_Date=htmlspecialchars(strip_tags($this->Message_Date));
$this->Message_Time=htmlspecialchars(strip_tags($this->Message_Time));
$this->Message_ID=htmlspecialchars(strip_tags($this->Message_ID)); 
 // bind new values 
$stmt->bindParam(":Customer_Name", $this->Customer_Name);
$stmt->bindParam(":Customer_Email", $this->Customer_Email);
$stmt->bindParam(":Customer_Subject", $this->Customer_Subject);
$stmt->bindParam(":Customer_Message", $this->Customer_Message);
$stmt->bindParam(":Message_Date", $this->Message_Date);
$stmt->bindParam(":Message_Time", $this->Message_Time);
$stmt->bindParam(":Message_ID", $this->Message_ID); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the message 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_message WHERE Message_ID = ?"; 
  
 // prepare query 
 $stmt = $this->conn->prepare($query); 
  
 // sanitize 
 $this->Message_ID=htmlspecialchars(strip_tags($this->Message_ID)); 
  
 // bind Message_ID of record to delete 
 $stmt->bindParam(1, $this->Message_ID); 
  
 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
  
 return false; 
  
 }


 // read messages with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_message ORDER BY Message_ID DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_message"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_message
 WHERE Customer_Name LIKE ? OR Customer_Email LIKE ? OR Message_ID LIKE ?
 ORDER BY Message_ID DESC"; 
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
