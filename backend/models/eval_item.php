<?php 
class Eval_item{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $Item_ID; 
 public $Criteria_ID; 
 public $Item_Description; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read eval_item list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_eval_item ORDER BY Item_ID ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update eval_item form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_eval_item WHERE Item_ID = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind Item_ID of eval_item to be updated 
 $stmt->bindParam(1, $this->Item_ID); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->Item_ID = $row['Item_ID']; 
 $this->Criteria_ID = $row['Criteria_ID']; 
 $this->Item_Description = $row['Item_Description']; 
 } 

// create eval_item 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_eval_item SET
 Criteria_ID=:Criteria_ID,  
 Item_Description=:Item_Description"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Criteria_ID=htmlspecialchars(strip_tags($this->Criteria_ID)); 
 $this->Item_Description=htmlspecialchars(strip_tags($this->Item_Description)); 
 // bind values 
 $stmt->bindParam(":Criteria_ID", $this->Criteria_ID); 
 $stmt->bindParam(":Item_Description", $this->Item_Description); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the eval_item 
function update(){  
 // update query 
 $query = "UPDATE tbl_eval_item 
 SET 
 Criteria_ID=:Criteria_ID,
 Item_Description=:Item_Description 
 WHERE 
 Item_ID = :Item_ID"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Criteria_ID=htmlspecialchars(strip_tags($this->Criteria_ID));
$this->Item_Description=htmlspecialchars(strip_tags($this->Item_Description)); 
$this->Item_ID=htmlspecialchars(strip_tags($this->Item_ID)); 
 // bind new values 
$stmt->bindParam(":Criteria_ID", $this->Criteria_ID); 
$stmt->bindParam(":Item_Description", $this->Item_Description); 
$stmt->bindParam(":Item_ID", $this->Item_ID); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the eval_item 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_eval_item WHERE Item_ID = ?"; 
  
 // prepare query 
 $stmt = $this->conn->prepare($query); 
  
 // sanitize 
 $this->Item_ID=htmlspecialchars(strip_tags($this->Item_ID)); 
  
 // bind Item_ID of record to delete 
 $stmt->bindParam(1, $this->Item_ID); 
  
 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
  
 return false; 
  
 }


 // read eval_items with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_eval_item ORDER BY Item_ID DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_eval_item"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_eval_item
 WHERE Criteria_ID LIKE ? OR Item_Description LIKE ? OR Item_ID LIKE ?
 ORDER BY Item_ID DESC"; 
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
