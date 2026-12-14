<?php 
class Applicant_info{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Application_ID; 
public $First_Name;
public $Last_Name; 
public $Middle_Name; 
public $Gender; 
public $DOB; 
public $Region; 
public $Province; 
public $Barangay; 
public $City; 
public $Address; 
public $Email_Address; 
public $Mobile_Number; 
public $Education_Attainment; 
public $Work_Availability; 
public $Resume; 
public $Offer_ID; 
public $Date_Applied; 
public $Status; 
public $Remarks; 

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read applicant_info list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_applicant_info ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update applicant_info form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_applicant_info WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of applicant_info to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
 $this->id = $row['id']; 
 $this->Application_ID = $row['Application_ID']; 
 $this->First_Name = $row['First_Name'];
 $this->Last_Name = $row['Last_Name']; 
 $this->Middle_Name = $row['Middle_Name']; 
 $this->Gender = $row['Gender']; 
 $this->DOB = $row['DOB']; 
 $this->Region = $row['Region']; 
 $this->Province = $row['Province']; 
 $this->Barangay = $row['Barangay']; 
 $this->City = $row['City']; 
 $this->Address = $row['Address']; 
 $this->Email_Address = $row['Email_Address']; 
 $this->Mobile_Number = $row['Mobile_Number']; 
 $this->Education_Attainment = $row['Education_Attainment']; 
 $this->Work_Availability = $row['Work_Availability']; 
 $this->Resume = $row['Resume']; 
 $this->Offer_ID = $row['Offer_ID']; 
 $this->Date_Applied = $row['Date_Applied']; 
 $this->Status = $row['Status']; 
 $this->Remarks = $row['Remarks']; 
 } 

// create applicant_info 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_applicant_info SET
 Application_ID=:Application_ID, 
 First_Name=:First_Name, 
 Last_Name=:Last_Name, 
 Middle_Name=:Middle_Name, 
 Gender=:Gender, 
 DOB=:DOB, 
 Region=:Region, 
 Province=:Province, 
 Barangay=:Barangay, 
 City=:City, 
 Address=:Address, 
 Email_Address=:Email_Address, 
 Mobile_Number=:Mobile_Number, 
 Education_Attainment=:Education_Attainment, 
 Work_Availability=:Work_Availability, 
 Resume=:Resume, 
 Offer_ID=:Offer_ID, 
 Date_Applied=:Date_Applied, 
 Status=:Status, 
 Remarks=:Remarks"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Application_ID=htmlspecialchars(strip_tags($this->Application_ID)); 
$this->First_Name=htmlspecialchars(strip_tags($this->First_Name)); 
$this->Last_Name=htmlspecialchars(strip_tags($this->Last_Name)); 
$this->Middle_Name=htmlspecialchars(strip_tags($this->Middle_Name)); 
$this->Gender=htmlspecialchars(strip_tags($this->Gender)); 
$this->DOB=htmlspecialchars(strip_tags($this->DOB)); 
$this->Region=htmlspecialchars(strip_tags($this->Region)); 
$this->Province=htmlspecialchars(strip_tags($this->Province)); 
$this->Barangay=htmlspecialchars(strip_tags($this->Barangay)); 
$this->City=htmlspecialchars(strip_tags($this->City)); 
$this->Address=htmlspecialchars(strip_tags($this->Address)); 
$this->Email_Address=htmlspecialchars(strip_tags($this->Email_Address)); 
$this->Mobile_Number=htmlspecialchars(strip_tags($this->Mobile_Number)); 
$this->Education_Attainment=htmlspecialchars(strip_tags($this->Education_Attainment)); 
$this->Work_Availability=htmlspecialchars(strip_tags($this->Work_Availability)); 
$this->Resume=htmlspecialchars(strip_tags($this->Resume)); 
$this->Offer_ID=htmlspecialchars(strip_tags($this->Offer_ID)); 
$this->Date_Applied=htmlspecialchars(strip_tags($this->Date_Applied)); 
$this->Status=htmlspecialchars(strip_tags($this->Status)); 
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks)); 
 // bind values 
