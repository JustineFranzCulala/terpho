<?php 
class Sss_loan { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_sss_loan fields[cite: 8]
    public $id; 
    public $SSS_Loan_ID; 
    public $Employee_ID; 
    public $Loan_App_No; 
    public $Loan_Amount; 
    public $Net_Proceeds; 
    public $Date_From; 
    public $Date_To; 
    public $Monthly_Amortization; 
    public $Status; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read sss loan list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_sss_loan ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_sss_loan WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 8]
        $this->id = $row['id']; 
        $this->SSS_Loan_ID = $row['SSS_Loan_ID']; 
        $this->Employee_ID = $row['Employee_ID']; 
        $this->Loan_App_No = $row['Loan_App_No']; 
        $this->Loan_Amount = $row['Loan_Amount']; 
        $this->Net_Proceeds = $row['Net_Proceeds']; 
        $this->Date_From = $row['Date_From']; 
        $this->Date_To = $row['Date_To']; 
        $this->Monthly_Amortization = $row['Monthly_Amortization']; 
        $this->Status = $row['Status']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_sss_loan SET
            SSS_Loan_ID = :SSS_Loan_ID,  
            Employee_ID = :Employee_ID, 
            Loan_App_No = :Loan_App_No, 
            Loan_Amount = :Loan_Amount, 
            Net_Proceeds = :Net_Proceeds, 
            Date_From = :Date_From, 
            Date_To = :Date_To, 
            Monthly_Amortization = :Monthly_Amortization, 
            Status = :Status"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->SSS_Loan_ID = htmlspecialchars(strip_tags($this->SSS_Loan_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Loan_App_No = htmlspecialchars(strip_tags($this->Loan_App_No)); 
        $this->Loan_Amount = htmlspecialchars(strip_tags($this->Loan_Amount)); 
        $this->Net_Proceeds = htmlspecialchars(strip_tags($this->Net_Proceeds)); 
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From)); 
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To)); 
        $this->Monthly_Amortization = htmlspecialchars(strip_tags($this->Monthly_Amortization)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 

        // bind values 
        $stmt->bindParam(":SSS_Loan_ID", $this->SSS_Loan_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Loan_App_No", $this->Loan_App_No); 
        $stmt->bindParam(":Loan_Amount", $this->Loan_Amount); 
        $stmt->bindParam(":Net_Proceeds", $this->Net_Proceeds); 
        $stmt->bindParam(":Date_From", $this->Date_From); 
        $stmt->bindParam(":Date_To", $this->Date_To); 
        $stmt->bindParam(":Monthly_Amortization", $this->Monthly_Amortization); 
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
        $query = "UPDATE tbl_sss_loan 
            SET 
            SSS_Loan_ID = :SSS_Loan_ID,
            Employee_ID = :Employee_ID, 
            Loan_App_No = :Loan_App_No, 
            Loan_Amount = :Loan_Amount, 
            Net_Proceeds = :Net_Proceeds, 
            Date_From = :Date_From, 
            Date_To = :Date_To, 
            Monthly_Amortization = :Monthly_Amortization, 
            Status = :Status 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->SSS_Loan_ID = htmlspecialchars(strip_tags($this->SSS_Loan_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Loan_App_No = htmlspecialchars(strip_tags($this->Loan_App_No)); 
        $this->Loan_Amount = htmlspecialchars(strip_tags($this->Loan_Amount)); 
        $this->Net_Proceeds = htmlspecialchars(strip_tags($this->Net_Proceeds)); 
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From)); 
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To)); 
        $this->Monthly_Amortization = htmlspecialchars(strip_tags($this->Monthly_Amortization)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":SSS_Loan_ID", $this->SSS_Loan_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Loan_App_No", $this->Loan_App_No); 
        $stmt->bindParam(":Loan_Amount", $this->Loan_Amount); 
        $stmt->bindParam(":Net_Proceeds", $this->Net_Proceeds); 
        $stmt->bindParam(":Date_From", $this->Date_From); 
        $stmt->bindParam(":Date_To", $this->Date_To); 
        $stmt->bindParam(":Monthly_Amortization", $this->Monthly_Amortization); 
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
        $query = "DELETE FROM tbl_sss_loan WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_sss_loan ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_sss_loan"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 8]
        $query = "SELECT * FROM tbl_sss_loan
            WHERE SSS_Loan_ID LIKE ? OR Employee_ID LIKE ? OR Loan_App_No LIKE ? OR Date_From LIKE ? OR Date_To LIKE ? OR Status LIKE ? OR id LIKE ?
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