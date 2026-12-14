<?php 
class Emp_info{  
 // database connection and table name 
 private $conn; 
  
 // object properties 
public $id;
public $Employee_ID;
public $Last_Name;
public $First_Name;
public $Middle_Name;
public $Gender;
public $Birthday;
public $Civil_Status;
public $Highest_Educ_Attainment;
public $Course_Program;
public $School_Attended;
public $Year_Gradudated;
public $Date_Hired;
public $Position_ID;
public $Department_ID;
public $Monthly_Pay;
public $Hourly_Rate;
public $Company_Email;
public $Employment_Status;
public $Employee_Type_ID;
public $Mobile_No;
public $Paypal_Email;
public $Personal_Email;
public $House_No_Street_Bldg;
public $Barangay_Town;
public $City_Municipality;
public $Province;
public $SSS_No;
public $Pag_Ibig_No;
public $PhilHealth_No;
public $Tin_No;
public $Tax_Code;
public $User_Name;
public $Password;
public $In_Case_Last_Name;
public $In_Case_First_Name;
public $In_Case_Middle_Name;
public $In_Case_Relationship;
public $In_Case_Mobile_No;
public $PicPath;
public $EmpPicture;
public $ResFile;
public $Resume;
public $Employment_Type;

 // constructor with $db as database connection 
 public function __construct($db){ 
 $this->conn = $db; 
 } 
 //read emp_info list 
function readall(){ 
 // select all query 
 $query = "SELECT * FROM tbl_emp_info ORDER BY id ASC"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
  
 // execute query 
 $stmt->execute(); 
  
 return $stmt; 
 } 

// used when filling up the update emp_info form 
function readOne(){  
 // query to read single record 
 $query = "SELECT * FROM tbl_emp_info WHERE id = ?"; 
  
 // prepare query statement 
 $stmt = $this->conn->prepare( $query ); 
 // bind id of emp_info to be updated 
 $stmt->bindParam(1, $this->id); 
 // execute query 
 $stmt->execute(); 
 // get retrieved row 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
 // set values to object properties 
$this->id = $row['id'];
$this->Employee_ID = $row['Employee_ID'];
$this->Last_Name = $row['Last_Name'];
$this->First_Name = $row['First_Name'];
$this->Middle_Name = $row['Middle_Name'];
$this->Gender = $row['Gender'];
$this->Birthday = $row['Birthday'];
$this->Civil_Status = $row['Civil_Status'];
$this->Highest_Educ_Attainment = $row['Highest_Educ_Attainment'];
$this->Course_Program = $row['Course_Program'];
$this->School_Attended = $row['School_Attended'];
$this->Year_Gradudated = $row['Year_Gradudated'];
$this->Date_Hired = $row['Date_Hired'];
$this->Position_ID = $row['Position_ID'];
$this->Department_ID = $row['Department_ID'];
$this->Monthly_Pay = $row['Monthly_Pay'];
$this->Hourly_Rate = $row['Hourly_Rate'];
$this->Company_Email = $row['Company_Email'];
$this->Employment_Status = $row['Employment_Status'];
$this->Employee_Type_ID = $row['Employee_Type_ID'];
$this->Mobile_No = $row['Mobile_No'];
$this->Paypal_Email = $row['Paypal_Email'];
$this->Personal_Email = $row['Personal_Email'];
$this->House_No_Street_Bldg = $row['House_No_Street_Bldg'];
$this->Barangay_Town = $row['Barangay_Town'];
$this->City_Municipality = $row['City_Municipality'];
$this->Province = $row['Province'];
$this->SSS_No = $row['SSS_No'];
$this->Pag_Ibig_No = $row['Pag_Ibig_No'];
$this->PhilHealth_No = $row['PhilHealth_No'];
$this->Tin_No = $row['Tin_No'];
$this->Tax_Code = $row['Tax_Code'];
$this->User_Name = $row['User_Name'];
$this->Password = $row['Password'];
$this->In_Case_Last_Name = $row['In_Case_Last_Name'];
$this->In_Case_First_Name = $row['In_Case_First_Name'];
$this->In_Case_Middle_Name = $row['In_Case_Middle_Name'];
$this->In_Case_Relationship = $row['In_Case_Relationship'];
$this->In_Case_Mobile_No = $row['In_Case_Mobile_No'];
$this->PicPath = $row['PicPath'];
$this->EmpPicture = $row['EmpPicture'];
$this->ResFile = $row['ResFile'];
$this->Resume = $row['Resume'];
$this->Employment_Type = $row['Employment_Type'];
 } 

// create emp_info 
function create(){ 
 // query to insert record 
 $query = "INSERT INTO tbl_emp_info SET
Employee_ID=:Employee_ID,
Last_Name=:Last_Name,
First_Name=:First_Name,
Middle_Name=:Middle_Name,
Gender=:Gender,
Birthday=:Birthday,
Civil_Status=:Civil_Status,
Highest_Educ_Attainment=:Highest_Educ_Attainment,
Course_Program=:Course_Program,
School_Attended=:School_Attended,
Year_Gradudated=:Year_Gradudated,
Date_Hired=:Date_Hired,
Position_ID=:Position_ID,
Department_ID=:Department_ID,
Monthly_Pay=:Monthly_Pay,
Hourly_Rate=:Hourly_Rate,
Company_Email=:Company_Email,
Employment_Status=:Employment_Status,
Employee_Type_ID=:Employee_Type_ID,
Mobile_No=:Mobile_No,
Paypal_Email=:Paypal_Email,
Personal_Email=:Personal_Email,
House_No_Street_Bldg=:House_No_Street_Bldg,
Barangay_Town=:Barangay_Town,
City_Municipality=:City_Municipality,
Province=:Province,
SSS_No=:SSS_No,
Pag_Ibig_No=:Pag_Ibig_No,
PhilHealth_No=:PhilHealth_No,
Tin_No=:Tin_No,
Tax_Code=:Tax_Code,
User_Name=:User_Name,
Password=:Password,
In_Case_Last_Name=:In_Case_Last_Name,
In_Case_First_Name=:In_Case_First_Name,
In_Case_Middle_Name=:In_Case_Middle_Name,
In_Case_Relationship=:In_Case_Relationship,
In_Case_Mobile_No=:In_Case_Mobile_No,
PicPath=:PicPath,
EmpPicture=:EmpPicture,
ResFile=:ResFile,
Resume=:Resume,
Employment_Type=:Employment_Type"; 
 // prepare query 
 $stmt = $this->conn->prepare($query); 
 // sanitize
$this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
$this->Last_Name = htmlspecialchars(strip_tags($this->Last_Name));
$this->First_Name = htmlspecialchars(strip_tags($this->First_Name));
$this->Middle_Name = htmlspecialchars(strip_tags($this->Middle_Name));
$this->Gender = htmlspecialchars(strip_tags($this->Gender));
$this->Birthday = htmlspecialchars(strip_tags($this->Birthday));
$this->Civil_Status = htmlspecialchars(strip_tags($this->Civil_Status));
$this->Highest_Educ_Attainment = htmlspecialchars(strip_tags($this->Highest_Educ_Attainment));
$this->Course_Program = htmlspecialchars(strip_tags($this->Course_Program));
$this->School_Attended = htmlspecialchars(strip_tags($this->School_Attended));
$this->Year_Gradudated = htmlspecialchars(strip_tags($this->Year_Gradudated));
$this->Date_Hired = htmlspecialchars(strip_tags($this->Date_Hired));
$this->Position_ID = htmlspecialchars(strip_tags($this->Position_ID));
$this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID));
$this->Monthly_Pay = htmlspecialchars(strip_tags($this->Monthly_Pay));
$this->Hourly_Rate = htmlspecialchars(strip_tags($this->Hourly_Rate));
$this->Company_Email = htmlspecialchars(strip_tags($this->Company_Email));
$this->Employment_Status = htmlspecialchars(strip_tags($this->Employment_Status));
$this->Employee_Type_ID = htmlspecialchars(strip_tags($this->Employee_Type_ID));
$this->Mobile_No = htmlspecialchars(strip_tags($this->Mobile_No));
$this->Paypal_Email = htmlspecialchars(strip_tags($this->Paypal_Email));
$this->Personal_Email = htmlspecialchars(strip_tags($this->Personal_Email));
$this->House_No_Street_Bldg = htmlspecialchars(strip_tags($this->House_No_Street_Bldg));
$this->Barangay_Town = htmlspecialchars(strip_tags($this->Barangay_Town));
$this->City_Municipality = htmlspecialchars(strip_tags($this->City_Municipality));
$this->Province = htmlspecialchars(strip_tags($this->Province));
$this->SSS_No = htmlspecialchars(strip_tags($this->SSS_No));
$this->Pag_Ibig_No = htmlspecialchars(strip_tags($this->Pag_Ibig_No));
$this->PhilHealth_No = htmlspecialchars(strip_tags($this->PhilHealth_No));
$this->Tin_No = htmlspecialchars(strip_tags($this->Tin_No));
$this->Tax_Code = htmlspecialchars(strip_tags($this->Tax_Code));
$this->User_Name = htmlspecialchars(strip_tags($this->User_Name));
$this->Password = htmlspecialchars(strip_tags($this->Password));
$this->In_Case_Last_Name = htmlspecialchars(strip_tags($this->In_Case_Last_Name));
$this->In_Case_First_Name = htmlspecialchars(strip_tags($this->In_Case_First_Name));
$this->In_Case_Middle_Name = htmlspecialchars(strip_tags($this->In_Case_Middle_Name));
$this->In_Case_Relationship = htmlspecialchars(strip_tags($this->In_Case_Relationship));
$this->In_Case_Mobile_No = htmlspecialchars(strip_tags($this->In_Case_Mobile_No));
$this->PicPath = htmlspecialchars(strip_tags($this->PicPath));
$this->EmpPicture = htmlspecialchars(strip_tags($this->EmpPicture));
$this->ResFile = htmlspecialchars(strip_tags($this->ResFile));
$this->Resume = htmlspecialchars(strip_tags($this->Resume));
$this->Employment_Type = htmlspecialchars(strip_tags($this->Employment_Type));
 // bind values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Last_Name", $this->Last_Name);
