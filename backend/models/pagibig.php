<?php
class Pagibig {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_pagibig fields
    public $id;
    public $PagIbig_ID;
    public $Salary_From;
    public $Salary_To;
    public $Employer_Share_Rate;
    public $Employee_Share_Rate;
    public $Maximum_Fund;
    public $Status;
    public $Remarks;
    public $Created_By;
    public $Date_Created;
    public $Modified_By;
    public $Date_Modified;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all pagibig records
    function readall() {
        $query = "SELECT * FROM tbl_pagibig ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_pagibig WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->PagIbig_ID = $row['PagIbig_ID'];
            $this->Salary_From = $row['Salary_From'];
            $this->Salary_To = $row['Salary_To'];
            $this->Employer_Share_Rate = $row['Employer_Share_Rate'];
            $this->Employee_Share_Rate = $row['Employee_Share_Rate'];
            $this->Maximum_Fund = $row['Maximum_Fund'];
            $this->Status = $row['Status'];
            $this->Remarks = $row['Remarks'];
            $this->Created_By = $row['Created_By'];
            $this->Date_Created = $row['Date_Created'];
            $this->Modified_By = $row['Modified_By'];
            $this->Date_Modified = $row['Date_Modified'];
        }
    }

    // create pagibig record
    function create() {
        $query = "INSERT INTO tbl_pagibig SET
            PagIbig_ID = :PagIbig_ID,  
            Salary_From = :Salary_From,
            Salary_To = :Salary_To,
            Employer_Share_Rate = :Employer_Share_Rate,
            Employee_Share_Rate = :Employee_Share_Rate,
            Maximum_Fund = :Maximum_Fund,
            Status = :Status,
            Remarks = :Remarks,
            Created_By = :Created_By,
            Date_Created = :Date_Created,
            Modified_By = :Modified_By,
            Date_Modified = :Date_Modified";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->PagIbig_ID = htmlspecialchars(strip_tags($this->PagIbig_ID));
        $this->Salary_From = htmlspecialchars(strip_tags($this->Salary_From));
        $this->Salary_To = htmlspecialchars(strip_tags($this->Salary_To));
        $this->Employer_Share_Rate = htmlspecialchars(strip_tags($this->Employer_Share_Rate));
        $this->Employee_Share_Rate = htmlspecialchars(strip_tags($this->Employee_Share_Rate));
        $this->Maximum_Fund = htmlspecialchars(strip_tags($this->Maximum_Fund));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Created_By = htmlspecialchars(strip_tags($this->Created_By));
        $this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created));
        $this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By));
        $this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified));

        // bind values
        $stmt->bindParam(":PagIbig_ID", $this->PagIbig_ID);
        $stmt->bindParam(":Salary_From", $this->Salary_From);
        $stmt->bindParam(":Salary_To", $this->Salary_To);
        $stmt->bindParam(":Employer_Share_Rate", $this->Employer_Share_Rate);
        $stmt->bindParam(":Employee_Share_Rate", $this->Employee_Share_Rate);
        $stmt->bindParam(":Maximum_Fund", $this->Maximum_Fund);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":Remarks", $this->Remarks);
        $stmt->bindParam(":Created_By", $this->Created_By);
        $stmt->bindParam(":Date_Created", $this->Date_Created);
        $stmt->bindParam(":Modified_By", $this->Modified_By);
        $stmt->bindParam(":Date_Modified", $this->Date_Modified);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update pagibig record
    function update() {
        $query = "UPDATE tbl_pagibig
            SET
                PagIbig_ID = :PagIbig_ID,
                Salary_From = :Salary_From,
                Salary_To = :Salary_To,
                Employer_Share_Rate = :Employer_Share_Rate,
                Employee_Share_Rate = :Employee_Share_Rate,
                Maximum_Fund = :Maximum_Fund,
                Status = :Status,
                Remarks = :Remarks,
                Created_By = :Created_By,
                Date_Created = :Date_Created,
                Modified_By = :Modified_By,
                Date_Modified = :Date_Modified
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->PagIbig_ID = htmlspecialchars(strip_tags($this->PagIbig_ID));
        $this->Salary_From = htmlspecialchars(strip_tags($this->Salary_From));
        $this->Salary_To = htmlspecialchars(strip_tags($this->Salary_To));
        $this->Employer_Share_Rate = htmlspecialchars(strip_tags($this->Employer_Share_Rate));
        $this->Employee_Share_Rate = htmlspecialchars(strip_tags($this->Employee_Share_Rate));
        $this->Maximum_Fund = htmlspecialchars(strip_tags($this->Maximum_Fund));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Created_By = htmlspecialchars(strip_tags($this->Created_By));
        $this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created));
        $this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By));
        $this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":PagIbig_ID", $this->PagIbig_ID);
        $stmt->bindParam(":Salary_From", $this->Salary_From);
        $stmt->bindParam(":Salary_To", $this->Salary_To);
        $stmt->bindParam(":Employer_Share_Rate", $this->Employer_Share_Rate);
        $stmt->bindParam(":Employee_Share_Rate", $this->Employee_Share_Rate);
        $stmt->bindParam(":Maximum_Fund", $this->Maximum_Fund);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":Remarks", $this->Remarks);
        $stmt->bindParam(":Created_By", $this->Created_By);
        $stmt->bindParam(":Date_Created", $this->Date_Created);
        $stmt->bindParam(":Modified_By", $this->Modified_By);
        $stmt->bindParam(":Date_Modified", $this->Date_Modified);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete pagibig record
    function delete() {
        $query = "DELETE FROM tbl_pagibig WHERE id = ?";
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
        $query = "SELECT * FROM tbl_pagibig ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_pagibig";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_pagibig
            WHERE PagIbig_ID LIKE ? 
               OR Status LIKE ? 
               OR Remarks LIKE ? 
               OR Created_By LIKE ? 
               OR Modified_By LIKE ?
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