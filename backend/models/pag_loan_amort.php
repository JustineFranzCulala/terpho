<?php
class Pag_loan_amort {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_pag_loan_amort fields
    public $id;
    public $PagIbig_Loan_ID;
    public $Employee_ID;
    public $Payment_Month;
    public $Payment_Year;
    public $Amount_Due;
    public $Due_Date;
    public $Status;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all pag-ibig loan amortization records
    function readall() {
        $query = "SELECT * FROM tbl_pag_loan_amort ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_pag_loan_amort WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->PagIbig_Loan_ID = $row['PagIbig_Loan_ID'];
            $this->Employee_ID = $row['Employee_ID'];
            $this->Payment_Month = $row['Payment_Month'];
            $this->Payment_Year = $row['Payment_Year'];
            $this->Amount_Due = $row['Amount_Due'];
            $this->Due_Date = $row['Due_Date'];
            $this->Status = $row['Status'];
        }
    }

    // create pag-ibig loan amortization record
    function create() {
        $query = "INSERT INTO tbl_pag_loan_amort SET
            PagIbig_Loan_ID = :PagIbig_Loan_ID,  
            Employee_ID = :Employee_ID,
            Payment_Month = :Payment_Month,
            Payment_Year = :Payment_Year,
            Amount_Due = :Amount_Due,
            Due_Date = :Due_Date,
            Status = :Status";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->PagIbig_Loan_ID = htmlspecialchars(strip_tags($this->PagIbig_Loan_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Payment_Month = htmlspecialchars(strip_tags($this->Payment_Month));
        $this->Payment_Year = htmlspecialchars(strip_tags($this->Payment_Year));
        $this->Amount_Due = htmlspecialchars(strip_tags($this->Amount_Due));
        $this->Due_Date = htmlspecialchars(strip_tags($this->Due_Date));
        $this->Status = htmlspecialchars(strip_tags($this->Status));

        // bind values
        $stmt->bindParam(":PagIbig_Loan_ID", $this->PagIbig_Loan_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Payment_Month", $this->Payment_Month);
        $stmt->bindParam(":Payment_Year", $this->Payment_Year);
        $stmt->bindParam(":Amount_Due", $this->Amount_Due);
        $stmt->bindParam(":Due_Date", $this->Due_Date);
        $stmt->bindParam(":Status", $this->Status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update pag-ibig loan amortization record
    function update() {
        $query = "UPDATE tbl_pag_loan_amort
            SET
                PagIbig_Loan_ID = :PagIbig_Loan_ID,
                Employee_ID = :Employee_ID,
                Payment_Month = :Payment_Month,
                Payment_Year = :Payment_Year,
                Amount_Due = :Amount_Due,
                Due_Date = :Due_Date,
                Status = :Status
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->PagIbig_Loan_ID = htmlspecialchars(strip_tags($this->PagIbig_Loan_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Payment_Month = htmlspecialchars(strip_tags($this->Payment_Month));
        $this->Payment_Year = htmlspecialchars(strip_tags($this->Payment_Year));
        $this->Amount_Due = htmlspecialchars(strip_tags($this->Amount_Due));
        $this->Due_Date = htmlspecialchars(strip_tags($this->Due_Date));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":PagIbig_Loan_ID", $this->PagIbig_Loan_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Payment_Month", $this->Payment_Month);
        $stmt->bindParam(":Payment_Year", $this->Payment_Year);
        $stmt->bindParam(":Amount_Due", $this->Amount_Due);
        $stmt->bindParam(":Due_Date", $this->Due_Date);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete pag-ibig loan amortization record
    function delete() {
        $query = "DELETE FROM tbl_pag_loan_amort WHERE id = ?";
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
        $query = "SELECT * FROM tbl_pag_loan_amort ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_pag_loan_amort";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_pag_loan_amort
            WHERE PagIbig_Loan_ID LIKE ? 
               OR Employee_ID LIKE ? 
               OR Payment_Month LIKE ? 
               OR Payment_Year LIKE ? 
               OR Due_Date LIKE ? 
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
        $stmt->bindParam(6, $keywords);
        
        $stmt->execute();
        return $stmt;
    }
}
?>