<?php 
class Tax_semi { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_tax_semi fields[cite: 3]
    public $id; 
    public $Tax_ID; 
    public $Salary_From; 
    public $Salary_To; 
    public $Tax_Rate; 
    public $Fix_Tax; 
    public $Status; 
    public $Remarks; 
    public $Created_By; 
    public $Date_Created; 
    public $Modified_By; 
    public $Date_Modified; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read tax semi list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_tax_semi ORDER BY id ASC"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // execute query 
        $stmt->execute(); 
        
        return $stmt; 
    } 

    // used when filling up the update form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_tax_semi WHERE id = ?"; 
        
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties[cite: 3]
        $this->id = $row['id']; 
        $this->Tax_ID = $row['Tax_ID']; 
        $this->Salary_From = $row['Salary_From']; 
        $this->Salary_To = $row['Salary_To']; 
        $this->Tax_Rate = $row['Tax_Rate']; 
        $this->Fix_Tax = $row['Fix_Tax']; 
        $this->Status = $row['Status']; 
        $this->Remarks = $row['Remarks']; 
        $this->Created_By = $row['Created_By']; 
        $this->Date_Created = $row['Date_Created']; 
        $this->Modified_By = $row['Modified_By']; 
        $this->Date_Modified = $row['Date_Modified']; 
    } 

    // create record 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_tax_semi SET
            Tax_ID = :Tax_ID,  
            Salary_From = :Salary_From, 
            Salary_To = :Salary_To, 
            Tax_Rate = :Tax_Rate, 
            Fix_Tax = :Fix_Tax, 
            Status = :Status, 
            Remarks = :Remarks, 
            Created_By = :Created_By, 
            Date_Created = :Date_Created, 
            Modified_By = :Modified_By, 
            Date_Modified = :Date_Modified"; 
            
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Tax_ID = htmlspecialchars(strip_tags($this->Tax_ID)); 
        $this->Salary_From = htmlspecialchars(strip_tags($this->Salary_From)); 
        $this->Salary_To = htmlspecialchars(strip_tags($this->Salary_To)); 
        $this->Tax_Rate = htmlspecialchars(strip_tags($this->Tax_Rate)); 
        $this->Fix_Tax = htmlspecialchars(strip_tags($this->Fix_Tax)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks)); 
        $this->Created_By = htmlspecialchars(strip_tags($this->Created_By)); 
        $this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created)); 
        $this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By)); 
        $this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified)); 

        // bind values 
        $stmt->bindParam(":Tax_ID", $this->Tax_ID); 
        $stmt->bindParam(":Salary_From", $this->Salary_From); 
        $stmt->bindParam(":Salary_To", $this->Salary_To); 
        $stmt->bindParam(":Tax_Rate", $this->Tax_Rate); 
        $stmt->bindParam(":Fix_Tax", $this->Fix_Tax); 
        $stmt->bindParam(":Status", $this->Status); 
        $stmt->bindParam(":Remarks", $this->Remarks); 
        $stmt->bindParam(":Created_By", $this->Created_By); 
        $stmt->bindParam(":Date_Created", $this->Date_Created); 
        $stmt->bindParam(":Modified_By", $this->Modified_By); 
        $stmt->bindParam(":Date_Modified", $this->Date_Modified); 

        // execute query 
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        // update query 
        $query = "UPDATE tbl_tax_semi 
            SET 
            Tax_ID = :Tax_ID,
            Salary_From = :Salary_From, 
            Salary_To = :Salary_To, 
            Tax_Rate = :Tax_Rate, 
            Fix_Tax = :Fix_Tax, 
            Status = :Status, 
            Remarks = :Remarks, 
            Created_By = :Created_By, 
            Date_Created = :Date_Created, 
            Modified_By = :Modified_By, 
            Date_Modified = :Date_Modified 
            WHERE 
            id = :id"; 
            
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        
        // sanitize 
        $this->Tax_ID = htmlspecialchars(strip_tags($this->Tax_ID)); 
        $this->Salary_From = htmlspecialchars(strip_tags($this->Salary_From)); 
        $this->Salary_To = htmlspecialchars(strip_tags($this->Salary_To)); 
        $this->Tax_Rate = htmlspecialchars(strip_tags($this->Tax_Rate)); 
        $this->Fix_Tax = htmlspecialchars(strip_tags($this->Fix_Tax)); 
        $this->Status = htmlspecialchars(strip_tags($this->Status)); 
        $this->Remarks = htmlspecialchars(strip_tags($this->Remarks)); 
        $this->Created_By = htmlspecialchars(strip_tags($this->Created_By)); 
        $this->Date_Created = htmlspecialchars(strip_tags($this->Date_Created)); 
        $this->Modified_By = htmlspecialchars(strip_tags($this->Modified_By)); 
        $this->Date_Modified = htmlspecialchars(strip_tags($this->Date_Modified)); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 

        // bind new values 
        $stmt->bindParam(":Tax_ID", $this->Tax_ID); 
        $stmt->bindParam(":Salary_From", $this->Salary_From); 
        $stmt->bindParam(":Salary_To", $this->Salary_To); 
        $stmt->bindParam(":Tax_Rate", $this->Tax_Rate); 
        $stmt->bindParam(":Fix_Tax", $this->Fix_Tax); 
        $stmt->bindParam(":Status", $this->Status); 
        $stmt->bindParam(":Remarks", $this->Remarks); 
        $stmt->bindParam(":Created_By", $this->Created_By); 
        $stmt->bindParam(":Date_Created", $this->Date_Created); 
        $stmt->bindParam(":Modified_By", $this->Modified_By); 
        $stmt->bindParam(":Date_Modified", $this->Date_Modified); 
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
        $query = "DELETE FROM tbl_tax_semi WHERE id = ?"; 
        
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
        $query = "SELECT * FROM tbl_tax_semi ORDER BY id DESC LIMIT ?, ?"; 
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
        $query = "SELECT COUNT(*) as total_rows FROM tbl_tax_semi"; 
        
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        // select all query matching schema text fields[cite: 3]
        $query = "SELECT * FROM tbl_tax_semi
            WHERE Tax_ID LIKE ? OR Status LIKE ? OR Remarks LIKE ? OR Created_By LIKE ? OR Modified_By LIKE ? OR id LIKE ?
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
        
        // execute query 
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>