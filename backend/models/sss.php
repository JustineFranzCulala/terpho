<?php 
class Sss { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_sss fields[cite: 9]
    public $id; 
    public $SSS_ID; 
    public $Salary_From; 
    public $Salary_To; 
    public $Employer_Reg_SSS; 
    public $Employer_Provident; 
    public $Employer_Compensation; 
    public $Employee_Reg_SSS; 
    public $Employee_Provident; 
    public $Employee_Compensation; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read sss contribution/table list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_sss ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_sss WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 9]
        $this->id = $row['id']; 
        $this->SSS_ID = $row['SSS_ID']; 
        $this->Salary_From = $row['Salary_From']; 
        $this->Salary_To = $row['Salary_To']; 
        $this->Employer_Reg_SSS = $row['Employer_Reg_SSS']; 
        $this->Employer_Provident = $row['Employer_Provident']; 
        $this->Employer_Compensation = $row['Employer_Compensation']; 
        $this->Employee_Reg_SSS = $row['Employee_Reg_SSS']; 
        $this->Employee_Provident = $row['Employee_Provident']; 
        $this->Employee_Compensation = $row['Employee_Compensation']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_sss SET
            SSS_ID = :SSS_ID,  
            Salary_From = :Salary_From, 
            Salary_To = :Salary_To, 
            Employer_Reg_SSS = :Employer_Reg_SSS, 
            Employer_Provident = :Employer_Provident, 
            Employer_Compensation = :Employer_Compensation, 
            Employee_Reg_SSS = :Employee_Reg_SSS, 
            Employee_Provident = :Employee_Provident, 
            Employee_Compensation = :Employee_Compensation"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->SSS_ID = htmlspecialchars(strip_tags($this->SSS_ID)); 
        $this->Salary_From = htmlspecialchars(strip_tags($this->Salary_From)); 
        $this->Salary_To = htmlspecialchars(strip_tags($this->Salary_To)); 
        $this->Employer_Reg_SSS = htmlspecialchars(strip_tags($this->Employer_Reg_SSS)); 
        $this->Employer_Provident = htmlspecialchars(strip_tags($this->Employer_Provident)); 
        $this->Employer_Compensation = htmlspecialchars(strip_tags($this->Employer_Compensation)); 
        $this->Employee_Reg_SSS = htmlspecialchars(strip_tags($this->Employee_Reg_SSS)); 
        $this->Employee_Provident = htmlspecialchars(strip_tags($this->Employee_Provident)); 
        $this->Employee_Compensation = htmlspecialchars(strip_tags($this->Employee_Compensation)); 

        // bind values 
        $stmt->bindParam(":SSS_ID", $this->SSS_ID); 
        $stmt->bindParam(":Salary_From", $this->Salary_From); 
        $stmt->bindParam(":Salary_To", $this->Salary_To); 
        $stmt->bindParam(":Employer_Reg_SSS", $this->Employer_Reg_SSS); 
        $stmt->bindParam(":Employer_Provident", $this->Employer_Provident); 
        $stmt->bindParam(":Employer_Compensation", $this->Employer_Compensation); 
        $stmt->bindParam(":Employee_Reg_SSS", $this->Employee_Reg_SSS); 
        $stmt->bindParam(":Employee_Provident", $this->Employee_Provident); 
        $stmt->bindParam(":Employee_Compensation", $this->Employee_Compensation); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_sss 
            SET 
            SSS_ID = :SSS_ID,
            Salary_From = :Salary_From, 
            Salary_To = :Salary_To, 
            Employer_Reg_SSS = :Employer_Reg_SSS, 
            Employer_Provident = :Employer_Provident, 
            Employer_Compensation = :Employer_Compensation, 
            Employee_Reg_SSS = :Employee_Reg_SSS, 
            Employee_Provident = :Employee_Provident, 
            Employee_Compensation = :Employee_Compensation 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->SSS_ID = htmlspecialchars(strip_tags($this->SSS_ID)); 
        $this->Salary_From = htmlspecialchars(strip_tags($this->Salary_From)); 
        $this->Salary_To = htmlspecialchars(strip_tags($this->Salary_To)); 
        $this->Employer_Reg_SSS = htmlspecialchars(strip_tags($this->Employer_Reg_SSS)); 
        $this->Employer_Provident = htmlspecialchars(strip_tags($this->Employer_Provident)); 
        $this->Employer_Compensation = htmlspecialchars(strip_tags($this->Employer_Compensation)); 
        $this->Employee_Reg_SSS = htmlspecialchars(strip_tags($this->Employee_Reg_SSS)); 
        $this->Employee_Provident = htmlspecialchars(strip_tags($this->Employee_Provident)); 
        $this->Employee_Compensation = htmlspecialchars(strip_tags($this->Employee_Compensation)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":SSS_ID", $this->SSS_ID); 
        $stmt->bindParam(":Salary_From", $this->Salary_From); 
        $stmt->bindParam(":Salary_To", $this->Salary_To); 
        $stmt->bindParam(":Employer_Reg_SSS", $this->Employer_Reg_SSS); 
        $stmt->bindParam(":Employer_Provident", $this->Employer_Provident); 
        $stmt->bindParam(":Employer_Compensation", $this->Employer_Compensation); 
        $stmt->bindParam(":Employee_Reg_SSS", $this->Employee_Reg_SSS); 
        $stmt->bindParam(":Employee_Provident", $this->Employee_Provident); 
        $stmt->bindParam(":Employee_Compensation", $this->Employee_Compensation); 
        $stmt->bindParam(":id", $this->id); 

        // execute the query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete record 
    function delete(){  
        // delete query 
        $query = "DELETE FROM tbl_sss WHERE id = ?"; 
        
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->id = htmlspecialchars(strip_tags($this->id)); 
        
        // bind id of record to delete 
        $stmt->bindParam(1, $this->id); 
        
        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        
        return false; 
    }

    // read records with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        // select query 
        $query = "SELECT * FROM tbl_sss ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_sss"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 9]
        $query = "SELECT * FROM tbl_sss
            WHERE SSS_ID LIKE ? OR id LIKE ?
            ORDER BY id DESC"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $keywords = htmlspecialchars(strip_tags($keywords)); 
        $keywords = "%{$keywords}%"; 
        
        // bind 
        $stmt->bindParam(1, $keywords); 
        $stmt->bindParam(2, $keywords); 
        
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>