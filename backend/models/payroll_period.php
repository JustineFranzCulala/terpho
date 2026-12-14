<?php 
class Payroll_period { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_payroll_period fields[cite: 17]
    public $id; 
    public $Payroll_ID; 
    public $Payroll_Month; 
    public $Payroll_Year; 
    public $Cut_Off_Period; 
    public $Credit_Date; 
    public $Date_From; 
    public $Date_To; 
    public $Status; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read all payroll period records 
    function readall(){ 
        $query = "SELECT * FROM tbl_payroll_period ORDER BY id ASC"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        return $stmt; 
    } 

    // read single record 
    function readOne(){  
        $query = "SELECT * FROM tbl_payroll_period WHERE id = ?"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(1, $this->id); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        // set values to object properties[cite: 17]
        $this->id = $row['id']; 
        $this->Payroll_ID = $row['Payroll_ID']; 
        $this->Payroll_Month = $row['Payroll_Month']; 
        $this->Payroll_Year = $row['Payroll_Year']; 
        $this->Cut_Off_Period = $row['Cut_Off_Period']; 
        $this->Credit_Date = $row['Credit_Date']; 
        $this->Date_From = $row['Date_From']; 
        $this->Date_To = $row['Date_To']; 
        $this->Status = $row['Status']; 
    } 

    // create record 
    function create(){ 
        $query = "INSERT INTO tbl_payroll_period SET
            Payroll_ID = :Payroll_ID,  
            Payroll_Month = :Payroll_Month, 
            Payroll_Year = :Payroll_Year, 
            Cut_Off_Period = :Cut_Off_Period, 
            Credit_Date = :Credit_Date, 
            Date_From = :Date_From, 
            Date_To = :Date_To, 
            Status = :Status"; 
            
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Payroll_ID = htmlspecialchars(strip_tags($this->Payroll_ID)); 
        $this->Payroll_Month = htmlspecialchars(strip_tags($this->Payroll_Month)); 
        $this->Payroll_Year = htmlspecialchars(strip_tags($this->Payroll_Year)); 
        $this->Cut_Off_Period = htmlspecialchars(strip_tags($this->Cut_Off_Period)); 
        $this->Credit_Date = htmlspecialchars(strip_tags($this->Credit_Date)); 
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From)); 
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 

        // bind values 
        $stmt->bindParam(":Payroll_ID", $this->Payroll_ID); 
        $stmt->bindParam(":Payroll_Month", $this->Payroll_Month); 
        $stmt->bindParam(":Payroll_Year", $this->Payroll_Year); 
        $stmt->bindParam(":Cut_Off_Period", $this->Cut_Off_Period); 
        $stmt->bindParam(":Credit_Date", $this->Credit_Date); 
        $stmt->bindParam(":Date_From", $this->Date_From); 
        $stmt->bindParam(":Date_To", $this->Date_To); 
        $stmt->bindParam(":Status", $this->Status); 

        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        $query = "UPDATE tbl_payroll_period 
            SET 
            Payroll_ID = :Payroll_ID,
            Payroll_Month = :Payroll_Month, 
            Payroll_Year = :Payroll_Year, 
            Cut_Off_Period = :Cut_Off_Period, 
            Credit_Date = :Credit_Date, 
            Date_From = :Date_From, 
            Date_To = :Date_To, 
            Status = :Status 
            WHERE 
            id = :id"; 
            
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Payroll_ID = htmlspecialchars(strip_tags($this->Payroll_ID)); 
        $this->Payroll_Month = htmlspecialchars(strip_tags($this->Payroll_Month)); 
        $this->Payroll_Year = htmlspecialchars(strip_tags($this->Payroll_Year)); 
        $this->Cut_Off_Period = htmlspecialchars(strip_tags($this->Cut_Off_Period)); 
        $this->Credit_Date = htmlspecialchars(strip_tags($this->Credit_Date)); 
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From)); 
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Payroll_ID", $this->Payroll_ID); 
        $stmt->bindParam(":Payroll_Month", $this->Payroll_Month); 
        $stmt->bindParam(":Payroll_Year", $this->Payroll_Year); 
        $stmt->bindParam(":Cut_Off_Period", $this->Cut_Off_Period); 
        $stmt->bindParam(":Credit_Date", $this->Credit_Date); 
        $stmt->bindParam(":Date_From", $this->Date_From); 
        $stmt->bindParam(":Date_To", $this->Date_To); 
        $stmt->bindParam(":Status", $this->Status); 
        $stmt->bindParam(":id", $this->id); 

        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete record 
    function delete(){  
        $query = "DELETE FROM tbl_payroll_period WHERE id = ?"; 
        $stmt = $this->conn->prepare($query); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 
        $stmt->bindParam(1, $this->id); 
        
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    }

    // read records with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        $query = "SELECT * FROM tbl_payroll_period ORDER BY id DESC LIMIT ?, ?"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT); 
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT); 
        $stmt->execute(); 
        return $stmt; 
    } 

    // used for paging count 
    public function count(){ 
        $query = "SELECT COUNT(*) as total_rows FROM tbl_payroll_period"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 17]
        $query = "SELECT * FROM tbl_payroll_period
            WHERE Payroll_ID LIKE ? OR Payroll_Month LIKE ? OR Payroll_Year LIKE ? OR Cut_Off_Period LIKE ? OR Credit_Date LIKE ? OR Date_From LIKE ? OR Date_To LIKE ? OR Status LIKE ? OR id LIKE ?
            ORDER BY id DESC"; 
            
        $stmt = $this->conn->prepare($query); 
        $keywords = htmlspecialchars(strip_tags($keywords)); 
        $keywords = "%{$keywords}%"; 
        
        $stmt->bindParam(1, $keywords); 
        $stmt->bindParam(2, $keywords); 
        $stmt->bindParam(3, $keywords); 
        $stmt->bindParam(4, $keywords); 
        $stmt->bindParam(5, $keywords); 
        $stmt->bindParam(6, $keywords); 
        $stmt->bindParam(7, $keywords); 
        $stmt->bindParam(8, $keywords); 
        $stmt->bindParam(9, $keywords); 
        
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>