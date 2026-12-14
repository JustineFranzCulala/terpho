<?php 
class Payslip { 
    // database connection and table name 
    private $conn; 
    
    // object properties matching tbl_payslip fields[cite: 15, 16]
    public $id; 
    public $Employee_ID; 
    public $Payroll_ID; 
    public $Monthly_Pay; 
    public $Total_Late; 
    public $Total_UT; 
    public $Total_Absent; 
    public $Total_Tardiness; 
    public $Total_OT; 
    public $Total_OT_Rest_Pay; 
    public $Total_OT_Pay; 
    public $Total_Holiday_Pay; 
    public $Total_Add_Adjustment; 
    public $Total_Less_Adjustment; 
    public $Christmas_Bonus; 
    public $Performance_Bonus; 
    public $Rice_Subsidy; 
    public $Clothing_Allowance; 
    public $Laundry_Allowance; 
    public $Medical_Allowance; 
    public $Gross_Benefits; 
    public $Total_Non_Tax_De_Minimis; 
    public $Basic_Pay_Monthly; 
    public $Basic_Pay_Semi; 
    public $SSS_Premium; 
    public $SSS_Employer; 
    public $PhilHealth_Premium; 
    public $PhilHealth_Employer; 
    public $Pagibig_Premium; 
    public $Pagibig_Employer; 
    public $Total_Contribution; 
    public $Thirteenth_Month_Pay; 
    public $Excess_De_Minimis; 
    public $Total_13th_Other_Benefits; 
    public $Non_Taxable_13th_Other_Benefits; 
    public $Taxable_13th_Other_Benefits; 
    public $Total_Wage; 
    public $Gross_Compensation; 
    public $Total_Non_Tax_Compens; 
    public $Total_Tax_Compensation; 
    public $Income_Other_Mwe; 
    public $Net_Tax_Compensation; 
    public $SSS_Loan; 
    public $Pagibig_Loan; 
    public $Withholding_Tax; 
    public $Net_Pay; 

    // constructor with $db as database connection 
    public function __construct($db){ 
        $this->conn = $db; 
    } 

    // read all payslip records 
    function readall(){ 
        $query = "SELECT * FROM tbl_payslip ORDER BY id ASC"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        return $stmt; 
    } 

    // read single record 
    function readOne(){  
        $query = "SELECT * FROM tbl_payslip WHERE id = ?"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(1, $this->id); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        
        // set values to object properties[cite: 15, 16]
        $this->id = $row['id']; 
        $this->Employee_ID = $row['Employee_ID']; 
        $this->Payroll_ID = $row['Payroll_ID']; 
        $this->Monthly_Pay = $row['Monthly_Pay']; 
        $this->Total_Late = $row['Total_Late']; 
        $this->Total_UT = $row['Total_UT']; 
        $this->Total_Absent = $row['Total_Absent']; 
        $this->Total_Tardiness = $row['Total_Tardiness']; 
        $this->Total_OT = $row['Total_OT']; 
        $this->Total_OT_Rest_Pay = $row['Total_OT_Rest_Pay']; 
        $this->Total_OT_Pay = $row['Total_OT_Pay']; 
        $this->Total_Holiday_Pay = $row['Total_Holiday_Pay']; 
        $this->Total_Add_Adjustment = $row['Total_Add_Adjustment']; 
        $this->Total_Less_Adjustment = $row['Total_Less_Adjustment']; 
        $this->Christmas_Bonus = $row['Christmas_Bonus']; 
        $this->Performance_Bonus = $row['Performance_Bonus']; 
        $this->Rice_Subsidy = $row['Rice_Subsidy']; 
        $this->Clothing_Allowance = $row['Clothing_Allowance']; 
        $this->Laundry_Allowance = $row['Laundry_Allowance']; 
        $this->Medical_Allowance = $row['Medical_Allowance']; 
        $this->Gross_Benefits = $row['Gross_Benefits']; 
        $this->Total_Non_Tax_De_Minimis = $row['Total_Non_Tax_De_Minimis']; 
        $this->Basic_Pay_Monthly = $row['Basic_Pay_Monthly']; 
        $this->Basic_Pay_Semi = $row['Basic_Pay_Semi']; 
        $this->SSS_Premium = $row['SSS_Premium']; 
        $this->SSS_Employer = $row['SSS_Employer']; 
        $this->PhilHealth_Premium = $row['PhilHealth_Premium']; 
        $this->PhilHealth_Employer = $row['PhilHealth_Employer']; 
        $this->Pagibig_Premium = $row['Pagibig_Premium']; 
        $this->Pagibig_Employer = $row['Pagibig_Employer']; 
        $this->Total_Contribution = $row['Total_Contribution']; 
        $this->Thirteenth_Month_Pay = $row['Thirteenth_Month_Pay']; 
        $this->Excess_De_Minimis = $row['Excess_De_Minimis']; 
        $this->Total_13th_Other_Benefits = $row['Total_13th_Other_Benefits']; 
        $this->Non_Taxable_13th_Other_Benefits = $row['Non_Taxable_13th_Other_Benefits']; 
        $this->Taxable_13th_Other_Benefits = $row['Taxable_13th_Other_Benefits']; 
        $this->Total_Wage = $row['Total_Wage']; 
        $this->Gross_Compensation = $row['Gross_Compensation']; 
        $this->Total_Non_Tax_Compens = $row['Total_Non_Tax_Compens']; 
        $this->Total_Tax_Compensation = $row['Total_Tax_Compensation']; 
        $this->Income_Other_Mwe = $row['Income_Other_Mwe']; 
        $this->Net_Tax_Compensation = $row['Net_Tax_Compensation']; 
        $this->SSS_Loan = $row['SSS_Loan']; 
        $this->Pagibig_Loan = $row['Pagibig_Loan']; 
        $this->Withholding_Tax = $row['Withholding_Tax']; 
        $this->Net_Pay = $row['Net_Pay']; 
    } 

