<?php 
class Applicant_comments{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Application_ID; 
public $Comment_ID;
public $Application_Stage; 
public $Stage_Comment; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read applicant_comments list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_applicant_comments ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update applicant_comments form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_applicant_comments WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of applicant_comments to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Application_ID = $row['Application_ID']; 
 $this->Comment_ID = $row['Comment_ID'];
  $this->Application_Stage = $row['Application_Stage']; 
 $this->Stage_Comment = $row['Stage_Comment']; 
 } 

// create applicant_comments 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_applicant_comments SET
 Application_ID=:Application_ID,
 Comment_ID=:Comment_ID,
 Application_Stage=:Application_Stage,
 Stage_Comment=:Stage_Comment"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Application_ID=htmlspecialchars(strip_tags($this->Application_ID)); 
 $this->Comment_ID=htmlspecialchars(strip_tags($this->Comment_ID));
  $this->Application_Stage=htmlspecialchars(strip_tags($this->Application_Stage)); 
 $this->Stage_Comment=htmlspecialchars(strip_tags($this->Stage_Comment)); 
 // bind values 
 $stmt->bindParam(":Application_ID", $this->Application_ID); 
 $stmt->bindParam(":Comment_ID", $this->Comment_ID);
  $stmt->bindParam(":Application_Stage", $this->Application_Stage); 
 $stmt->bindParam(":Stage_Comment", $this->Stage_Comment); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the applicant_comments 
function update(){  
 // update query 
 $query = "UPDATE tbl_applicant_comments 
 SET 
 Application_ID=:Application_ID,
 Comment_ID=:Comment_ID,
 Application_Stage=:Application_Stage,
 Stage_Comment=:Stage_Comment
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Application_ID=htmlspecialchars(strip_tags($this->Application_ID));
$this->Comment_ID=htmlspecialchars(strip_tags($this->Comment_ID));
$this->Application_Stage=htmlspecialchars(strip_tags($this->Application_Stage));
$this->Stage_Comment=htmlspecialchars(strip_tags($this->Stage_Comment)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Application_ID", $this->Application_ID); 
$stmt->bindParam(":Comment_ID", $this->Comment_ID);
$stmt->bindParam(":Application_Stage", $this->Application_Stage); 
$stmt->bindParam(":Stage_Comment", $this->Stage_Comment); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the applicant_comments 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_applicant_comments WHERE id = ?"; 
  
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


 // read applicant_comments with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_applicant_comments ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_applicant_comments"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_applicant_comments
 WHERE Application_ID LIKE ? OR Comment_ID LIKE ? OR id LIKE ?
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
