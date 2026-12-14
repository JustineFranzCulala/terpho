<?php 
class Job_offering{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $Offer_ID;
public $Category_ID;
public $Offer_Name;
public $Offer_Desc;
public $Offer_Qty;
public $Offer_Respon;
public $Offer_Req;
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
 //read job_offering list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_job_offering ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update job_offering form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_job_offering WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of job_offering to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id'];
$this->Offer_ID = $row['Offer_ID'];
$this->Category_ID = $row['Category_ID'];
$this->Offer_Name = $row['Offer_Name'];
$this->Offer_Desc = $row['Offer_Desc'];
$this->Offer_Qty = $row['Offer_Qty'];
$this->Offer_Respon = $row['Offer_Respon'];
$this->Offer_Req = $row['Offer_Req'];
$this->Status = $row['Status'];
$this->Remarks = $row['Remarks'];
$this->Created_By = $row['Created_By'];
$this->Date_Created = $row['Date_Created'];
$this->Modified_By = $row['Modified_By'];
$this->Date_Modified = $row['Date_Modified'];
 } 

// create job_offering 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_job_offering SET
Offer_ID=:Offer_ID,
Category_ID=:Category_ID,
Offer_Name=:Offer_Name,
Offer_Desc=:Offer_Desc,
Offer_Qty=:Offer_Qty,
Offer_Respon=:Offer_Respon,
Offer_Req=:Offer_Req,
Status=:Status,
Remarks=:Remarks,
Created_By=:Created_By,
Date_Created=:Date_Created,
Modified_By=:Modified_By,
Date_Modified=:Date_Modified"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Offer_ID=htmlspecialchars(strip_tags($this->Offer_ID));
$this->Category_ID=htmlspecialchars(strip_tags($this->Category_ID));
$this->Offer_Name=htmlspecialchars(strip_tags($this->Offer_Name));
$this->Offer_Desc=htmlspecialchars(strip_tags($this->Offer_Desc));
$this->Offer_Qty=htmlspecialchars(strip_tags($this->Offer_Qty));
$this->Offer_Respon=htmlspecialchars(strip_tags($this->Offer_Respon));
$this->Offer_Req=htmlspecialchars(strip_tags($this->Offer_Req));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
 // bind values 
$stmt->bindParam(":Offer_ID", $this->Offer_ID);
$stmt->bindParam(":Category_ID", $this->Category_ID);
$stmt->bindParam(":Offer_Name", $this->Offer_Name);
$stmt->bindParam(":Offer_Desc", $this->Offer_Desc);
$stmt->bindParam(":Offer_Qty", $this->Offer_Qty);
$stmt->bindParam(":Offer_Respon", $this->Offer_Respon);
$stmt->bindParam(":Offer_Req", $this->Offer_Req);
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

 // update the job_offering 
function update(){  
 // update query 
 $query = "UPDATE tbl_job_offering 
 SET 
Offer_ID=:Offer_ID,
Category_ID=:Category_ID,
Offer_Name=:Offer_Name,
Offer_Desc=:Offer_Desc,
Offer_Qty=:Offer_Qty,
Offer_Respon=:Offer_Respon,
Offer_Req=:Offer_Req,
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
$this->Offer_ID=htmlspecialchars(strip_tags($this->Offer_ID));
$this->Category_ID=htmlspecialchars(strip_tags($this->Category_ID));
$this->Offer_Name=htmlspecialchars(strip_tags($this->Offer_Name));
$this->Offer_Desc=htmlspecialchars(strip_tags($this->Offer_Desc));
$this->Offer_Qty=htmlspecialchars(strip_tags($this->Offer_Qty));
$this->Offer_Respon=htmlspecialchars(strip_tags($this->Offer_Respon));
$this->Offer_Req=htmlspecialchars(strip_tags($this->Offer_Req));
$this->Status=htmlspecialchars(strip_tags($this->Status));
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
$this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
$this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
$this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
$this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Offer_ID", $this->Offer_ID);
$stmt->bindParam(":Category_ID", $this->Category_ID);
$stmt->bindParam(":Offer_Name", $this->Offer_Name);
$stmt->bindParam(":Offer_Desc", $this->Offer_Desc);
$stmt->bindParam(":Offer_Qty", $this->Offer_Qty);
$stmt->bindParam(":Offer_Respon", $this->Offer_Respon);
$stmt->bindParam(":Offer_Req", $this->Offer_Req);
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


 // delete the job_offering 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_job_offering WHERE id = ?"; 
  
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


 // read job_offerings with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_job_offering ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_job_offering"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_job_offering
 WHERE Offer_ID LIKE ? OR Category_ID LIKE ? OR id LIKE ?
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