    // create record 
    function create(){ 
        $query = "INSERT INTO tbl_payslip SET
            Employee_ID = :Employee_ID,  
            Payroll_ID = :Payroll_ID, 
            Monthly_Pay = :Monthly_Pay, 
            Total_Late = :Total_Late, 
            Total_UT = :Total_UT, 
            Total_Absent = :Total_Absent, 
            Total_Tardiness = :Total_Tardiness, 
            Total_OT = :Total_OT, 
            Total_OT_Rest_Pay = :Total_OT_Rest_Pay, 
            Total_OT_Pay = :Total_OT_Pay, 
            Total_Holiday_Pay = :Total_Holiday_Pay, 
            Total_Add_Adjustment = :Total_Add_Adjustment, 
            Total_Less_Adjustment = :Total_Less_Adjustment, 
            Christmas_Bonus = :Christmas_Bonus, 
            Performance_Bonus = :Performance_Bonus, 
            Rice_Subsidy = :Rice_Subsidy, 
            Clothing_Allowance = :Clothing_Allowance, 
            Laundry_Allowance = :Laundry_Allowance, 
            Medical_Allowance = :Medical_Allowance, 
            Gross_Benefits = :Gross_Benefits, 
            Total_Non_Tax_De_Minimis = :Total_Non_Tax_De_Minimis, 
            Basic_Pay_Monthly = :Basic_Pay_Monthly, 
            Basic_Pay_Semi = :Basic_Pay_Semi, 
            SSS_Premium = :SSS_Premium, 
            SSS_Employer = :SSS_Employer, 
            PhilHealth_Premium = :PhilHealth_Premium, 
            PhilHealth_Employer = :PhilHealth_Employer, 
            Pagibig_Premium = :Pagibig_Premium, 
            Pagibig_Employer = :Pagibig_Employer, 
            Total_Contribution = :Total_Contribution, 
            Thirteenth_Month_Pay = :Thirteenth_Month_Pay, 
            Excess_De_Minimis = :Excess_De_Minimis, 
            Total_13th_Other_Benefits = :Total_13th_Other_Benefits, 
            Non_Taxable_13th_Other_Benefits = :Non_Taxable_13th_Other_Benefits, 
            Taxable_13th_Other_Benefits = :Taxable_13th_Other_Benefits, 
            Total_Wage = :Total_Wage, 
            Gross_Compensation = :Gross_Compensation, 
            Total_Non_Tax_Compens = :Total_Non_Tax_Compens, 
            Total_Tax_Compensation = :Total_Tax_Compensation, 
            Income_Other_Mwe = :Income_Other_Mwe, 
            Net_Tax_Compensation = :Net_Tax_Compensation, 
            SSS_Loan = :SSS_Loan, 
            Pagibig_Loan = :Pagibig_Loan, 
            Withholding_Tax = :Withholding_Tax, 
            Net_Pay = :Net_Pay"; 
            
        $stmt = $this->conn->prepare($query); 
        
        // bind values 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Payroll_ID", $this->Payroll_ID); 
        $stmt->bindParam(":Monthly_Pay", $this->Monthly_Pay); 
        $stmt->bindParam(":Total_Late", $this->Total_Late); 
        $stmt->bindParam(":Total_UT", $this->Total_UT); 
        $stmt->bindParam(":Total_Absent", $this->Total_Absent); 
        $stmt->bindParam(":Total_Tardiness", $this->Total_Tardiness); 
        $stmt->bindParam(":Total_OT", $this->Total_OT); 
        $stmt->bindParam(":Total_OT_Rest_Pay", $this->Total_OT_Rest_Pay); 
        $stmt->bindParam(":Total_OT_Pay", $this->Total_OT_Pay); 
        $stmt->bindParam(":Total_Holiday_Pay", $this->Total_Holiday_Pay); 
        $stmt->bindParam(":Total_Add_Adjustment", $this->Total_Add_Adjustment); 
        $stmt->bindParam(":Total_Less_Adjustment", $this->Total_Less_Adjustment); 
        $stmt->bindParam(":Christmas_Bonus", $this->Christmas_Bonus); 
        $stmt->bindParam(":Performance_Bonus", $this->Performance_Bonus); 
        $stmt->bindParam(":Rice_Subsidy", $this->Rice_Subsidy); 
        $stmt->bindParam(":Clothing_Allowance", $this->Clothing_Allowance); 
        $stmt->bindParam(":Laundry_Allowance", $this->Laundry_Allowance); 
        $stmt->bindParam(":Medical_Allowance", $this->Medical_Allowance); 
        $stmt->bindParam(":Gross_Benefits", $this->Gross_Benefits); 
        $stmt->bindParam(":Total_Non_Tax_De_Minimis", $this->Total_Non_Tax_De_Minimis); 
        $stmt->bindParam(":Basic_Pay_Monthly", $this->Basic_Pay_Monthly); 
        $stmt->bindParam(":Basic_Pay_Semi", $this->Basic_Pay_Semi); 
        $stmt->bindParam(":SSS_Premium", $this->SSS_Premium); 
        $stmt->bindParam(":SSS_Employer", $this->SSS_Employer); 
        $stmt->bindParam(":PhilHealth_Premium", $this->PhilHealth_Premium); 
        $stmt->bindParam(":PhilHealth_Employer", $this->PhilHealth_Employer); 
        $stmt->bindParam(":Pagibig_Premium", $this->Pagibig_Premium); 
        $stmt->bindParam(":Pagibig_Employer", $this->Pagibig_Employer); 
        $stmt->bindParam(":Total_Contribution", $this->Total_Contribution); 
        $stmt->bindParam(":Thirteenth_Month_Pay", $this->Thirteenth_Month_Pay); 
        $stmt->bindParam(":Excess_De_Minimis", $this->Excess_De_Minimis); 
        $stmt->bindParam(":Total_13th_Other_Benefits", $this->Total_13th_Other_Benefits); 
        $stmt->bindParam(":Non_Taxable_13th_Other_Benefits", $this->Non_Taxable_13th_Other_Benefits); 
        $stmt->bindParam(":Taxable_13th_Other_Benefits", $this->Taxable_13th_Other_Benefits); 
        $stmt->bindParam(":Total_Wage", $this->Total_Wage); 
        $stmt->bindParam(":Gross_Compensation", $this->Gross_Compensation); 
        $stmt->bindParam(":Total_Non_Tax_Compens", $this->Total_Non_Tax_Compens); 
        $stmt->bindParam(":Total_Tax_Compensation", $this->Total_Tax_Compensation); 
        $stmt->bindParam(":Income_Other_Mwe", $this->Income_Other_Mwe); 
        $stmt->bindParam(":Net_Tax_Compensation", $this->Net_Tax_Compensation); 
        $stmt->bindParam(":SSS_Loan", $this->SSS_Loan); 
        $stmt->bindParam(":Pagibig_Loan", $this->Pagibig_Loan); 
        $stmt->bindParam(":Withholding_Tax", $this->Withholding_Tax); 
        $stmt->bindParam(":Net_Pay", $this->Net_Pay); 

        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // update record 
    function update(){  
        $query = "UPDATE tbl_payslip 
            SET 
            Employee_ID = :Employee_ID,
            Payroll_ID = :Payroll_ID, 
            Monthly_Pay = :Monthly_Pay, 
            Total_Late = :Total_Late, 
            Total_UT = :Total_UT, 
            Total_Absent = :Total_Absent, 
            Total_Tardiness = :Total_Tardiness, 
            Total_OT = :Total_OT, 
            Total_OT_Rest_Pay = :Total_OT_Rest_Pay, 
            Total_OT_Pay = :Total_OT_Pay, 
            Total_Holiday_Pay = :Total_Holiday_Pay, 
            Total_Add_Adjustment = :Total_Add_Adjustment, 
            Total_Less_Adjustment = :Total_Less_Adjustment, 
            Christmas_Bonus = :Christmas_Bonus, 
            Performance_Bonus = :Performance_Bonus, 
            Rice_Subsidy = :Rice_Subsidy, 
            Clothing_Allowance = :Clothing_Allowance, 
            Laundry_Allowance = :Laundry_Allowance, 
            Medical_Allowance = :Medical_Allowance, 
            Gross_Benefits = :Gross_Benefits, 
            Total_Non_Tax_De_Minimis = :Total_Non_Tax_De_Minimis, 
            Basic_Pay_Monthly = :Basic_Pay_Monthly, 
            Basic_Pay_Semi = :Basic_Pay_Semi, 
            SSS_Premium = :SSS_Premium, 
            SSS_Employer = :SSS_Employer, 
            PhilHealth_Premium = :PhilHealth_Premium, 
            PhilHealth_Employer = :PhilHealth_Employer, 
            Pagibig_Premium = :Pagibig_Premium, 
            Pagibig_Employer = :Pagibig_Employer, 
            Total_Contribution = :Total_Contribution, 
            Thirteenth_Month_Pay = :Thirteenth_Month_Pay, 
            Excess_De_Minimis = :Excess_De_Minimis, 
            Total_13th_Other_Benefits = :Total_13th_Other_Benefits, 
            Non_Taxable_13th_Other_Benefits = :Non_Taxable_13th_Other_Benefits, 
            Taxable_13th_Other_Benefits = :Taxable_13th_Other_Benefits, 
            Total_Wage = :Total_Wage, 
            Gross_Compensation = :Gross_Compensation, 
            Total_Non_Tax_Compens = :Total_Non_Tax_Compens, 
            Total_Tax_Compensation = :Total_Tax_Compensation, 
            Income_Other_Mwe = :Income_Other_Mwe, 
            Net_Tax_Compensation = :Net_Tax_Compensation, 
            SSS_Loan = :SSS_Loan, 
            Pagibig_Loan = :Pagibig_Loan, 
            Withholding_Tax = :Withholding_Tax, 
            Net_Pay = :Net_Pay
            WHERE 
            id = :id"; 
            
        $stmt = $this->conn->prepare($query); 
        
        // bind values 
        $stmt->bindParam(":Employee_ID", $this->Employee_ID); 
        $stmt->bindParam(":Payroll_ID", $this->Payroll_ID); 
        $stmt->bindParam(":Monthly_Pay", $this->Monthly_Pay); 
        $stmt->bindParam(":Total_Late", $this->Total_Late); 
        $stmt->bindParam(":Total_UT", $this->Total_UT); 
        $stmt->bindParam(":Total_Absent", $this->Total_Absent); 
        $stmt->bindParam(":Total_Tardiness", $this->Total_Tardiness); 
        $stmt->bindParam(":Total_OT", $this->Total_OT); 
        $stmt->bindParam(":Total_OT_Rest_Pay", $this->Total_OT_Rest_Pay); 
        $stmt->bindParam(":Total_OT_Pay", $this->Total_OT_Pay); 
        $stmt->bindParam(":Total_Holiday_Pay", $this->Total_Holiday_Pay); 
        $stmt->bindParam(":Total_Add_Adjustment", $this->Total_Add_Adjustment); 
        $stmt->bindParam(":Total_Less_Adjustment", $this->Total_Less_Adjustment); 
        $stmt->bindParam(":Christmas_Bonus", $this->Christmas_Bonus); 
        $stmt->bindParam(":Performance_Bonus", $this->Performance_Bonus); 
        $stmt->bindParam(":Rice_Subsidy", $this->Rice_Subsidy); 
        $stmt->bindParam(":Clothing_Allowance", $this->Clothing_Allowance); 
        $stmt->bindParam(":Laundry_Allowance", $this->Laundry_Allowance); 
        $stmt->bindParam(":Medical_Allowance", $this->Medical_Allowance); 
        $stmt->bindParam(":Gross_Benefits", $this->Gross_Benefits); 
        $stmt->bindParam(":Total_Non_Tax_De_Minimis", $this->Total_Non_Tax_De_Minimis); 
        $stmt->bindParam(":Basic_Pay_Monthly", $this->Basic_Pay_Monthly); 
        $stmt->bindParam(":Basic_Pay_Semi", $this->Basic_Pay_Semi); 
        $stmt->bindParam(":SSS_Premium", $this->SSS_Premium); 
        $stmt->bindParam(":SSS_Employer", $this->SSS_Employer); 
        $stmt->bindParam(":PhilHealth_Premium", $this->PhilHealth_Premium); 
        $stmt->bindParam(":PhilHealth_Employer", $this->PhilHealth_Employer); 
        $stmt->bindParam(":Pagibig_Premium", $this->Pagibig_Premium); 
        $stmt->bindParam(":Pagibig_Employer", $this->Pagibig_Employer); 
        $stmt->bindParam(":Total_Contribution", $this->Total_Contribution); 
        $stmt->bindParam(":Thirteenth_Month_Pay", $this->Thirteenth_Month_Pay); 
        $stmt->bindParam(":Excess_De_Minimis", $this->Excess_De_Minimis); 
        $stmt->bindParam(":Total_13th_Other_Benefits", $this->Total_13th_Other_Benefits); 
        $stmt->bindParam(":Non_Taxable_13th_Other_Benefits", $this->Non_Taxable_13th_Other_Benefits); 
        $stmt->bindParam(":Taxable_13th_Other_Benefits", $this->Taxable_13th_Other_Benefits); 
        $stmt->bindParam(":Total_Wage", $this->Total_Wage); 
        $stmt->bindParam(":Gross_Compensation", $this->Gross_Compensation); 
        $stmt->bindParam(":Total_Non_Tax_Compens", $this->Total_Non_Tax_Compens); 
        $stmt->bindParam(":Total_Tax_Compensation", $this->Total_Tax_Compensation); 
        $stmt->bindParam(":Income_Other_Mwe", $this->Income_Other_Mwe); 
        $stmt->bindParam(":Net_Tax_Compensation", $this->Net_Tax_Compensation); 
        $stmt->bindParam(":SSS_Loan", $this->SSS_Loan); 
        $stmt->bindParam(":Pagibig_Loan", $this->Pagibig_Loan); 
        $stmt->bindParam(":Withholding_Tax", $this->Withholding_Tax); 
        $stmt->bindParam(":Net_Pay", $this->Net_Pay); 
        $stmt->bindParam(":id", $this->id); 

        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    } 

    // delete record 
    function delete(){  
        $query = "DELETE FROM tbl_payslip WHERE id = ?"; 
        $stmt = $this->conn->prepare($query); 
        $this->id = htmlspecialchars(strip_tags($this->id)); 
        $stmt->bindParam(1, $this->id); 
        
        if($stmt->execute()){ 
            return true; 
        } 
        return false; 
    }

    // read records with pagination 
    public function readPaging($from_record_num, $records_per_page){  
        $query = "SELECT * FROM tbl_payslip ORDER BY id DESC LIMIT ?, ?"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT); 
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT); 
        $stmt->execute(); 
        return $stmt; 
    } 

    // used for paging count 
    public function count(){ 
        $query = "SELECT COUNT(*) as total_rows FROM tbl_payslip"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->execute(); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 
        return $row['total_rows']; 
    } 

    // search records 
    function search($keywords){  
        $query = "SELECT * FROM tbl_payslip
            WHERE Employee_ID LIKE ? OR Payroll_ID LIKE ? OR id LIKE ?
            ORDER BY id DESC"; 
            
        $stmt = $this->conn->prepare($query); 
        $keywords = htmlspecialchars(strip_tags($keywords)); 
        $keywords = "%{$keywords}%"; 
        
        $stmt->bindParam(1, $keywords); 
        $stmt->bindParam(2, $keywords); 
        $stmt->bindParam(3, $keywords); 
        
        $stmt->execute(); 
        return $stmt; 
    } 
} 
?>