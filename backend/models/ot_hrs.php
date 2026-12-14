<?php
class Ot_hrs {
    // database connection and table name
    private $conn;
    
    // object properties matching tbl_ot_hrs fields
    public $id;
    public $num;

    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // read all ot hours records
    function readall() {
        $query = "SELECT * FROM tbl_ot_hrs ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read single record
    function readOne() {
        $query = "SELECT * FROM tbl_ot_hrs WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->num = $row['num'];
        }
    }

    // create ot hours record
    function create() {
        $query = "INSERT INTO tbl_ot_hrs SET  
            num = :num";
            
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->num = htmlspecialchars(strip_tags($this->num));

        // bind values
        $stmt->bindParam(":num", $this->num);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // update ot hours record
    function update() {
        $query = "UPDATE tbl_ot_hrs
            SET
                num = :num
            WHERE
                id = :id";
                
        $stmt = $this->conn->prepare($query);

        // sanitize inputs
        $this->num = htmlspecialchars(strip_tags($this->num));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind new values
        $stmt->bindParam(":num", $this->num);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // delete ot hours record
    function delete() {
        $query = "DELETE FROM tbl_ot_hrs WHERE id = ?";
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
        $query = "SELECT * FROM tbl_ot_hrs ORDER BY id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // count total records
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM tbl_ot_hrs";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total_rows'];
    }

    // search records
    function search($keywords) {
        $query = "SELECT * FROM tbl_ot_hrs
            WHERE id LIKE ? 
               OR num LIKE ?
            ORDER BY id DESC";
            
        $stmt = $this->conn->prepare($query);
        
        // sanitize keywords
        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";
        
        // bind parameters
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        
        $stmt->execute();
        return $stmt;
    }
}
?>