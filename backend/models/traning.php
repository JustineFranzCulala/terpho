<?php 
class Training{  
    // database connection and table name 
    private $conn; 
     
    // object properties 
    public $id; 
    public $Training_ID; 
    public $Training_Name; 
    public $Training_Desc; 
    public $Training_Duration; 
    public $Department_ID; 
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

    // read training list 
    function readall(){ 
        // select all query 
        $query = "SELECT * FROM tbl_training ORDER BY id ASC"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
         
        // execute query 
        $stmt->execute(); 
         
        return $stmt; 
    } 

    // used when filling up the update training form 
    function readOne(){  
        // query to read single record 
        $query = "SELECT * FROM tbl_training WHERE id = ?"; 
         
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // bind id of training to be updated 
        $stmt->bindParam(1, $this->id); 
        // execute query 
        $stmt->execute(); 
        // get retrieved row 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        // set values to object properties 
        if($row) {
            $this->id = $row['id']; 
            $this->Training_ID = $row['Training_ID']; 
            $this->Training_Name = $row['Training_Name']; 
            $this->Training_Desc = $row['Training_Desc']; 
            $this->Training_Duration = $row['Training_Duration']; 
            $this->Department_ID = $row['Department_ID']; 
            $this->Status = $row['Status']; 
            $this->Remarks = $row['Remarks']; 
            $this->Created_By = $row['Created_By']; 
            $this->Date_Created = $row['Date_Created']; 
            $this->Modified_By = $row['Modified_By']; 
            $this->Date_Modified = $row['Date_Modified']; 
        }
    } 

    // create training 
    function create(){ 
        // query to insert record 
        $query = "INSERT INTO tbl_training SET
            Training_ID=:Training_ID,  
            Training_Name=:Training_Name, 
            Training_Desc=:Training_Desc, 
            Training_Duration=:Training_Duration, 
            Department_ID=:Department_ID, 
            Status=:Status, 
            Remarks=:Remarks, 
            Created_By=:Created_By, 
            Date_Created=:Date_Created, 
            Modified_By=:Modified_By, 
            Date_Modified=:Date_Modified"; 
        // prepare query 
        $stmt = $this->conn->prepare($query); 
        // sanitize
        $this->Training_ID=htmlspecialchars(strip_tags($this->Training_ID)); 
        $this->Training_Name=htmlspecialchars(strip_tags($this->Training_Name)); 
        $this->Training_Desc=htmlspecialchars(strip_tags($this->Training_Desc)); 
        $this->Training_Duration=htmlspecialchars(strip_tags($this->Training_Duration)); 
        $this->Department_ID=htmlspecialchars(strip_tags($this->Department_ID)); 
        $this->Status=htmlspecialchars(strip_tags($this->Status)); 
        $this->Remarks=htmlspecialchars(strip_tags($this->Remarks)); 
        $this->Created_By=htmlspecialchars(strip_tags($this->Created_By)); 
        $this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created)); 
        $this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By)); 
        $this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified)); 
        // bind values 
        $stmt->bindParam(":Training_ID", $this->Training_ID); 
        $stmt->bindParam(":Training_Name", $this->Training_Name); 
        $stmt->bindParam(":Training_Desc", $this->Training_Desc); 
        $stmt->bindParam(":Training_Duration", $this->Training_Duration); 
        $stmt->bindParam(":Department_ID", $this->Department_ID); 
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

    // update the training 
    function update(){  
        // update query 
        $query = "UPDATE tbl_training
            SET 
                Training_ID=:Training_ID,
                Training_Name=:Training_Name,
                Training_Desc=:Training_Desc,
                Training_Duration=:Training_Duration,
                Department_ID=:Department_ID,
                Status=:Status,
                Remarks=:Remarks,
                Created_By=:Created_By,
                Date_Created=:Date_Created,
                Modified_By=:Modified_By,
                Date_Modified=:Date_Modified 
            WHERE 
                id = :id"; 
        // prepare query statement 
        $stmt = $this->conn->prepare($query); 
        // sanitize 
        $this->Training_ID=htmlspecialchars(strip_tags($this->Training_ID));
        $this->Training_Name=htmlspecialchars(strip_tags($this->Training_Name));
        $this->Training_Desc=htmlspecialchars(strip_tags($this->Training_Desc));
        $this->Training_Duration=htmlspecialchars(strip_tags($this->Training_Duration));
        $this->Department_ID=htmlspecialchars(strip_tags($this->Department_ID));
        $this->Status=htmlspecialchars(strip_tags($this->Status));
        $this->Remarks=htmlspecialchars(strip_tags($this->Remarks));
        $this->Created_By=htmlspecialchars(strip_tags($this->Created_By));
        $this->Date_Created=htmlspecialchars(strip_tags($this->Date_Created));
        $this->Modified_By=htmlspecialchars(strip_tags($this->Modified_By));
        $this->Date_Modified=htmlspecialchars(strip_tags($this->Date_Modified));
        $this->id=htmlspecialchars(strip_tags($this->id)); 
        // bind new values 
        $stmt->bindParam(":Training_ID", $this->Training_ID); 
        $stmt->bindParam(":Training_Name", $this->Training_Name); 
        $stmt->bindParam(":Training_Desc", $this->Training_Desc); 
        $stmt->bindParam(":Training_Duration", $this->Training_Duration); 
        $stmt->bindParam(":Department_ID", $this->Department_ID); 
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

    // delete the training 
    function delete(){  
        // delete query 
        $query = "DELETE FROM tbl_training WHERE id = ?"; 
         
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

    // read trainings with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        // select query 
        $query = "SELECT * FROM tbl_training ORDER BY id DESC LIMIT ?, ?"; 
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

    // used for paging trainings 
    public function count(){ 
        $query = "SELECT COUNT(*) as total_rows FROM tbl_training"; 
         
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
         
        return $row['total_rows']; 
    } 

    // search trainings 
    function search($keywords){  
        // select all query 
        $query = "SELECT * FROM tbl_training
            WHERE Training_Name LIKE ? OR Training_Desc LIKE ? OR Remarks LIKE ? OR id LIKE ?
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