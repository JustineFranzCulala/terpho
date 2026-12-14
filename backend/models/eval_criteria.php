<?php 
class Eval_criteria{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $Criteria_ID; 
 public $Criteria_Name; 
 public $Criteria_Description; 
 public $Criteria_Score; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read account list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_eval_criteria ORDER BY Criteria_ID ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update eval_criteria form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_eval_criteria WHERE Criteria_ID = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind Criteria_ID of account to be updated 
 $stmt->bindParam(1, $this->Criteria_ID); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->Criteria_ID = $row['Criteria_ID']; 
 $this->Criteria_Name = $row['Criteria_Name']; 
 $this->Criteria_Description = $row['Criteria_Description']; 
 $this->Criteria_Score = $row['Criteria_Score']; 
 } 

// create account 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_eval_criteria SET
 Criteria_Name=:Criteria_Name,  
 Criteria_Description=:Criteria_Description,  
 Criteria_Score=:Criteria_Score"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Criteria_Name=htmlspecialchars(strip_tags($this->Criteria_Name)); 
 $this->Criteria_Description=htmlspecialchars(strip_tags($this->Criteria_Description)); 
 $this->Criteria_Score=htmlspecialchars(strip_tags($this->Criteria_Score)); 
 // bind values 
 $stmt->bindParam(":Criteria_Name", $this->Criteria_Name); 
 $stmt->bindParam(":Criteria_Description", $this->Criteria_Description); 
 $stmt->bindParam(":Criteria_Score", $this->Criteria_Score); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the account 
function update(){  
 // update query 
 $query = "UPDATE tbl_eval_criteria 
 SET 
 Criteria_Name=:Criteria_Name,  
 Criteria_Description=:Criteria_Description,  
 Criteria_Score=:Criteria_Score
 WHERE 
 Criteria_ID = :Criteria_ID"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
 $this->Criteria_Name=htmlspecialchars(strip_tags($this->Criteria_Name)); 
 $this->Criteria_Description=htmlspecialchars(strip_tags($this->Criteria_Description)); 
 $this->Criteria_Score=htmlspecialchars(strip_tags($this->Criteria_Score)); 
$this->Criteria_ID=htmlspecialchars(strip_tags($this->Criteria_ID)); 
 // bind new values 
 $stmt->bindParam(":Criteria_Name", $this->Criteria_Name); 
 $stmt->bindParam(":Criteria_Description", $this->Criteria_Description); 
 $stmt->bindParam(":Criteria_Score", $this->Criteria_Score); 
$stmt->bindParam(":Criteria_ID", $this->Criteria_ID); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the account 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_eval_criteria WHERE Criteria_ID = ?"; 
  
 // prepare query 
 $stmt = $this->conn->prepare($query); 
  
 // sanitize 
 $this->Criteria_ID=htmlspecialchars(strip_tags($this->Criteria_ID)); 
  
 // bind Criteria_ID of record to delete 
 $stmt->bindParam(1, $this->Criteria_ID); 
  
 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
  
 return false; 
  
 }


 // read accounts with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_eval_criteria ORDER BY Criteria_ID DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_eval_criteria"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_eval_criteria
 WHERE Criteria_Name LIKE ? OR Criteria_Description LIKE ? OR Criteria_ID LIKE ?
 ORDER BY Criteria_ID DESC"; 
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
