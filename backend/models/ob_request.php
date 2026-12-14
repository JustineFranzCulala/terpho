<?php
class Ob_request {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_ob_request fields
    public $id;
    public $OB_ID;
    public $Employee_ID;
    public $Destination;
    public $Purpose;
    public $Contact_Person;
    public $Date_From;
    public $Date_To;
    public $Time_From;
    public $Time_To;
    public $No_Of_Days;
    public $No_Of_Hours;
    public $Approved_1;
    public $Approved_2;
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

    // read all official business request records
    function readall() {
        $query = "SELECT * FROM tbl_ob_request ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_ob_request WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->OB_ID = $row['OB_ID'];
            $this->Employee_ID = $row['Employee_ID'];
            $this->Destination = $row['Destination'];
            $this->Purpose = $row['Purpose'];
            $this->Contact_Person = $row['Contact_Person'];
            $this->Date_From = $row['Date_From'];
            $this->Date_To = $row['Date_To'];
            $this->Time_From = $row['Time_From'];
            $this->Time_To = $row['Time_To'];
            $this->No_Of_Days = $row['No_Of_Days'];
            $this->No_Of_Hours = $row['No_Of_Hours'];
            $this->Approved_1 = $row['Approved_1'];
            $this->Approved_2 = $row['Approved_2'];
            $this->Status = $row['Status'];
            $this->Remarks = $row['Remarks'];
            $this->Created_By = $row['Created_By'];
            $this->Date_Created = $row['Date_Created'];
            $this->Modified_By = $row['Modified_By'];
            $this->Date_Modified = $row['Date_Modified'];
        }
    }

    // create official business request record
    function create() {
        $query = "INSERT INTO tbl_ob_request SET
            OB_ID = :OB_ID,  
            Employee_ID = :Employee_ID,
            Destination = :Destination,
            Purpose = :Purpose,
            Contact_Person = :Contact_Person,
            Date_From = :Date_From,
            Date_To = :Date_To,
            Time_From = :Time_From,
            Time_To = :Time_To,
            No_Of_Days = :No_Of_Days,
            No_Of_Hours = :No_Of_Hours,
            Approved_1 = :Approved_1,
            Approved_2 = :Approved_2,
            Status = :Status,
            Remarks = :Remarks,
            Created_By = :Created_By,
            Date_Created = :Date_Created,
            Modified_By = :Modified_By,
            Date_Modified = :Date_Modified";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->OB_ID = htmlspecialchars(strip_tags($this->OB_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Destination = htmlspecialchars(strip_tags($this->Destination));
        $this->Purpose = htmlspecialchars(strip_tags($this->Purpose));
        $this->Contact_Person = htmlspecialchars(strip_tags($this->Contact_Person));
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From));
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To));
        $this->Time_From = htmlspecialchars(strip_tags($this->Time_From));
        $this->Time_To = htmlspecialchars(strip_tags($this->Time_To));
        $this->No_Of_Days = htmlspecialchars(strip_tags($this->No_Of_Days));
        $this->No_Of_Hours = htmlspecialchars(strip_tags($this->No_Of_Hours));
        $this->Approved_1 = htmlspecialchars(strip_tags($this->Approved_1));
        $this->Approved_2 = htmlspecialchars(strip_tags($this->Approved_2));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Created_By = htmlspecialchars(strip_tags($this->Created_By));
        $this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created));
        $this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By));
        $this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified));

        // bind values
        $stmt->bindParam(":OB_ID", $this->OB_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Destination", $this->Destination);
        $stmt->bindParam(":Purpose", $this->Purpose);
        $stmt->bindParam(":Contact_Person", $this->Contact_Person);
        $stmt->bindParam(":Date_From", $this->Date_From);
        $stmt->bindParam(":Date_To", $this->Date_To);
        $stmt->bindParam(":Time_From", $this->Time_From);
        $stmt->bindParam(":Time_To", $this->Time_To);
        $stmt->bindParam(":No_Of_Days", $this->No_Of_Days);
        $stmt->bindParam(":No_Of_Hours", $this->No_Of_Hours);
        $stmt->bindParam(":Approved_1", $this->Approved_1);
        $stmt->bindParam(":Approved_2", $this->Approved_2);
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

    // update official business request record
    function update() {
        $query = "UPDATE tbl_ob_request
            SET
                OB_ID = :OB_ID,
                Employee_ID = :Employee_ID,
                Destination = :Destination,
                Purpose = :Purpose,
                Contact_Person = :Contact_Person,
                Date_From = :Date_From,
                Date_To = :Date_To,
                Time_From = :Time_From,
                Time_To = :Time_To,
                No_Of_Days = :No_Of_Days,
                No_Of_Hours = :No_Of_Hours,
                Approved_1 = :Approved_1,
                Approved_2 = :Approved_2,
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
        $this->OB_ID = htmlspecialchars(strip_tags($this->OB_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Destination = htmlspecialchars(strip_tags($this->Destination));
        $this->Purpose = htmlspecialchars(strip_tags($this->Purpose));
        $this->Contact_Person = htmlspecialchars(strip_tags($this->Contact_Person));
        $this->Date_From = htmlspecialchars(strip_tags($this->Date_From));
        $this->Date_To = htmlspecialchars(strip_tags($this->Date_To));
        $this->Time_From = htmlspecialchars(strip_tags($this->Time_From));
        $this->Time_To = htmlspecialchars(strip_tags($this->Time_To));
        $this->No_Of_Days = htmlspecialchars(strip_tags($this->No_Of_Days));
        $this->No_Of_Hours = htmlspecialchars(strip_tags($this->No_Of_Hours));
        $this->Approved_1 = htmlspecialchars(strip_tags($this->Approved_1));
        $this->Approved_2 = htmlspecialchars(strip_tags($this->Approved_2));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Created_By = htmlspecialchars(strip_tags($this->Created_By));
        $this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created));
        $this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By));
        $this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":OB_ID", $this->OB_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Destination", $this->Destination);
        $stmt->bindParam(":Purpose", $this->Purpose);
        $stmt->bindParam(":Contact_Person", $this->Contact_Person);
        $stmt->bindParam(":Date_From", $this->Date_From);
        $stmt->bindParam(":Date_To", $this->Date_To);
        $stmt->bindParam(":Time_From", $this->Time_From);
        $stmt->bindParam(":Time_To", $this->Time_To);
        $stmt->bindParam(":No_Of_Days", $this->No_Of_Days);
        $stmt->bindParam(":No_Of_Hours", $this->No_Of_Hours);
        $stmt->bindParam(":Approved_1", $this->Approved_1);
        $stmt->bindParam(":Approved_2", $this->Approved_2);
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

    // delete official business request record
    function delete() {
        $query = "DELETE FROM tbl_ob_request WHERE id = ?";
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
        $query = "SELECT * FROM tbl_ob_request ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_ob_request";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_ob_request
            WHERE OB_ID LIKE ? 
               OR Employee_ID LIKE ? 
               OR Destination LIKE ? 
               OR Purpose LIKE ? 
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