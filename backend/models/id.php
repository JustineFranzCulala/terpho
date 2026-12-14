<?php 
class Id{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
 public $id; 
 public $Count; 
 public $Table; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read id list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_id ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update id form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_id WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of id to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Count = $row['Count']; 
 $this->Table = $row['Table']; 
 } 

// create id 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_id SET
 Count=:Count,  
 Table=:Table"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Count=htmlspecialchars(strip_tags($this->Count)); 
 $this->Table=htmlspecialchars(strip_tags($this->Table)); 
 // bind values 
 $stmt->bindParam(":Count", $this->Count); 
 $stmt->bindParam(":Table", $this->Table); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the id 
function update(){  
 // update query 
 $query = "UPDATE tbl_id 
 SET 
 Count=:Count,
 Table=:Table 
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Count=htmlspecialchars(strip_tags($this->Count));
$this->Table=htmlspecialchars(strip_tags($this->Table)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Count", $this->Count); 
$stmt->bindParam(":Table", $this->Table); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the id 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_id WHERE id = ?"; 
  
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


 // read ids with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_id ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_id"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_id
 WHERE Count LIKE ? OR Table LIKE ? OR id LIKE ?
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
