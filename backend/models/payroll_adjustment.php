<?php
class Payroll_adjustment {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_payroll_adjustment fields
    public $id;
    public $Adjustment_ID;
    public $Employee_ID;
    public $Type_of_Adjustment;
    public $Adjustment_Description;
    public $Amount;
    public $Remarks;
    public $Status;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all payroll adjustments
    function readall() {
        $query = "SELECT * FROM tbl_payroll_adjustment ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // used when filling up the update form
    function readOne() {
        $query = "SELECT * FROM tbl_payroll_adjustment WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->Adjustment_ID = $row['Adjustment_ID'];
            $this->Employee_ID = $row['Employee_ID'];
            $this->Type_of_Adjustment = $row['Type_of_Adjustment'];
            $this->Adjustment_Description = $row['Adjustment_Description'];
            $this->Amount = $row['Amount'];
            $this->Remarks = $row['Remarks'];
            $this->Status = $row['Status'];
        }
    }

    // create payroll adjustment
    function create() {
        $query = "INSERT INTO tbl_payroll_adjustment SET
            Adjustment_ID = :Adjustment_ID,  
            Employee_ID = :Employee_ID,
            Type_of_Adjustment = :Type_of_Adjustment,
            Adjustment_Description = :Adjustment_Description,
            Amount = :Amount,
            Remarks = :Remarks,
            Status = :Status";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->Adjustment_ID = htmlspecialchars(strip_tags($this->Adjustment_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Type_of_Adjustment = htmlspecialchars(strip_tags($this->Type_of_Adjustment));
        $this->Adjustment_Description = htmlspecialchars(strip_tags($this->Adjustment_Description));
        $this->Amount = htmlspecialchars(strip_tags($this->Amount));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Status = htmlspecialchars(strip_tags($this->Status));

        // bind values
        $stmt->bindParam(":Adjustment_ID", $this->Adjustment_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Type_of_Adjustment", $this->Type_of_Adjustment);
        $stmt->bindParam(":Adjustment_Description", $this->Adjustment_Description);
        $stmt->bindParam(":Amount", $this->Amount);
        $stmt->bindParam(":Remarks", $this->Remarks);
        $stmt->bindParam(":Status", $this->Status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update the payroll adjustment
    function update() {
        $query = "UPDATE tbl_payroll_adjustment
            SET
                Adjustment_ID = :Adjustment_ID,
                Employee_ID = :Employee_ID,
                Type_of_Adjustment = :Type_of_Adjustment,
                Adjustment_Description = :Adjustment_Description,
                Amount = :Amount,
                Remarks = :Remarks,
                Status = :Status
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->Adjustment_ID = htmlspecialchars(strip_tags($this->Adjustment_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Type_of_Adjustment = htmlspecialchars(strip_tags($this->Type_of_Adjustment));
        $this->Adjustment_Description = htmlspecialchars(strip_tags($this->Adjustment_Description));
        $this->Amount = htmlspecialchars(strip_tags($this->Amount));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":Adjustment_ID", $this->Adjustment_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Type_of_Adjustment", $this->Type_of_Adjustment);
        $stmt->bindParam(":Adjustment_Description", $this->Adjustment_Description);
        $stmt->bindParam(":Amount", $this->Amount);
        $stmt->bindParam(":Remarks", $this->Remarks);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete the payroll adjustment
    function delete() {
        $query = "DELETE FROM tbl_payroll_adjustment WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // read records with pagination
    public function readPaging($from_record_num, $records_per_page) {
        $query = "SELECT * FROM tbl_payroll_adjustment ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_payroll_adjustment";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_payroll_adjustment
            WHERE Adjustment_ID LIKE ? 
               OR Employee_ID LIKE ? 
               OR Type_of_Adjustment LIKE ? 
               OR Adjustment_Description LIKE ? 
               OR Status LIKE ?
            ORDER BY id DESC";
            
        $stmt = $this->conn->prepare($query);
        
        // sanitize keywords
        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";
        
        // bind parameters
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->bindParam(4, $keywords);
        $stmt->bindParam(5, $keywords);
        
        $stmt->execute();
        return $stmt;
    }
}
?>