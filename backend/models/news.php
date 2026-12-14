<?php
class News {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_news fields
    public $id;
    public $News_ID;
    public $News_Title;
    public $News_Date;
    public $News_Description;
    public $Date_Posted;
    public $News_Photo;
    public $News_Photo_2;
    public $News_Photo_3;
    public $News_Photo_4;
    public $Status;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all news records
    function readall() {
        $query = "SELECT * FROM tbl_news ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_news WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->News_ID = $row['News_ID'];
            $this->News_Title = $row['News_Title'];
            $this->News_Date = $row['News_Date'];
            $this->News_Description = $row['News_Description'];
            $this->Date_Posted = $row['Date_Posted'];
            $this->News_Photo = $row['News_Photo'];
            $this->News_Photo_2 = $row['News_Photo_2'];
            $this->News_Photo_3 = $row['News_Photo_3'];
            $this->News_Photo_4 = $row['News_Photo_4'];
            $this->Status = $row['Status'];
        }
    }

    // create news record
    function create() {
        $query = "INSERT INTO tbl_news SET
            News_ID = :News_ID,  
            News_Title = :News_Title,
            News_Date = :News_Date,
            News_Description = :News_Description,
            Date_Posted = :Date_Posted,
            News_Photo = :News_Photo,
            News_Photo_2 = :News_Photo_2,
            News_Photo_3 = :News_Photo_3,
            News_Photo_4 = :News_Photo_4,
            Status = :Status";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->News_ID = htmlspecialchars(strip_tags($this->News_ID));
        $this->News_Title = htmlspecialchars(strip_tags($this->News_Title));
        $this->News_Date = htmlspecialchars(strip_tags($this->News_Date));
        $this->News_Description = htmlspecialchars(strip_tags($this->News_Description));
        $this->Date_Posted = htmlspecialchars(strip_tags($this->Date_Posted));
        $this->News_Photo = htmlspecialchars(strip_tags($this->News_Photo));
        $this->News_Photo_2 = htmlspecialchars(strip_tags($this->News_Photo_2));
        $this->News_Photo_3 = htmlspecialchars(strip_tags($this->News_Photo_3));
        $this->News_Photo_4 = htmlspecialchars(strip_tags($this->News_Photo_4));
        $this->Status = htmlspecialchars(strip_tags($this->Status));

        // bind values
        $stmt->bindParam(":News_ID", $this->News_ID);
        $stmt->bindParam(":News_Title", $this->News_Title);
        $stmt->bindParam(":News_Date", $this->News_Date);
        $stmt->bindParam(":News_Description", $this->News_Description);
        $stmt->bindParam(":Date_Posted", $this->Date_Posted);
        $stmt->bindParam(":News_Photo", $this->News_Photo);
        $stmt->bindParam(":News_Photo_2", $this->News_Photo_2);
        $stmt->bindParam(":News_Photo_3", $this->News_Photo_3);
        $stmt->bindParam(":News_Photo_4", $this->News_Photo_4);
        $stmt->bindParam(":Status", $this->Status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update news record
    function update() {
        $query = "UPDATE tbl_news
            SET
                News_ID = :News_ID,
                News_Title = :News_Title,
                News_Date = :News_Date,
                News_Description = :News_Description,
                Date_Posted = :Date_Posted,
                News_Photo = :News_Photo,
                News_Photo_2 = :News_Photo_2,
                News_Photo_3 = :News_Photo_3,
                News_Photo_4 = :News_Photo_4,
                Status = :Status
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->News_ID = htmlspecialchars(strip_tags($this->News_ID));
        $this->News_Title = htmlspecialchars(strip_tags($this->News_Title));
        $this->News_Date = htmlspecialchars(strip_tags($this->News_Date));
        $this->News_Description = htmlspecialchars(strip_tags($this->News_Description));
        $this->Date_Posted = htmlspecialchars(strip_tags($this->Date_Posted));
        $this->News_Photo = htmlspecialchars(strip_tags($this->News_Photo));
        $this->News_Photo_2 = htmlspecialchars(strip_tags($this->News_Photo_2));
        $this->News_Photo_3 = htmlspecialchars(strip_tags($this->News_Photo_3));
        $this->News_Photo_4 = htmlspecialchars(strip_tags($this->News_Photo_4));
        $this->Status = htmlspecialchars(strip_tags($this->Status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":News_ID", $this->News_ID);
        $stmt->bindParam(":News_Title", $this->News_Title);
        $stmt->bindParam(":News_Date", $this->News_Date);
        $stmt->bindParam(":News_Description", $this->News_Description);
        $stmt->bindParam(":Date_Posted", $this->Date_Posted);
        $stmt->bindParam(":News_Photo", $this->News_Photo);
        $stmt->bindParam(":News_Photo_2", $this->News_Photo_2);
        $stmt->bindParam(":News_Photo_3", $this->News_Photo_3);
        $stmt->bindParam(":News_Photo_4", $this->News_Photo_4);
        $stmt->bindParam(":Status", $this->Status);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete news record
    function delete() {
        $query = "DELETE FROM tbl_news WHERE id = ?";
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
        $query = "SELECT * FROM tbl_news ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_news";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_news
            WHERE News_ID LIKE ? 
               OR News_Title LIKE ? 
               OR News_Description LIKE ? 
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