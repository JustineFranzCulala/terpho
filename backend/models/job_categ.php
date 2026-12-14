<?php 
class Job_categ{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $Category_ID;
public $Job_Name;
public $Job_Description;
public $Department_ID;
public $Status;
public $Remarks;
public $Created_By;
public $Date_Created;
public $Modified_By;
public $Date_Modified;

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read job_categ list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_job_categ ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update job_categ form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_job_categ WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of job_categ to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id'];
$this->Category_ID = $row['Category_ID'];
$this->Job_Name = $row['Job_Name'];
$this->Job_Description = $row['Job_Description'];
$this->Department_ID = $row['Department_ID'];
$this->Status = $row['Status'];
$this->Remarks = $row['Remarks'];
$this->Created_By = $row['Created_By'];
$this->Date_Created = $row['Date_Created'];
$this->Modified_By = $row['Modified_By'];
$this->Date_Modified = $row['Date_Modified'];
 } 

// create job_categ 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_job_categ SET
 Category_ID=:Category_ID,  
 Job_Name=:Job_Name,  
 Job_Description=:Job_Description,  
 Department_ID=:Department_ID,  
 Status=:Status,  
 Remarks=:Remarks,  
 Created_By=:Created_By,  
 Date_Created=:Date_Created,  
 Modified_By=:Modified_By,  
 Date_Modified=:Date_Modified"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Category_ID = htmlspecialchars(strip_tags($this->Category_ID));
$this->Job_Name = htmlspecialchars(strip_tags($this->Job_Name));
$this->Job_Description = htmlspecialchars(strip_tags($this->Job_Description));
$this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID));
$this->Status = htmlspecialchars(strip_tags($this->Status));
$this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By = htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified));
 // bind values 
$stmt->bindParam(":Category_ID", $this->Category_ID);
$stmt->bindParam(":Job_Name", $this->Job_Name);
$stmt->bindParam(":Job_Description", $this->Job_Description);
$stmt->bindParam(":Department_ID", $this->Department_ID);
$stmt->bindParam(":Status", $this->Status);
$stmt->bindParam(":Remarks", $this->Remarks);
$stmt->bindParam(":Created_By", $this->Created_By);
$stmt->bindParam(":Date_Created", $this->Date_Created);
$stmt->bindParam(":Modified_By", $this->Modified_By);
$stmt->bindParam(":Date_Modified", $this->Date_Modified);

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the job_categ 
function update(){  
 // update query 
 $query = "UPDATE tbl_job_categ 
 SET 
 Category_ID=:Category_ID,  
 Job_Name=:Job_Name,  
 Job_Description=:Job_Description,  
 Department_ID=:Department_ID,  
 Status=:Status,  
 Remarks=:Remarks,  
 Created_By=:Created_By,  
 Date_Created=:Date_Created,  
 Modified_By=:Modified_By,  
 Date_Modified=:Date_Modified
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Category_ID = htmlspecialchars(strip_tags($this->Category_ID));
$this->Job_Name = htmlspecialchars(strip_tags($this->Job_Name));
$this->Job_Description = htmlspecialchars(strip_tags($this->Job_Description));
$this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID));
$this->Status = htmlspecialchars(strip_tags($this->Status));
$this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By = htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Category_ID", $this->Category_ID);
$stmt->bindParam(":Job_Name", $this->Job_Name);
$stmt->bindParam(":Job_Description", $this->Job_Description);
$stmt->bindParam(":Department_ID", $this->Department_ID);
$stmt->bindParam(":Status", $this->Status);
$stmt->bindParam(":Remarks", $this->Remarks);
$stmt->bindParam(":Created_By", $this->Created_By);
$stmt->bindParam(":Date_Created", $this->Date_Created);
$stmt->bindParam(":Modified_By", $this->Modified_By);
$stmt->bindParam(":Date_Modified", $this->Date_Modified);
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the job_categ 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_job_categ WHERE id = ?"; 
  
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


 // read job_categs with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_job_categ ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_job_categ"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_job_categ
 WHERE Category_ID LIKE ? OR Job_Name LIKE ? OR id LIKE ?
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
