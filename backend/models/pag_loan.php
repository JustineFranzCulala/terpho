<?php
class Pag_loan {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_pag_loan fields
    public $id;
    public $PagIbig_Loan_ID;
    public $Employee_ID;
    public $Loan_App_No;
    public $Loan_Amount;
    public $Loan_Value;
    public $Date_From;
    public $Date_To;
    public $Monthly_Amortization;
    public $Status;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all pag-ibig loan records
    function readall() {
        $query = "SELECT * FROM tbl_pag_loan ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_pag_loan WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->PagIbig_Loan_ID = $row['PagIbig_Loan_ID'];
            $this->Employee_ID = $row['Employee_ID'];
            $this->Loan_App_No = $row['Loan_App_No'];
            $this->Loan_Amount = $row['Loan_Amount'];
            $this->Loan_Value = $row['Loan_Value'];
            $this->Date_From = $row['Date_From'];
            $this->Date_To = $row['Date_To'];
            $this->Monthly_Amortization = $row['Monthly_Amortization'];
            $this->Status = $row['Status'];
        }
    }

    // create pag-ibig loan record
    function create() {
        $query = "INSERT INTO tbl_pag_loan SET
            PagIbig_Loan_ID = :PagIbig_Loan_ID,  
            Employee_ID = :Employee_ID,
            Loan_App_No = :Loan_App_No,
            Loan_Amount = :Loan_Amount,
            Loan_Value = :Loan_Value,
            Date_From = :Date_From,
            Date_To = :Date_To,
            Monthly_Amortization = :Monthly_Amortization,
            Status = :Status";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->PagIbig_Loan_ID = htmlspecialchars(strip_tags($this->PagIbig_Loan_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Loan_App_No = htmlspecialchars(strip_tags($this->Loan_App_No));
        $this->Loan_Amount = htmlspecialchars(strip_tags($this->Loan_Amount));
        $this->Loan_Value = htmlspecialchars(strip_tags($this->Loan_Value));
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From));
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To));
        $this->Monthly_Amortization = htmlspecialchars(strip_tags($this->Monthly_Amortization));
        $this->Status = htmlspecialchars(strip_tags($this->Status));

        // bind values
        $stmt->bindParam(":PagIbig_Loan_ID", $this->PagIbig_Loan_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Loan_App_No", $this->Loan_App_No);
        $stmt->bindParam(":Loan_Amount", $this->Loan_Amount);
        $stmt->bindParam(":Loan_Value", $this->Loan_Value);
        $stmt->bindParam(":Date_From", $this->Date_From);
        $stmt->bindParam(":Date_To", $this->Date_To);
        $stmt->bindParam(":Monthly_Amortization", $this->Monthly_Amortization);
        $stmt->bindParam(":Status", $this->Status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update pag-ibig loan record
    function update() {
        $query = "UPDATE tbl_pag_loan
            SET
                PagIbig_Loan_ID = :PagIbig_Loan_ID,
                Employee_ID = :Employee_ID,
                Loan_App_No = :Loan_App_No,
                Loan_Amount = :Loan_Amount,
                Loan_Value = :Loan_Value,
                Date_From = :Date_From,
                Date_To = :Date_To,
                Monthly_Amortization = :Monthly_Amortization,
                Status = :Status
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->PagIbig_Loan_ID = htmlspecialchars(strip_tags($this->PagIbig_Loan_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Loan_App_No = htmlspecialchars(strip_tags($this->Loan_App_No));
        $this->Loan_Amount = htmlspecialchars(strip_tags($this->Loan_Amount));
        $this->Loan_Value = htmlspecialchars(strip_tags($this->Loan_Value));
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From));
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To));
        $this->Monthly_Amortization = htmlspecialchars(strip_tags($this->Monthly_Amortization));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":PagIbig_Loan_ID", $this->PagIbig_Loan_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Loan_App_No", $this->Loan_App_No);
        $stmt->bindParam(":Loan_Amount", $this->Loan_Amount);
        $stmt->bindParam(":Loan_Value", $this->Loan_Value);
        $stmt->bindParam(":Date_From", $this->Date_From);
        $stmt->bindParam(":Date_To", $this->Date_To);
        $stmt->bindParam(":Monthly_Amortization", $this->Monthly_Amortization);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete pag-ibig loan record
    function delete() {
        $query = "DELETE FROM tbl_pag_loan WHERE id = ?";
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
        $query = "SELECT * FROM tbl_pag_loan ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_pag_loan";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_pag_loan
            WHERE PagIbig_Loan_ID LIKE ? 
               OR Employee_ID LIKE ? 
               OR Loan_App_No LIKE ? 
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
        
        $stmt->execute();
        return $stmt;
    }
}
?>