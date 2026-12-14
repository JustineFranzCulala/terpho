<?php 
class Memo{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $Memo_ID;
public $Memo_Date_Issue;
public $Employee_ID;
public $Violation_ID;
public $Points;
public $Status;
public $Remarks;
public $Created_By;
public $Date_Created;
public $Modified_By;
public $Date_Modified;
public $Memo_Attachment;

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read memo list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_memo ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update memo form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_memo WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of memo to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Account_ID = $row['Account_ID']; 
 $this->Department_ID = $row['Department_ID']; 
 } 

// create memo 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_memo SET
Memo_ID=:Memo_ID,
Memo_Date_Issue=:Memo_Date_Issue,
Employee_ID=:Employee_ID,
Violation_ID=:Violation_ID,
Points=:Points,
Status=:Status,
Remarks=:Remarks,
Created_By=:Created_By,
Date_Created=:Date_Created,
Modified_By=:Modified_By,
Date_Modified=:Date_Modified,
Memo_Attachment=:Memo_Attachment"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Memo_ID=htmlspecialchars(strip_tags($this->Memo_ID));
$this->Memo_Date_Issue=htmlspecialchars(strip_tags($this->Memo_Date_Issue));
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Violation_ID=htmlspecialchars(strip_tags($this->Violation_ID));
$this->Points=htmlspecialchars(strip_tags($this->Points));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
$this->Memo_Attachment=htmlspecialchars(strip_tags($this->Memo_Attachment));
 // bind values 
$stmt->bindParam(":Memo_ID", $this->Memo_ID);
$stmt->bindParam(":Memo_Date_Issue", $this->Memo_Date_Issue);
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Violation_ID", $this->Violation_ID);
$stmt->bindParam(":Points", $this->Points);
$stmt->bindParam(":Status", $this->Status);
$stmt->bindParam(":Remarks", $this->Remarks);
$stmt->bindParam(":Created_By", $this->Created_By);
$stmt->bindParam(":Date_Created", $this->Date_Created);
$stmt->bindParam(":Modified_By", $this->Modified_By);
$stmt->bindParam(":Date_Modified", $this->Date_Modified);
$stmt->bindParam(":Memo_Attachment", $this->Memo_Attachment);

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the memo 
function update(){  
 // update query 
 $query = "UPDATE tbl_memo 
 SET 
Memo_ID=:Memo_ID,
Memo_Date_Issue=:Memo_Date_Issue,
Employee_ID=:Employee_ID,
Violation_ID=:Violation_ID,
Points=:Points,
Status=:Status,
Remarks=:Remarks,
Created_By=:Created_By,
Date_Created=:Date_Created,
Modified_By=:Modified_By,
Date_Modified=:Date_Modified,
Memo_Attachment=:Memo_Attachment
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Memo_ID=htmlspecialchars(strip_tags($this->Memo_ID));
$this->Memo_Date_Issue=htmlspecialchars(strip_tags($this->Memo_Date_Issue));
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
$this->Violation_ID=htmlspecialchars(strip_tags($this->Violation_ID));
$this->Points=htmlspecialchars(strip_tags($this->Points));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
$this->Memo_Attachment=htmlspecialchars(strip_tags($this->Memo_Attachment));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Memo_ID", $this->Memo_ID);
$stmt->bindParam(":Memo_Date_Issue", $this->Memo_Date_Issue);
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Violation_ID", $this->Violation_ID);
$stmt->bindParam(":Points", $this->Points);
$stmt->bindParam(":Status", $this->Status);
$stmt->bindParam(":Remarks", $this->Remarks);
$stmt->bindParam(":Created_By", $this->Created_By);
$stmt->bindParam(":Date_Created", $this->Date_Created);
$stmt->bindParam(":Modified_By", $this->Modified_By);
$stmt->bindParam(":Date_Modified", $this->Date_Modified);
$stmt->bindParam(":Memo_Attachment", $this->Memo_Attachment);
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the memo 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_memo WHERE id = ?"; 
  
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


 // read memos with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_memo ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_memo"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_memo
 WHERE Memo_ID LIKE ? OR Employee_ID LIKE ? OR id LIKE ?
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