$stmt->bindParam(":First_Name", $this->First_Name);
$stmt->bindParam(":Middle_Name", $this->Middle_Name);
$stmt->bindParam(":Gender", $this->Gender);
$stmt->bindParam(":Birthday", $this->Birthday);
$stmt->bindParam(":Civil_Status", $this->Civil_Status);
$stmt->bindParam(":Highest_Educ_Attainment", $this->Highest_Educ_Attainment);
$stmt->bindParam(":Course_Program", $this->Course_Program);
$stmt->bindParam(":School_Attended", $this->School_Attended);
$stmt->bindParam(":Year_Gradudated", $this->Year_Gradudated);
$stmt->bindParam(":Date_Hired", $this->Date_Hired);
$stmt->bindParam(":Position_ID", $this->Position_ID);
$stmt->bindParam(":Department_ID", $this->Department_ID);
$stmt->bindParam(":Monthly_Pay", $this->Monthly_Pay);
$stmt->bindParam(":Hourly_Rate", $this->Hourly_Rate);
$stmt->bindParam(":Company_Email", $this->Company_Email);
$stmt->bindParam(":Employment_Status", $this->Employment_Status);
$stmt->bindParam(":Employee_Type_ID", $this->Employee_Type_ID);
$stmt->bindParam(":Mobile_No", $this->Mobile_No);
$stmt->bindParam(":Paypal_Email", $this->Paypal_Email);
$stmt->bindParam(":Personal_Email", $this->Personal_Email);
$stmt->bindParam(":House_No_Street_Bldg", $this->House_No_Street_Bldg);
$stmt->bindParam(":Barangay_Town", $this->Barangay_Town);
$stmt->bindParam(":City_Municipality", $this->City_Municipality);
$stmt->bindParam(":Province", $this->Province);
$stmt->bindParam(":SSS_No", $this->SSS_No);
$stmt->bindParam(":Pag_Ibig_No", $this->Pag_Ibig_No);
$stmt->bindParam(":PhilHealth_No", $this->PhilHealth_No);
$stmt->bindParam(":Tin_No", $this->Tin_No);
$stmt->bindParam(":Tax_Code", $this->Tax_Code);
$stmt->bindParam(":User_Name", $this->User_Name);
$stmt->bindParam(":Password", $this->Password);
$stmt->bindParam(":In_Case_Last_Name", $this->In_Case_Last_Name);
$stmt->bindParam(":In_Case_First_Name", $this->In_Case_First_Name);
$stmt->bindParam(":In_Case_Middle_Name", $this->In_Case_Middle_Name);
$stmt->bindParam(":In_Case_Relationship", $this->In_Case_Relationship);
$stmt->bindParam(":In_Case_Mobile_No", $this->In_Case_Mobile_No);
$stmt->bindParam(":PicPath", $this->PicPath);
$stmt->bindParam(":EmpPicture", $this->EmpPicture);
$stmt->bindParam(":ResFile", $this->ResFile);
$stmt->bindParam(":Resume", $this->Resume);
$stmt->bindParam(":Employment_Type", $this->Employment_Type);

 // execute query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 

 // update the emp_info 
