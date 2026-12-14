<?php 
class Payroll_bonuses { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_payroll_bonuses fields[cite: 18]
    public $id; 
    public $Bonus_ID; 
    public $Employee_ID; 
    public $Type_of_Bonus; 
    public $Bonus_Description; 
    public $Amount; 
    public $Remarks; 
    public $Status; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read all payroll bonus records 
    function readall(){ 
        $query = "SELECT * FROM tbl_payroll_bonuses ORDER BY id ASC"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        return $stmt; 
    } 

    // read single record 
    function readOne(){  
        $query = "SELECT * FROM tbl_payroll_bonuses WHERE id = ?"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(1, $this->id); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        // set values to object properties[cite: 18]
        $this->id = $row['id']; 
        $this->Bonus_ID = $row['Bonus_ID']; 
        $this->Employee_ID = $row['Employee_ID']; 
        $this->Type_of_Bonus = $row['Type_of_Bonus']; 
        $this->Bonus_Description = $row['Bonus_Description']; 
        $this->Amount = $row['Amount']; 
        $this->Remarks = $row['Remarks']; 
        $this->Status = $row['Status']; 
    } 

    // create record 
    function create(){ 
        $query = "INSERT INTO tbl_payroll_bonuses SET
            Bonus_ID = :Bonus_ID,  
            Employee_ID = :Employee_ID, 
            Type_of_Bonus = :Type_of_Bonus, 
            Bonus_Description = :Bonus_Description, 
            Amount = :Amount, 
            Remarks = :Remarks, 
            Status = :Status"; 
            
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Bonus_ID = htmlspecialchars(strip_tags($this->Bonus_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Type_of_Bonus = htmlspecialchars(strip_tags($this->Type_of_Bonus)); 
        $this->Bonus_Description = htmlspecialchars(strip_tags($this->Bonus_Description)); 
        $this->Amount = htmlspecialchars(strip_tags($this->Amount)); 
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 

        // bind values 
        $stmt->bindParam(":Bonus_ID", $this->Bonus_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Type_of_Bonus", $this->Type_of_Bonus); 
        $stmt->bindParam(":Bonus_Description", $this->Bonus_Description); 
        $stmt->bindParam(":Amount", $this->Amount); 
        $stmt->bindParam(":Remarks", $this->Remarks); 
        $stmt->bindParam(":Status", $this->Status); 

        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        $query = "UPDATE tbl_payroll_bonuses 
            SET 
            Bonus_ID = :Bonus_ID,
            Employee_ID = :Employee_ID, 
            Type_of_Bonus = :Type_of_Bonus, 
            Bonus_Description = :Bonus_Description, 
            Amount = :Amount, 
            Remarks = :Remarks, 
            Status = :Status 
            WHERE 
            id = :id"; 
            
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Bonus_ID = htmlspecialchars(strip_tags($this->Bonus_ID)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Type_of_Bonus = htmlspecialchars(strip_tags($this->Type_of_Bonus)); 
        $this->Bonus_Description = htmlspecialchars(strip_tags($this->Bonus_Description)); 
        $this->Amount = htmlspecialchars(strip_tags($this->Amount)); 
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Bonus_ID", $this->Bonus_ID); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Type_of_Bonus", $this->Type_of_Bonus); 
        $stmt->bindParam(":Bonus_Description", $this->Bonus_Description); 
        $stmt->bindParam(":Amount", $this->Amount); 
        $stmt->bindParam(":Remarks", $this->Remarks); 
        $stmt->bindParam(":Status", $this->Status); 
        $stmt->bindParam(":id", $this->id); 

        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete record 
    function delete(){  
        $query = "DELETE FROM tbl_payroll_bonuses WHERE id = ?"; 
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
        $query = "SELECT * FROM tbl_payroll_bonuses ORDER BY id DESC LIMIT ?, ?"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT); 
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT); 
        $stmt->execute(); 
        return $stmt; 
    } 

    // used for paging count 
    public function count(){ 
        $query = "SELECT COUNT(*) as total_rows FROM tbl_payroll_bonuses"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text and numeric fields[cite: 18]
        $query = "SELECT * FROM tbl_payroll_bonuses
            WHERE Bonus_ID LIKE ? OR Employee_ID LIKE ? OR Type_of_Bonus LIKE ? OR Bonus_Description LIKE ? OR Remarks LIKE ? OR Status LIKE ? OR id LIKE ? OR Amount LIKE ?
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
        
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>