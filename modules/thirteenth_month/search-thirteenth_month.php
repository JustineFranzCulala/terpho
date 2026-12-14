<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/thirteenth_month.php'; 

// instantiate database and thirteenth month object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$thirteenth_month = new Thirteenth_month($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query records 
$stmt = $thirteenth_month->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $thirteenth_month_arr=array(); 
 $thirteenth_month_arr["records"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $thirteenth_month_item=array( 
 "id" => $id, 
 "Employee_ID" => $Employee_ID, 
 "Date_Released" => $Date_Released, 
 "Date_From" => $Date_From, 
 "Date_To" => $Date_To, 
 "Total_Amount" => $Total_Amount, 
 "Credit_Year" => $Credit_Year, 
 "Status" => $Status 
 ); 

 array_push($thirteenth_month_arr["records"], $thirteenth_month_item); 
 } 

 // set response code - 200 OK 
 http_response_code(200); 

 // show data 
 echo json_encode($thirteenth_month_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No thirteenth month records found.")); 
} 
?>