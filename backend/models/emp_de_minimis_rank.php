<?php 
class Emp_de_minimis_rank{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id; 
public $Emp_De_Minimis_ID; 
public $Salary_From; 
public $Salary_To; 
public $Rice_Subsidy;
public $Clothing_Allowance; 
public $Laundry_Allowance; 
public $Medical_Allowance; 
public $Gross_Benefits;  
public $Non_Taxable_Benefits; 


 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read emp_de_minimis_rank list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_emp_de_minimis_rank ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update emp_de_minimis_rank form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_emp_de_minimis_rank WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of emp_de_minimis_rank to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id']; 
$this->Emp_De_Minimis_ID = $row['Emp_De_Minimis_ID']; 
$this->Salary_From = $row['Salary_From']; 
$this->Salary_To = $row['Salary_To']; 
$this->Rice_Subsidy = $row['Rice_Subsidy'];
$this->Clothing_Allowance = $row['Clothing_Allowance']; 
$this->Laundry_Allowance = $row['Laundry_Allowance']; 
$this->Medical_Allowance = $row['Medical_Allowance']; 
$this->Maximum_Benefits = $row['Gross_Benefits'];  
$this->Maximum_Benefits = $row['Non_Taxable_Benefits']; 
 } 

// create emp_de_minimis_rank 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_emp_de_minimis_rank SET
Emp_De_Minimis_ID=:Emp_De_Minimis_ID, 
Salary_From=:Salary_From, 
Salary_To=:Salary_To,
Rice_Subsidy=:Rice_Subsidy,  
Clothing_Allowance=:Clothing_Allowance,  
Laundry_Allowance=:Laundry_Allowance,  
Medical_Allowance=:Medical_Allowance,  
Gross_Benefits=:Gross_Benefits,  
Non_Taxable_Benefits=:Non_Taxable_Benefits"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Emp_De_Minimis_ID=htmlspecialchars(strip_tags($this->Emp_De_Minimis_ID)); 
$this->Salary_From=htmlspecialchars(strip_tags($this->Salary_From));  
$this->Salary_To=htmlspecialchars(strip_tags($this->Salary_To)); 
$this->Rice_Subsidy=htmlspecialchars(strip_tags($this->Rice_Subsidy));
$this->Clothing_Allowance=htmlspecialchars(strip_tags($this->Clothing_Allowance)); 
$this->Laundry_Allowance=htmlspecialchars(strip_tags($this->Laundry_Allowance)); 
$this->Medical_Allowance=htmlspecialchars(strip_tags($this->Medical_Allowance)); 
$this->Gross_Benefits=htmlspecialchars(strip_tags($this->Gross_Benefits)); 
$this->Non_Taxable_Benefits=htmlspecialchars(strip_tags($this->Non_Taxable_Benefits)); 
 // bind values 
$stmt->bindParam(":Emp_De_Minimis_ID", $this->Emp_De_Minimis_ID); 
$stmt->bindParam(":Salary_From", $this->Salary_From);
$stmt->bindParam(":Salary_To", $this->Salary_To);
$stmt->bindParam(":Rice_Subsidy", $this->Rice_Subsidy);
$stmt->bindParam(":Clothing_Allowance", $this->Clothing_Allowance); 
$stmt->bindParam(":Laundry_Allowance", $this->Laundry_Allowance); 
$stmt->bindParam(":Medical_Allowance", $this->Medical_Allowance); 
$stmt->bindParam(":Gross_Benefits", $this->Gross_Benefits); 
$stmt->bindParam(":Non_Taxable_Benefits", $this->Non_Taxable_Benefits);

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the emp_de_minimis_rank 
function update(){  
 // update query 
 $query = "UPDATE tbl_emp_de_minimis_rank 
 SET 
Emp_De_Minimis_ID=:Emp_De_Minimis_ID, 
Salary_From=:Salary_From, 
Salary_To=:Salary_To,
Rice_Subsidy=:Rice_Subsidy,  
Clothing_Allowance=:Clothing_Allowance,  
Laundry_Allowance=:Laundry_Allowance,  
Medical_Allowance=:Medical_Allowance,  
Gross_Benefits=:Gross_Benefits,  
Non_Taxable_Benefits=:Non_Taxable_Benefits
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Emp_De_Minimis_ID=htmlspecialchars(strip_tags($this->Emp_De_Minimis_ID)); 
$this->Salary_From=htmlspecialchars(strip_tags($this->Salary_From));  
$this->Salary_To=htmlspecialchars(strip_tags($this->Salary_To)); 
$this->Rice_Subsidy=htmlspecialchars(strip_tags($this->Rice_Subsidy));
$this->Clothing_Allowance=htmlspecialchars(strip_tags($this->Clothing_Allowance)); 
$this->Laundry_Allowance=htmlspecialchars(strip_tags($this->Laundry_Allowance)); 
$this->Medical_Allowance=htmlspecialchars(strip_tags($this->Medical_Allowance)); 
$this->Gross_Benefits=htmlspecialchars(strip_tags($this->Gross_Benefits)); 
$this->Non_Taxable_Benefits=htmlspecialchars(strip_tags($this->Non_Taxable_Benefits)); 
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Emp_De_Minimis_ID", $this->Emp_De_Minimis_ID); 
$stmt->bindParam(":Salary_From", $this->Salary_From);
$stmt->bindParam(":Salary_To", $this->Salary_To);
$stmt->bindParam(":Rice_Subsidy", $this->Rice_Subsidy);
$stmt->bindParam(":Clothing_Allowance", $this->Clothing_Allowance); 
$stmt->bindParam(":Laundry_Allowance", $this->Laundry_Allowance); 
$stmt->bindParam(":Medical_Allowance", $this->Medical_Allowance); 
$stmt->bindParam(":Gross_Benefits", $this->Gross_Benefits); 
$stmt->bindParam(":Non_Taxable_Benefits", $this->Non_Taxable_Benefits);
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the emp_de_minimis_rank 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_emp_de_minimis_rank WHERE id = ?"; 
  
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


 // read emp_de_minimis_rank with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_emp_de_minimis_rank ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_emp_de_minimis_rank"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_emp_de_minimis_rank
 WHERE Emp_De_Minimis_ID LIKE ? OR Salary_From LIKE ? OR id LIKE ?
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