$stmt->bindParam(":Application_ID", $this->Application_ID); 
$stmt->bindParam(":First_Name", $this->First_Name); 
$stmt->bindParam(":Last_Name", $this->Last_Name); 
$stmt->bindParam(":Middle_Name", $this->Middle_Name); 
$stmt->bindParam(":Gender", $this->Gender); 
$stmt->bindParam(":DOB", $this->DOB); 
$stmt->bindParam(":Region", $this->Region); 
$stmt->bindParam(":Province", $this->Province); 
$stmt->bindParam(":Barangay", $this->Barangay); 
$stmt->bindParam(":City", $this->City); 
$stmt->bindParam(":Address", $this->Address); 
$stmt->bindParam(":Email_Address", $this->Email_Address); 
$stmt->bindParam(":Mobile_Number", $this->Mobile_Number); 
$stmt->bindParam(":Education_Attainment", $this->Education_Attainment); 
$stmt->bindParam(":Work_Availability", $this->Work_Availability); 
$stmt->bindParam(":Resume", $this->Resume); 
$stmt->bindParam(":Offer_ID", $this->Offer_ID); 
$stmt->bindParam(":Date_Applied", $this->Date_Applied); 
$stmt->bindParam(":Status", $this->Status); 
$stmt->bindParam(":Remarks", $this->Remarks); 

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the applicant_info 
function update(){  
 // update query 
 $query = "UPDATE tbl_applicant_info 
 SET 
Application_ID=:Application_ID, 
 First_Name=:First_Name, 
 Last_Name=:Last_Name, 
 Middle_Name=:Middle_Name, 
 Gender=:Gender, 
 DOB=:DOB, 
 Region=:Region, 
 Province=:Province, 
 Barangay=:Barangay, 
 City=:City, 
 Address=:Address, 
 Email_Address=:Email_Address, 
 Mobile_Number=:Mobile_Number, 
 Education_Attainment=:Education_Attainment, 
 Work_Availability=:Work_Availability, 
 Resume=:Resume, 
 Offer_ID=:Offer_ID, 
 Date_Applied=:Date_Applied, 
 Status=:Status, 
 Remarks=:Remarks
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Application_ID=htmlspecialchars(strip_tags($this->Application_ID)); 
$this->First_Name=htmlspecialchars(strip_tags($this->First_Name)); 
$this->Last_Name=htmlspecialchars(strip_tags($this->Last_Name)); 
$this->Middle_Name=htmlspecialchars(strip_tags($this->Middle_Name)); 
$this->Gender=htmlspecialchars(strip_tags($this->Gender)); 
$this->DOB=htmlspecialchars(strip_tags($this->DOB)); 
$this->Region=htmlspecialchars(strip_tags($this->Region)); 
$this->Province=htmlspecialchars(strip_tags($this->Province)); 
$this->Barangay=htmlspecialchars(strip_tags($this->Barangay)); 
$this->City=htmlspecialchars(strip_tags($this->City)); 
$this->Address=htmlspecialchars(strip_tags($this->Address)); 
$this->Email_Address=htmlspecialchars(strip_tags($this->Email_Address)); 
$this->Mobile_Number=htmlspecialchars(strip_tags($this->Mobile_Number)); 
$this->Education_Attainment=htmlspecialchars(strip_tags($this->Education_Attainment)); 
$this->Work_Availability=htmlspecialchars(strip_tags($this->Work_Availability)); 
$this->Resume=htmlspecialchars(strip_tags($this->Resume)); 
$this->Offer_ID=htmlspecialchars(strip_tags($this->Offer_ID)); 
$this->Date_Applied=htmlspecialchars(strip_tags($this->Date_Applied)); 
$this->Status=htmlspecialchars(strip_tags($this->Status)); 
$this->Remarks=htmlspecialchars(strip_tags($this->Remarks)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Application_ID", $this->Application_ID); 
$stmt->bindParam(":First_Name", $this->First_Name); 
$stmt->bindParam(":Last_Name", $this->Last_Name); 
$stmt->bindParam(":Middle_Name", $this->Middle_Name); 
$stmt->bindParam(":Gender", $this->Gender); 
$stmt->bindParam(":DOB", $this->DOB); 
$stmt->bindParam(":Region", $this->Region); 
$stmt->bindParam(":Province", $this->Province); 
$stmt->bindParam(":Barangay", $this->Barangay); 
$stmt->bindParam(":City", $this->City); 
$stmt->bindParam(":Address", $this->Address); 
$stmt->bindParam(":Email_Address", $this->Email_Address); 
$stmt->bindParam(":Mobile_Number", $this->Mobile_Number); 
$stmt->bindParam(":Education_Attainment", $this->Education_Attainment); 
$stmt->bindParam(":Work_Availability", $this->Work_Availability); 
$stmt->bindParam(":Resume", $this->Resume); 
$stmt->bindParam(":Offer_ID", $this->Offer_ID); 
$stmt->bindParam(":Date_Applied", $this->Date_Applied); 
$stmt->bindParam(":Status", $this->Status); 
$stmt->bindParam(":Remarks", $this->Remarks); 
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the applicant_info 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_applicant_info WHERE id = ?"; 
  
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


 // read applicant_info with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_applicant_info ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_applicant_info"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_applicant_info
 WHERE Application_ID LIKE ? OR First_Name LIKE ? OR id LIKE ?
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
