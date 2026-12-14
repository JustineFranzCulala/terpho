<?php 
class User {  
  // database connection and table name 
  private $conn; 
  
  // object properties 
  public $id; 
  public $User_ID; 
  public $Last_Name; 
  public $First_Name; 
  public $Middle_Name; 
  public $Gender; 
  public $Email_Address; 
  public $User_Name; 
  public $Password; 
  public $Type_ID; 
  public $User_Type_ID; 
  public $PicPath; 
  public $EmpPicture; 

  // constructor with $db as database connection 
  public function __construct($db){ 
    $this->conn = $db; 
  } 

  // read user list 
  function readall(){ 
    // select all query 
    $query = "SELECT * FROM tbl_user ORDER BY id ASC"; 
     
    // prepare query statement 
    $stmt = $this->conn->prepare($query); 
     
    // execute query 
    $stmt->execute(); 
     
    return $stmt; 
  } 

  // used when filling up the update user form 
  function readOne(){  
    // query to read single record 
    $query = "SELECT * FROM tbl_user WHERE id = ?"; 
     
    // prepare query statement 
    $stmt = $this->conn->prepare($query); 
    // bind id of user to be updated 
    $stmt->bindParam(1, $this->id); 
    // execute query 
    $stmt->execute(); 
    // get retrieved row 
    $row = $stmt->fetch(PDO::FETCH_ASSOC); 
    // set values to object properties 
    $this->id = $row['id']; 
    $this->User_ID = $row['User_ID']; 
    $this->Last_Name = $row['Last_Name']; 
    $this->First_Name = $row['First_Name']; 
    $this->Middle_Name = $row['Middle_Name']; 
    $this->Gender = $row['Gender']; 
    $this->Email_Address = $row['Email_Address']; 
    $this->User_Name = $row['User_Name']; 
    $this->Password = $row['Password']; 
    $this->Type_ID = $row['Type_ID']; 
    $this->User_Type_ID = $row['User_Type_ID']; 
    $this->PicPath = $row['PicPath']; 
    $this->EmpPicture = $row['EmpPicture']; 
  } 

  // create user 
  function create(){ 
    // query to insert record 
    $query = "INSERT INTO tbl_user SET
      User_ID=:User_ID,  
      Last_Name=:Last_Name, 
      First_Name=:First_Name, 
      Middle_Name=:Middle_Name, 
      Gender=:Gender, 
      Email_Address=:Email_Address, 
      User_Name=:User_Name, 
      Password=:Password, 
      Type_ID=:Type_ID, 
      User_Type_ID=:User_Type_ID, 
      PicPath=:PicPath, 
      EmpPicture=:EmpPicture"; 
       
    // prepare query 
    $stmt = $this->conn->prepare($query); 
     
    // sanitize 
    $this->User_ID=htmlspecialchars(strip_tags($this->User_ID)); 
    $this->Last_Name=htmlspecialchars(strip_tags($this->Last_Name)); 
    $this->First_Name=htmlspecialchars(strip_tags($this->First_Name)); 
    $this->Middle_Name=htmlspecialchars(strip_tags($this->Middle_Name)); 
    $this->Gender=htmlspecialchars(strip_tags($this->Gender)); 
    $this->Email_Address=htmlspecialchars(strip_tags($this->Email_Address)); 
    $this->User_Name=htmlspecialchars(strip_tags($this->User_Name)); 
    $this->Password=htmlspecialchars(strip_tags($this->Password)); 
    $this->Type_ID=htmlspecialchars(strip_tags($this->Type_ID)); 
    $this->User_Type_ID=htmlspecialchars(strip_tags($this->User_Type_ID)); 
    $this->PicPath=htmlspecialchars(strip_tags($this->PicPath)); 
    $this->EmpPicture=htmlspecialchars(strip_tags($this->EmpPicture)); 
     
    // bind values 
    $stmt->bindParam(":User_ID", $this->User_ID); 
    $stmt->bindParam(":Last_Name", $this->Last_Name); 
    $stmt->bindParam(":First_Name", $this->First_Name); 
    $stmt->bindParam(":Middle_Name", $this->Middle_Name); 
    $stmt->bindParam(":Gender", $this->Gender); 
    $stmt->bindParam(":Email_Address", $this->Email_Address); 
    $stmt->bindParam(":User_Name", $this->User_Name); 
    $stmt->bindParam(":Password", $this->Password); 
    $stmt->bindParam(":Type_ID", $this->Type_ID); 
    $stmt->bindParam(":User_Type_ID", $this->User_Type_ID); 
    $stmt->bindParam(":PicPath", $this->PicPath); 
    $stmt->bindParam(":EmpPicture", $this->EmpPicture); 

    // execute query 
    if($stmt->execute()){ 
      return true; 
    } 
    return false; 
  } 

