<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and violations object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$violations = new Violations($db); 

// query violationss 
$stmt = $violations->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
    // violations array 
    $violations_arr=array(); 
    $violations_arr["records"]=array(); 
    $violations_arr["paging"]=array(); 

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
        extract($row); 
        $violations_item=array( 
            "id" => $id, 
            "Violation_ID" => $Violation_ID, 
            "Violation_Name" => $Violation_Name, 
            "Description" => $Description, 
            "Points" => $Points, 
            "Offense_Class_ID" => $Offense_Class_ID, 
            "Remarks" => $Remarks, 
            "Created_By" => $Created_By, 
            "Date_Created" => $Date_Created, 
            "Modified_By" => $Modified_By, 
            "Date_Modified" => $Date_Modified
        );
        array_push($violations_arr["records"], $violations_item); 
    } 

    // include paging 
    $total_rows=$violations->count(); 
    $page_url="{$home_url}violations/read-paging-violations.php?"; 
    $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  
    $violations_arr["paging"]=$paging; 

    // set response code - 200 OK 
    http_response_code(200); 

    // make it json format 
    echo json_encode($violations_arr); 
} 
else{ 
    // set response code - 404 Not found 
    http_response_code(404); 

    // tell the user violationss does not exist 
    echo json_encode( 
        array("message" => "No violationss found.") 
    ); 
} 
?>