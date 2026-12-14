<?php 
class Schedule_daily_payroll { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_schedule_daily_payroll fields[cite: 12]
    public $id; 
    public $Attendance_Date_In; 
    public $Employee_ID; 
    public $Log_In_Day; 
    public $Time_In; 
    public $Log_Out_Day; 
    public $Time_Out; 
    public $Max_Hours; 
    public $User_ID; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read schedule daily payroll list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_schedule_daily_payroll ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_schedule_daily_payroll WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 12]
        $this->id = $row['id']; 
        $this->Attendance_Date_In = $row['Attendance_Date_In']; 
        $this->Employee_ID = $row['Employee_ID']; 
        $this->Log_In_Day = $row['Log_In_Day']; 
        $this->Time_In = $row['Time_In']; 
        $this->Log_Out_Day = $row['Log_Out_Day']; 
        $this->Time_Out = $row['Time_Out']; 
        $this->Max_Hours = $row['Max_Hours']; 
        $this->User_ID = $row['User_ID']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_schedule_daily_payroll SET
            Attendance_Date_In = :Attendance_Date_In,  
            Employee_ID = :Employee_ID, 
            Log_In_Day = :Log_In_Day, 
            Time_In = :Time_In, 
            Log_Out_Day = :Log_Out_Day, 
            Time_Out = :Time_Out, 
            Max_Hours = :Max_Hours, 
            User_ID = :User_ID"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Attendance_Date_In = htmlspecialchars(strip_tags($this->Attendance_Date_In)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Log_In_Day = htmlspecialchars(strip_tags($this->Log_In_Day)); 
        $this->Time_In = htmlspecialchars(strip_tags($this->Time_In)); 
        $this->Log_Out_Day = htmlspecialchars(strip_tags($this->Log_Out_Day)); 
        $this->Time_Out = htmlspecialchars(strip_tags($this->Time_Out)); 
        $this->Max_Hours = htmlspecialchars(strip_tags($this->Max_Hours)); 
        $this->User_ID = htmlspecialchars(strip_tags($this->User_ID)); 

        // bind values 
        $stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Log_In_Day", $this->Log_In_Day); 
        $stmt->bindParam(":Time_In", $this->Time_In); 
        $stmt->bindParam(":Log_Out_Day", $this->Log_Out_Day); 
        $stmt->bindParam(":Time_Out", $this->Time_Out); 
        $stmt->bindParam(":Max_Hours", $this->Max_Hours); 
        $stmt->bindParam(":User_ID", $this->User_ID); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_schedule_daily_payroll 
            SET 
            Attendance_Date_In = :Attendance_Date_In,
            Employee_ID = :Employee_ID, 
            Log_In_Day = :Log_In_Day, 
            Time_In = :Time_In, 
            Log_Out_Day = :Log_Out_Day, 
            Time_Out = :Time_Out, 
            Max_Hours = :Max_Hours, 
            User_ID = :User_ID 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Attendance_Date_In = htmlspecialchars(strip_tags($this->Attendance_Date_In)); 
        $this->Employee_ID = htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Log_In_Day = htmlspecialchars(strip_tags($this->Log_In_Day)); 
        $this->Time_In = htmlspecialchars(strip_tags($this->Time_In)); 
        $this->Log_Out_Day = htmlspecialchars(strip_tags($this->Log_Out_Day)); 
        $this->Time_Out = htmlspecialchars(strip_tags($this->Time_Out)); 
        $this->Max_Hours = htmlspecialchars(strip_tags($this->Max_Hours)); 
        $this->User_ID = htmlspecialchars(strip_tags($this->User_ID)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Attendance_Date_In", $this->Attendance_Date_In); 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Log_In_Day", $this->Log_In_Day); 
        $stmt->bindParam(":Time_In", $this->Time_In); 
        $stmt->bindParam(":Log_Out_Day", $this->Log_Out_Day); 
        $stmt->bindParam(":Time_Out", $this->Time_Out); 
        $stmt->bindParam(":Max_Hours", $this->Max_Hours); 
        $stmt->bindParam(":User_ID", $this->User_ID); 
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
        $query = "DELETE FROM tbl_schedule_daily_payroll WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_schedule_daily_payroll ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_schedule_daily_payroll"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 12]
        $query = "SELECT * FROM tbl_schedule_daily_payroll
            WHERE Attendance_Date_In LIKE ? OR Employee_ID LIKE ? OR Log_In_Day LIKE ? OR Time_In LIKE ? OR Log_Out_Day LIKE ? OR Time_Out LIKE ? OR User_ID LIKE ? OR id LIKE ?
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
        $stmt->bindParam(8, $keywords); 
        
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>