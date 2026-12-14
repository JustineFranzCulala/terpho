<?php 
class Thirteenth_month{  
    // database connection and table name 
    private $conn; 
     
    // object properties 
    public $id; 
    public $Employee_ID; 
    public $Date_Released; 
    public $Date_From; 
    public $Date_To; 
    public $Total_Amount; 
    public $Credit_Year; 
    public $Status; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read thirteenth month list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_thirteenth_month ORDER BY id ASC"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
         
        // execute query 
        $stmt->execute(); 
         
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_thirteenth_month WHERE id = ?"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id of record to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties 
        if($row) {
            $this->id = $row['id']; 
            $this->Employee_ID = $row['Employee_ID']; 
            $this->Date_Released = $row['Date_Released']; 
            $this->Date_From = $row['Date_From']; 
            $this->Date_To = $row['Date_To']; 
            $this->Total_Amount = $row['Total_Amount']; 
            $this->Credit_Year = $row['Credit_Year']; 
            $this->Status = $row['Status']; 
        }
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_thirteenth_month SET
            Employee_ID=:Employee_ID,  
            Date_Released=:Date_Released, 
            Date_From=:Date_From, 
            Date_To=:Date_To, 
            Total_Amount=:Total_Amount, 
            Credit_Year=:Credit_Year, 
            Status=:Status"; 
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        // sanitize
        $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID)); 
        $this->Date_Released=htmlspecialchars(strip_tags($this->Date_Released)); 
        $this->Date_From=htmlspecialchars(strip_tags($this->Date_From)); 
        $this->Date_To=htmlspecialchars(strip_tags($this->Date_To)); 
        $this->Total_Amount=htmlspecialchars(strip_tags($this->Total_Amount)); 
        $this->Credit_Year=htmlspecialchars(strip_tags($this->Credit_Year)); 
        $this->Status=htmlspecialchars(strip_tags($this->Status)); 
        // bind values 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Date_Released", $this->Date_Released); 
        $stmt->bindParam(":Date_From", $this->Date_From); 
        $stmt->bindParam(":Date_To", $this->Date_To); 
        $stmt->bindParam(":Total_Amount", $this->Total_Amount); 
        $stmt->bindParam(":Credit_Year", $this->Credit_Year); 
        $stmt->bindParam(":Status", $this->Status); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_thirteenth_month 
            SET 
                Employee_ID=:Employee_ID,
                Date_Released=:Date_Released,
                Date_From=:Date_From,
                Date_To=:Date_To,
                Total_Amount=:Total_Amount,
                Credit_Year=:Credit_Year,
                Status=:Status 
            WHERE 
                id = :id"; 
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // sanitize 
        $this->Employee_ID=htmlspecialchars(strip_tags($this->Employee_ID));
        $this->Date_Released=htmlspecialchars(strip_tags($this->Date_Released));
        $this->Date_From=htmlspecialchars(strip_tags($this->Date_From));
        $this->Date_To=htmlspecialchars(strip_tags($this->Date_To));
        $this->Total_Amount=htmlspecialchars(strip_tags($this->Total_Amount));
        $this->Credit_Year=htmlspecialchars(strip_tags($this->Credit_Year));
        $this->Status=htmlspecialchars(strip_tags($this->Status));
        $this->id=htmlspecialchars(strip_tags($this->id)); 
        // bind new values 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Date_Released", $this->Date_Released); 
        $stmt->bindParam(":Date_From", $this->Date_From); 
        $stmt->bindParam(":Date_To", $this->Date_To); 
        $stmt->bindParam(":Total_Amount", $this->Total_Amount); 
        $stmt->bindParam(":Credit_Year", $this->Credit_Year); 
        $stmt->bindParam(":Status", $this->Status); 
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
        $query = "DELETE FROM tbl_thirteenth_month WHERE id = ?"; 
         
        // prepare query 
        $stmt = $this->conn->prepare($query); 
         
        // sanitize 
        $this->id=htmlspecialchars(strip_tags($this->id)); 
         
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
        $query = "SELECT * FROM tbl_thirteenth_month ORDER BY id DESC LIMIT ?, ?"; 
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

    // count total rows 
    public function count(){ 
        $query = "SELECT COUNT(*) as total_rows FROM tbl_thirteenth_month"; 
         
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
         
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query 
        $query = "SELECT * FROM tbl_thirteenth_month
            WHERE Employee_ID LIKE ? OR Credit_Year LIKE ? OR Status LIKE ? OR id LIKE ?
            ORDER BY id DESC"; 
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // sanitize 
        $keywords=htmlspecialchars(strip_tags($keywords)); 
        $keywords = "%{$keywords}%"; 
        // bind 
        $stmt->bindParam(1, $keywords); 
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords); 
        $stmt->bindParam(4, $keywords); 
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>
