<?php
class Overtime {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_overtime fields
    public $id;
    public $Type_Of_OT;
    public $Overtime_ID;
    public $Employee_ID;
    public $Date_Requested;
    public $Log_In_Date;
    public $Time_In;
    public $Log_Out_Date;
    public $Time_Out;
    public $Total_Hours;
    public $Overtime_Pay;
    public $Overtime_Status;
    public $Remarks;
    public $Attachment;
    public $Approval_1;
    public $Approval_2;
    public $Ordinary;
    public $Restday;
    public $Special_Holiday;
    public $Regular_Holiday;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all overtime records
    function readall() {
        $query = "SELECT * FROM tbl_overtime ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_overtime WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->Type_Of_OT = $row['Type_Of_OT'];
            $this->Overtime_ID = $row['Overtime_ID'];
            $this->Employee_ID = $row['Employee_ID'];
            $this->Date_Requested = $row['Date_Requested'];
            $this->Log_In_Date = $row['Log_In_Date'];
            $this->Time_In = $row['Time_In'];
            $this->Log_Out_Date = $row['Log_Out_Date'];
            $this->Time_Out = $row['Time_Out'];
            $this->Total_Hours = $row['Total_Hours'];
            $this->Overtime_Pay = $row['Overtime_Pay'];
            $this->Overtime_Status = $row['Overtime_Status'];
            $this->Remarks = $row['Remarks'];
            $this->Attachment = $row['Attachment'];
            $this->Approval_1 = $row['Approval_1'];
            $this->Approval_2 = $row['Approval_2'];
            $this->Ordinary = $row['Ordinary'];
            $this->Restday = $row['Restday'];
            $this->Special_Holiday = $row['Special_Holiday'];
            $this->Regular_Holiday = $row['Regular_Holiday'];
        }
    }

    // create overtime record
    function create() {
        $query = "INSERT INTO tbl_overtime SET
            Type_Of_OT = :Type_Of_OT,  
            Overtime_ID = :Overtime_ID,
            Employee_ID = :Employee_ID,
            Date_Requested = :Date_Requested,
            Log_In_Date = :Log_In_Date,
            Time_In = :Time_In,
            Log_Out_Date = :Log_Out_Date,
            Time_Out = :Time_Out,
            Total_Hours = :Total_Hours,
            Overtime_Pay = :Overtime_Pay,
            Overtime_Status = :Overtime_Status,
            Remarks = :Remarks,
            Attachment = :Attachment,
            Approval_1 = :Approval_1,
            Approval_2 = :Approval_2,
            Ordinary = :Ordinary,
            Restday = :Restday,
            Special_Holiday = :Special_Holiday,
            Regular_Holiday = :Regular_Holiday";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->Type_Of_OT = htmlspecialchars(strip_tags($this->Type_Of_OT));
        $this->Overtime_ID = htmlspecialchars(strip_tags($this->Overtime_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Date_Requested = htmlspecialchars(strip_tags($this->Date_Requested));
        $this->Log_In_Date = htmlspecialchars(strip_tags($this->Log_In_Date));
        $this->Time_In = htmlspecialchars(strip_tags($this->Time_In));
        $this->Log_Out_Date = htmlspecialchars(strip_tags($this->Log_Out_Date));
        $this->Time_Out = htmlspecialchars(strip_tags($this->Time_Out));
        $this->Total_Hours = htmlspecialchars(strip_tags($this->Total_Hours));
        $this->Overtime_Pay = htmlspecialchars(strip_tags($this->Overtime_Pay));
        $this->Overtime_Status = htmlspecialchars(strip_tags($this->Overtime_Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Attachment = htmlspecialchars(strip_tags($this->Attachment));
        $this->Approval_1 = htmlspecialchars(strip_tags($this->Approval_1));
        $this->Approval_2 = htmlspecialchars(strip_tags($this->Approval_2));
        $this->Ordinary = htmlspecialchars(strip_tags($this->Ordinary));
        $this->Restday = htmlspecialchars(strip_tags($this->Restday));
        $this->Special_Holiday = htmlspecialchars(strip_tags($this->Special_Holiday));
        $this->Regular_Holiday = htmlspecialchars(strip_tags($this->Regular_Holiday));

        // bind values
        $stmt->bindParam(":Type_Of_OT", $this->Type_Of_OT);
        $stmt->bindParam(":Overtime_ID", $this->Overtime_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Date_Requested", $this->Date_Requested);
        $stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
        $stmt->bindParam(":Time_In", $this->Time_In);
        $stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date);
        $stmt->bindParam(":Time_Out", $this->Time_Out);
        $stmt->bindParam(":Total_Hours", $this->Total_Hours);
        $stmt->bindParam(":Overtime_Pay", $this->Overtime_Pay);
        $stmt->bindParam(":Overtime_Status", $this->Overtime_Status);
        $stmt->bindParam(":Remarks", $this->Remarks);
        $stmt->bindParam(":Attachment", $this->Attachment);
        $stmt->bindParam(":Approval_1", $this->Approval_1);
        $stmt->bindParam(":Approval_2", $this->Approval_2);
        $stmt->bindParam(":Ordinary", $this->Ordinary);
        $stmt->bindParam(":Restday", $this->Restday);
        $stmt->bindParam(":Special_Holiday", $this->Special_Holiday);
        $stmt->bindParam(":Regular_Holiday", $this->Regular_Holiday);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update overtime record
    function update() {
        $query = "UPDATE tbl_overtime
            SET
                Type_Of_OT = :Type_Of_OT,
                Overtime_ID = :Overtime_ID,
                Employee_ID = :Employee_ID,
                Date_Requested = :Date_Requested,
                Log_In_Date = :Log_In_Date,
                Time_In = :Time_In,
                Log_Out_Date = :Log_Out_Date,
                Time_Out = :Time_Out,
                Total_Hours = :Total_Hours,
                Overtime_Pay = :Overtime_Pay,
                Overtime_Status = :Overtime_Status,
                Remarks = :Remarks,
                Attachment = :Attachment,
                Approval_1 = :Approval_1,
                Approval_2 = :Approval_2,
                Ordinary = :Ordinary,
                Restday = :Restday,
                Special_Holiday = :Special_Holiday,
                Regular_Holiday = :Regular_Holiday
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->Type_Of_OT = htmlspecialchars(strip_tags($this->Type_Of_OT));
        $this->Overtime_ID = htmlspecialchars(strip_tags($this->Overtime_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Date_Requested = htmlspecialchars(strip_tags($this->Date_Requested));
        $this->Log_In_Date = htmlspecialchars(strip_tags($this->Log_In_Date));
        $this->Time_In = htmlspecialchars(strip_tags($this->Time_In));
        $this->Log_Out_Date = htmlspecialchars(strip_tags($this->Log_Out_Date));
        $this->Time_Out = htmlspecialchars(strip_tags($this->Time_Out));
        $this->Total_Hours = htmlspecialchars(strip_tags($this->Total_Hours));
        $this->Overtime_Pay = htmlspecialchars(strip_tags($this->Overtime_Pay));
        $this->Overtime_Status = htmlspecialchars(strip_tags($this->Overtime_Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->Attachment = htmlspecialchars(strip_tags($this->Attachment));
        $this->Approval_1 = htmlspecialchars(strip_tags($this->Approval_1));
        $this->Approval_2 = htmlspecialchars(strip_tags($this->Approval_2));
        $this->Ordinary = htmlspecialchars(strip_tags($this->Ordinary));
        $this->Restday = htmlspecialchars(strip_tags($this->Restday));
        $this->Special_Holiday = htmlspecialchars(strip_tags($this->Special_Holiday));
        $this->Regular_Holiday = htmlspecialchars(strip_tags($this->Regular_Holiday));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":Type_Of_OT", $this->Type_Of_OT);
        $stmt->bindParam(":Overtime_ID", $this->Overtime_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Date_Requested", $this->Date_Requested);
        $stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
        $stmt->bindParam(":Time_In", $this->Time_In);
        $stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date);
        $stmt->bindParam(":Time_Out", $this->Time_Out);
        $stmt->bindParam(":Total_Hours", $this->Total_Hours);
        $stmt->bindParam(":Overtime_Pay", $this->Overtime_Pay);
        $stmt->bindParam(":Overtime_Status", $this->Overtime_Status);
        $stmt->bindParam(":Remarks", $this->Remarks);
        $stmt->bindParam(":Attachment", $this->Attachment);
        $stmt->bindParam(":Approval_1", $this->Approval_1);
        $stmt->bindParam(":Approval_2", $this->Approval_2);
        $stmt->bindParam(":Ordinary", $this->Ordinary);
        $stmt->bindParam(":Restday", $this->Restday);
        $stmt->bindParam(":Special_Holiday", $this->Special_Holiday);
        $stmt->bindParam(":Regular_Holiday", $this->Regular_Holiday);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete overtime record
    function delete() {
        $query = "DELETE FROM tbl_overtime WHERE id = ?";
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
        $query = "SELECT * FROM tbl_overtime ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_overtime";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_overtime
            WHERE Type_Of_OT LIKE ? 
               OR Overtime_ID LIKE ? 
               OR Employee_ID LIKE ? 
               OR Overtime_Status LIKE ? 
               OR Remarks LIKE ?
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