function update(){  
 // update query 
 $query = "UPDATE tbl_emp_info 
 SET 
Employee_ID=:Employee_ID,
Last_Name=:Last_Name,
First_Name=:First_Name,
Middle_Name=:Middle_Name,
Gender=:Gender,
Birthday=:Birthday,
Civil_Status=:Civil_Status,
Highest_Educ_Attainment=:Highest_Educ_Attainment,
Course_Program=:Course_Program,
School_Attended=:School_Attended,
Year_Gradudated=:Year_Gradudated,
Date_Hired=:Date_Hired,
Position_ID=:Position_ID,
Department_ID=:Department_ID,
Monthly_Pay=:Monthly_Pay,
Hourly_Rate=:Hourly_Rate,
Company_Email=:Company_Email,
Employment_Status=:Employment_Status,
Employee_Type_ID=:Employee_Type_ID,
Mobile_No=:Mobile_No,
Paypal_Email=:Paypal_Email,
Personal_Email=:Personal_Email,
House_No_Street_Bldg=:House_No_Street_Bldg,
Barangay_Town=:Barangay_Town,
City_Municipality=:City_Municipality,
Province=:Province,
SSS_No=:SSS_No,
Pag_Ibig_No=:Pag_Ibig_No,
PhilHealth_No=:PhilHealth_No,
Tin_No=:Tin_No,
Tax_Code=:Tax_Code,
User_Name=:User_Name,
Password=:Password,
In_Case_Last_Name=:In_Case_Last_Name,
In_Case_First_Name=:In_Case_First_Name,
In_Case_Middle_Name=:In_Case_Middle_Name,
In_Case_Relationship=:In_Case_Relationship,
In_Case_Mobile_No=:In_Case_Mobile_No,
PicPath=:PicPath,
EmpPicture=:EmpPicture,
ResFile=:ResFile,
Resume=:Resume,
Employment_Type=:Employment_Type
 WHERE 
 id = :id"; 
 // prepare query statement 
 $stmt = $this->conn->prepare($query); 
 // sanitize 
$this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
$this->Last_Name = htmlspecialchars(strip_tags($this->Last_Name));
$this->First_Name = htmlspecialchars(strip_tags($this->First_Name));
$this->Middle_Name = htmlspecialchars(strip_tags($this->Middle_Name));
$this->Gender = htmlspecialchars(strip_tags($this->Gender));
$this->Birthday = htmlspecialchars(strip_tags($this->Birthday));
$this->Civil_Status = htmlspecialchars(strip_tags($this->Civil_Status));
$this->Highest_Educ_Attainment = htmlspecialchars(strip_tags($this->Highest_Educ_Attainment));
$this->Course_Program = htmlspecialchars(strip_tags($this->Course_Program));
$this->School_Attended = htmlspecialchars(strip_tags($this->School_Attended));
$this->Year_Gradudated = htmlspecialchars(strip_tags($this->Year_Gradudated));
$this->Date_Hired = htmlspecialchars(strip_tags($this->Date_Hired));
$this->Position_ID = htmlspecialchars(strip_tags($this->Position_ID));
$this->Department_ID = htmlspecialchars(strip_tags($this->Department_ID));
$this->Monthly_Pay = htmlspecialchars(strip_tags($this->Monthly_Pay));
$this->Hourly_Rate = htmlspecialchars(strip_tags($this->Hourly_Rate));
$this->Company_Email = htmlspecialchars(strip_tags($this->Company_Email));
$this->Employment_Status = htmlspecialchars(strip_tags($this->Employment_Status));
$this->Employee_Type_ID = htmlspecialchars(strip_tags($this->Employee_Type_ID));
$this->Mobile_No = htmlspecialchars(strip_tags($this->Mobile_No));
$this->Paypal_Email = htmlspecialchars(strip_tags($this->Paypal_Email));
$this->Personal_Email = htmlspecialchars(strip_tags($this->Personal_Email));
$this->House_No_Street_Bldg = htmlspecialchars(strip_tags($this->House_No_Street_Bldg));
$this->Barangay_Town = htmlspecialchars(strip_tags($this->Barangay_Town));
$this->City_Municipality = htmlspecialchars(strip_tags($this->City_Municipality));
$this->Province = htmlspecialchars(strip_tags($this->Province));
$this->SSS_No = htmlspecialchars(strip_tags($this->SSS_No));
$this->Pag_Ibig_No = htmlspecialchars(strip_tags($this->Pag_Ibig_No));
$this->PhilHealth_No = htmlspecialchars(strip_tags($this->PhilHealth_No));
$this->Tin_No = htmlspecialchars(strip_tags($this->Tin_No));
$this->Tax_Code = htmlspecialchars(strip_tags($this->Tax_Code));
$this->User_Name = htmlspecialchars(strip_tags($this->User_Name));
$this->Password = htmlspecialchars(strip_tags($this->Password));
$this->In_Case_Last_Name = htmlspecialchars(strip_tags($this->In_Case_Last_Name));
$this->In_Case_First_Name = htmlspecialchars(strip_tags($this->In_Case_First_Name));
$this->In_Case_Middle_Name = htmlspecialchars(strip_tags($this->In_Case_Middle_Name));
$this->In_Case_Relationship = htmlspecialchars(strip_tags($this->In_Case_Relationship));
$this->In_Case_Mobile_No = htmlspecialchars(strip_tags($this->In_Case_Mobile_No));
$this->PicPath = htmlspecialchars(strip_tags($this->PicPath));
$this->EmpPicture = htmlspecialchars(strip_tags($this->EmpPicture));
$this->ResFile = htmlspecialchars(strip_tags($this->ResFile));
$this->Resume = htmlspecialchars(strip_tags($this->Resume));
$this->Employment_Type = htmlspecialchars(strip_tags($this->Employment_Type));
$this->id=htmlspecialchars(strip_tags($this->id)); 
 // bind new values 
$stmt->bindParam(":Employee_ID", $this->Employee_ID);
$stmt->bindParam(":Last_Name", $this->Last_Name);
$stmt->bindParam(":First_Name", $this->First_Name);
$stmt->bindParam(":Middle_Name", $this->Middle_Name);
$stmt->bindParam(":Gender", $this->Gender);
$stmt->bindParam(":Birthday", $this->Birthday);
$stmt->bindParam(":Civil_Status", $this->Civil_Status);
$stmt->bindParam(":Highest_Educ_Attainment", $this->Highest_Educ_Attainment);
$stmt->bindParam(":Course_Program", $this->Course_Program);
$stmt->bindParam(":School_Attended", $this->School_Attended);
$stmt->bindParam(":Year_Gradudated", $this->Year_Gradudated);
$stmt->bindParam(":Date_Hired", $this->Date_Hired);
$stmt->bindParam(":Position_ID", $this->Position_ID);
$stmt->bindParam(":Department_ID", $this->Department_ID);
$stmt->bindParam(":Monthly_Pay", $this->Monthly_Pay);
$stmt->bindParam(":Hourly_Rate", $this->Hourly_Rate);
$stmt->bindParam(":Company_Email", $this->Company_Email);
$stmt->bindParam(":Employment_Status", $this->Employment_Status);
$stmt->bindParam(":Employee_Type_ID", $this->Employee_Type_ID);
$stmt->bindParam(":Mobile_No", $this->Mobile_No);
$stmt->bindParam(":Paypal_Email", $this->Paypal_Email);
$stmt->bindParam(":Personal_Email", $this->Personal_Email);
$stmt->bindParam(":House_No_Street_Bldg", $this->House_No_Street_Bldg);
$stmt->bindParam(":Barangay_Town", $this->Barangay_Town);
$stmt->bindParam(":City_Municipality", $this->City_Municipality);
$stmt->bindParam(":Province", $this->Province);
$stmt->bindParam(":SSS_No", $this->SSS_No);
$stmt->bindParam(":Pag_Ibig_No", $this->Pag_Ibig_No);
$stmt->bindParam(":PhilHealth_No", $this->PhilHealth_No);
$stmt->bindParam(":Tin_No", $this->Tin_No);
$stmt->bindParam(":Tax_Code", $this->Tax_Code);
$stmt->bindParam(":User_Name", $this->User_Name);
$stmt->bindParam(":Password", $this->Password);
$stmt->bindParam(":In_Case_Last_Name", $this->In_Case_Last_Name);
$stmt->bindParam(":In_Case_First_Name", $this->In_Case_First_Name);
$stmt->bindParam(":In_Case_Middle_Name", $this->In_Case_Middle_Name);
$stmt->bindParam(":In_Case_Relationship", $this->In_Case_Relationship);
$stmt->bindParam(":In_Case_Mobile_No", $this->In_Case_Mobile_No);
$stmt->bindParam(":PicPath", $this->PicPath);
$stmt->bindParam(":EmpPicture", $this->EmpPicture);
$stmt->bindParam(":ResFile", $this->ResFile);
$stmt->bindParam(":Resume", $this->Resume);
$stmt->bindParam(":Employment_Type", $this->Employment_Type);
$stmt->bindParam(":id", $this->id); 
 // execute the query 
 if($stmt->execute()){ 
 return true; 
 } 
 return false; 
 } 


 // delete the emp_info 
function delete(){  
 // delete query 
 $query = "DELETE FROM tbl_emp_info WHERE id = ?"; 
  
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


 // read emp_infos with pagination 
public function readPaging($from_record_num, $records_per_page){  
 // select query 
 $query = "SELECT * from tbl_emp_info ORDER BY id DESC LIMIT ?, ?"; 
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
 $query = "SELECT COUNT(*) as total_rows FROM tbl_emp_info"; 
  
 $stmt = $this->conn->prepare( $query ); 
 $stmt->execute(); 
 $row = $stmt->fetch(PDO::FETCH_ASSOC); 
  
 return $row['total_rows']; 
 } 

 // search products 
function search($keywords){  
 // select all query 
 $query = "SELECT * from tbl_emp_info
 WHERE Employee_ID LIKE ? OR Last_Name LIKE ? OR id LIKE ?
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
