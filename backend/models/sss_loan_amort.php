<?php 
class Sss_loan_amort { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_sss_loan_amort fields[cite: 7]
    public $id; 
    public $SSS_Loan_ID; 
    public $Employee_ID; 
    public $Payment_Month; 
    public $Payment_Year; 
    public $Amount_Due; 
    public $Due_Date; 
    public $Status; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read sss loan amortization list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_sss_loan_amort ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_sss_loan_amort WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 7]
        $this->id = $row['id']; 
        $this->SSS_Loan_ID = $row['SSS_Loan_ID']; 
        $this->Employee_ID = $row['Employee_ID']; 
        $this->Payment_Month = $row['Payment_Month']; 
        $this->Payment_Year = $row['Payment_Year']; 
        $this->Amount_Due = $row['Amount_Due']; 
        $this->Due_Date = $row['Due_Date']; 
        $this->Status = $row['Status']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_sss_loan_amort SET
            SSS_Loan_ID = :SSS_Loan_ID,  
            Employee_ID = :Employee_ID, 
            Payment_Month = :Payment_Month, 
            Payment_Year = :Payment_Year, 
            Amount_Due = :Amount_Due, 
            Due_Date = :Due_Date, 
            Status = :Status"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->SSS_Loan_ID = htmlspecialchars(strip_tags($this->SSS_Loan_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Payment_Month = htmlspecialchars(strip_tags($this->Payment_Month)); 
        $this->Payment_Year = htmlspecialchars(strip_tags($this->Payment_Year)); 
        $this->Amount_Due = htmlspecialchars(strip_tags($this->Amount_Due)); 
        $this->Due_Date = htmlspecialchars(strip_tags($this->Due_Date)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 

        // bind values 
        $stmt->bindParam(":SSS_Loan_ID", $this->SSS_Loan_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Payment_Month", $this->Payment_Month); 
        $stmt->bindParam(":Payment_Year", $this->Payment_Year); 
        $stmt->bindParam(":Amount_Due", $this->Amount_Due); 
        $stmt->bindParam(":Due_Date", $this->Due_Date); 
        $stmt->bindParam(":Status", $this->Status); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_sss_loan_amort 
            SET 
            SSS_Loan_ID = :SSS_Loan_ID,
            Employee_ID = :Employee_ID, 
            Payment_Month = :Payment_Month, 
            Payment_Year = :Payment_Year, 
            Amount_Due = :Amount_Due, 
            Due_Date = :Due_Date, 
            Status = :Status 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->SSS_Loan_ID = htmlspecialchars(strip_tags($this->SSS_Loan_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Payment_Month = htmlspecialchars(strip_tags($this->Payment_Month)); 
        $this->Payment_Year = htmlspecialchars(strip_tags($this->Payment_Year)); 
        $this->Amount_Due = htmlspecialchars(strip_tags($this->Amount_Due)); 
        $this->Due_Date = htmlspecialchars(strip_tags($this->Due_Date)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":SSS_Loan_ID", $this->SSS_Loan_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Payment_Month", $this->Payment_Month); 
        $stmt->bindParam(":Payment_Year", $this->Payment_Year); 
        $stmt->bindParam(":Amount_Due", $this->Amount_Due); 
        $stmt->bindParam(":Due_Date", $this->Due_Date); 
        $stmt->bindParam(":Status", $this->Status); 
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
        $query = "DELETE FROM tbl_sss_loan_amort WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_sss_loan_amort ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_sss_loan_amort"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 7]
        $query = "SELECT * FROM tbl_sss_loan_amort
            WHERE SSS_Loan_ID LIKE ? OR Employee_ID LIKE ? OR Payment_Month LIKE ? OR Payment_Year LIKE ? OR Due_Date LIKE ? OR Status LIKE ? OR id LIKE ?
            ORDER BY id DESC"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $keywords = htmlspecialchars(strip_tags($keywords)); 
        $keywords = "%{$keywords}%"; 
        
        // bind 
        $stmt->bindParam(1, $keywords); 
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords); 
        $stmt->bindParam(4, $keywords); 
        $stmt->bindParam(5, $keywords); 
        $stmt->bindParam(6, $keywords); 
        $stmt->bindParam(7, $keywords); 
        
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>