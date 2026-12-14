<?php 
class Card_id{  
 // database connection and table name 
 private $conn; 
  
// object properties 
public $id; 
public $Card_ID; 
public $Employee_ID; 
public $Tag_No; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read card_id list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_card_id ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update card_id form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_card_id WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of card_id to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Card_ID = $row['Card_ID']; 
 $this->Employee_ID = $row['Employee_ID'];
  $this->Tag_No = $row['Tag_No']; 
 } 

// create card_id 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_card_id SET
 Card_ID=:Card_ID,  
 Employee_ID=:Employee_ID,  
 Tag_No=:Tag_No"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
 $this->Card_ID=htmlspecialchars(strip_tags($this->Card_ID)); 
 $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
 $this->Tag_No=htmlspecialchars(strip_tags($this->Tag_No)); 
 // bind values 
 $stmt->bindParam(":Card_ID", $this->Card_ID); 
 $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
 $stmt->bindParam(":Tag_No", $this->Tag_No); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the card_id 
function update(){  
 // update query 
 $query = "UPDATE tbl_card_id 
 SET 
 Card_ID=:Card_ID,
 Employee_ID=:Employee_ID ,
 Tag_No=:Tag_No 
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Card_ID=htmlspecialchars(strip_tags($this->Card_ID)); 
$this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
$this->Tag_No=htmlspecialchars(strip_tags($this->Tag_No)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
// bind new values 
$stmt->bindParam(":Card_ID", $this->Card_ID); 
$stmt->bindParam(":Employee_ID", $this->Employee_ID); 
$stmt->bindParam(":Tag_No", $this->Tag_No); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the accoucard_idnt 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_card_id WHERE id = ?"; 
  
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


 // read card_id with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_card_id ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_card_id"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_card_id
 WHERE Card_ID LIKE ? OR Employee_ID LIKE ? OR id LIKE ?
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
