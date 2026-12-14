<?php
class Ob_logs {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_ob_logs fields
    public $id;
    public $OB_ID;
    public $Employee_ID;
    public $Attendance_Date_In;
    public $Log_In_Date;
    public $Log_In_Time;
    public $Log_Out_Date;
    public $Log_Out_Time;
    public $Log_In_Remarks;
    public $Log_Out_Remarks;
    public $Status;
    public $Remarks;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all official business logs records
    function readall() {
        $query = "SELECT * FROM tbl_ob_logs ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_ob_logs WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->OB_ID = $row['OB_ID'];
            $this->Employee_ID = $row['Employee_ID'];
            $this->Attendance_Date_In = $row['Attendance_Date_In'];
            $this->Log_In_Date = $row['Log_In_Date'];
            $this->Log_In_Time = $row['Log_In_Time'];
            $this->Log_Out_Date = $row['Log_Out_Date'];
            $this->Log_Out_Time = $row['Log_Out_Time'];
            $this->Log_In_Remarks = $row['Log_In_Remarks'];
            $this->Log_Out_Remarks = $row['Log_Out_Remarks'];
            $this->Status = $row['Status'];
            $this->Remarks = $row['Remarks'];
        }
    }

    // create official business log record
    function create() {
        $query = "INSERT INTO tbl_ob_logs SET
            OB_ID = :OB_ID,  
            Employee_ID = :Employee_ID,
            Attendance_Date_In = :Attendance_Date_In,
            Log_In_Date = :Log_In_Date,
            Log_In_Time = :Log_In_Time,
            Log_Out_Date = :Log_Out_Date,
            Log_Out_Time = :Log_Out_Time,
            Log_In_Remarks = :Log_In_Remarks,
            Log_Out_Remarks = :Log_Out_Remarks,
            Status = :Status,
            Remarks = :Remarks";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->OB_ID = htmlspecialchars(strip_tags($this->OB_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Attendance_Date_In = htmlspecialchars(strip_tags($this->Attendance_Date_In));
        $this->Log_In_Date = htmlspecialchars(strip_tags($this->Log_In_Date));
        $this->Log_In_Time = htmlspecialchars(strip_tags($this->Log_In_Time));
        $this->Log_Out_Date = htmlspecialchars(strip_tags($this->Log_Out_Date));
        $this->Log_Out_Time = htmlspecialchars(strip_tags($this->Log_Out_Time));
        $this->Log_In_Remarks = htmlspecialchars(strip_tags($this->Log_In_Remarks));
        $this->Log_Out_Remarks = htmlspecialchars(strip_tags($this->Log_Out_Remarks));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));

        // bind values
        $stmt->bindParam(":OB_ID", $this->OB_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In);
        $stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
        $stmt->bindParam(":Log_In_Time", $this->Log_In_Time);
        $stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date);
        $stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time);
        $stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks);
        $stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":Remarks", $this->Remarks);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update official business log record
    function update() {
        $query = "UPDATE tbl_ob_logs
            SET
                OB_ID = :OB_ID,
                Employee_ID = :Employee_ID,
                Attendance_Date_In = :Attendance_Date_In,
                Log_In_Date = :Log_In_Date,
                Log_In_Time = :Log_In_Time,
                Log_Out_Date = :Log_Out_Date,
                Log_Out_Time = :Log_Out_Time,
                Log_In_Remarks = :Log_In_Remarks,
                Log_Out_Remarks = :Log_Out_Remarks,
                Status = :Status,
                Remarks = :Remarks
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->OB_ID = htmlspecialchars(strip_tags($this->OB_ID));
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Attendance_Date_In = htmlspecialchars(strip_tags($this->Attendance_Date_In));
        $this->Log_In_Date = htmlspecialchars(strip_tags($this->Log_In_Date));
        $this->Log_In_Time = htmlspecialchars(strip_tags($this->Log_In_Time));
        $this->Log_Out_Date = htmlspecialchars(strip_tags($this->Log_Out_Date));
        $this->Log_Out_Time = htmlspecialchars(strip_tags($this->Log_Out_Time));
        $this->Log_In_Remarks = htmlspecialchars(strip_tags($this->Log_In_Remarks));
        $this->Log_Out_Remarks = htmlspecialchars(strip_tags($this->Log_Out_Remarks));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":OB_ID", $this->OB_ID);
        $stmt->bindParam(":Employee_ID", $this->Employee_ID);
        $stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In);
        $stmt->bindParam(":Log_In_Date", $this->Log_In_Date);
        $stmt->bindParam(":Log_In_Time", $this->Log_In_Time);
        $stmt->bindParam(":Log_Out_Date", $this->Log_Out_Date);
        $stmt->bindParam(":Log_Out_Time", $this->Log_Out_Time);
        $stmt->bindParam(":Log_In_Remarks", $this->Log_In_Remarks);
        $stmt->bindParam(":Log_Out_Remarks", $this->Log_Out_Remarks);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":Remarks", $this->Remarks);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete official business log record
    function delete() {
        $query = "DELETE FROM tbl_ob_logs WHERE id = ?";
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
        $query = "SELECT * FROM tbl_ob_logs ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_ob_logs";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_ob_logs
            WHERE OB_ID LIKE ? 
               OR Employee_ID LIKE ? 
               OR Status LIKE ? 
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
        
        $stmt->execute();
        return $stmt;
    }
}
?>