  // update the user 
  function update(){  
    // update query 
    $query = "UPDATE tbl_user
      SET 
      User_ID=:User_ID,
      Last_Name=:Last_Name, 
      First_Name=:First_Name, 
      Middle_Name=:Middle_Name, 
      Gender=:Gender, 
      Email_Address=:Email_Address, 
      User_Name=:User_Name, 
      Password=:Password, 
      Type_ID=:Type_ID, 
      User_Type_ID=:User_Type_ID, 
      PicPath=:PicPath, 
      EmpPicture=:EmpPicture 
      WHERE 
      id = :id"; 
       
    // prepare query statement 
    $stmt = $this->conn->prepare($query); 
     
    // sanitize 
    $this->User_ID=htmlspecialchars(strip_tags($this->User_ID)); 
    $this->Last_Name=htmlspecialchars(strip_tags($this->Last_Name)); 
    $this->First_Name=htmlspecialchars(strip_tags($this->First_Name)); 
    $this->Middle_Name=htmlspecialchars(strip_tags($this->Middle_Name)); 
    $this->Gender=htmlspecialchars(strip_tags($this->Gender)); 
    $this->Email_Address=htmlspecialchars(strip_tags($this->Email_Address)); 
    $this->User_Name=htmlspecialchars(strip_tags($this->User_Name)); 
    $this->Password=htmlspecialchars(strip_tags($this->Password)); 
    $this->Type_ID=htmlspecialchars(strip_tags($this->Type_ID)); 
    $this->User_Type_ID=htmlspecialchars(strip_tags($this->User_Type_ID)); 
    $this->PicPath=htmlspecialchars(strip_tags($this->PicPath)); 
    $this->EmpPicture=htmlspecialchars(strip_tags($this->EmpPicture)); 
    $this->id=htmlspecialchars(strip_tags($this->id)); 
     
    // bind new values 
    $stmt->bindParam(":User_ID", $this->User_ID); 
    $stmt->bindParam(":Last_Name", $this->Last_Name); 
    $stmt->bindParam(":First_Name", $this->First_Name); 
    $stmt->bindParam(":Middle_Name", $this->Middle_Name); 
    $stmt->bindParam(":Gender", $this->Gender); 
    $stmt->bindParam(":Email_Address", $this->Email_Address); 
    $stmt->bindParam(":User_Name", $this->User_Name); 
    $stmt->bindParam(":Password", $this->Password); 
    $stmt->bindParam(":Type_ID", $this->Type_ID); 
    $stmt->bindParam(":User_Type_ID", $this->User_Type_ID); 
    $stmt->bindParam(":PicPath", $this->PicPath); 
    $stmt->bindParam(":EmpPicture", $this->EmpPicture); 
    $stmt->bindParam(":id", $this->id); 

    // execute the query 
    if($stmt->execute()){ 
      return true; 
    } 
    return false; 
  } 

  // delete the user 
  function delete(){  
    // delete query 
    $query = "DELETE FROM tbl_user WHERE id = ?"; 
     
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

  // read users with pagination 
  public function readPaging($from_record_num, $records_per_page){  
    // select query 
    $query = "SELECT * FROM tbl_user ORDER BY id DESC LIMIT ?, ?"; 
    // prepare query statement 
    $stmt = $this->conn->prepare($query); 
    // bind variable values 
    $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT); 
    $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT); 
    // execute query 
    $stmt->execute(); 
    // return values from database 
    return $stmt; 
  } 

  // used for paging count 
  public function count(){ 
    $query = "SELECT COUNT(*) as total_rows FROM tbl_user"; 
     
    $stmt = $this->conn->prepare($query); 
    $stmt->execute(); 
    $row = $stmt->fetch(PDO::FETCH_ASSOC); 
     
    return $row['total_rows']; 
  } 

  // search users 
  function search($keywords){  
    // select all query 
    $query = "SELECT * FROM tbl_user
      WHERE User_ID LIKE ? OR Last_Name LIKE ? OR First_Name LIKE ? OR User_Name LIKE ? OR Email_Address LIKE ? OR id LIKE ?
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
    $stmt->bindParam(4, $keywords); 
    $stmt->bindParam(5, $keywords); 
    $stmt->bindParam(6, $keywords); 
    // execute query 
    $stmt->execute(); 
    return $stmt; 
  } 

} 
?>