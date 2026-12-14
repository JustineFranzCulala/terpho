<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend_sum_payroll.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_attend_sum_payroll object 
$emp_attend_sum_payroll = new Emp_attend_sum_payroll($db); 
// get emp_attend_sum_payroll id 
$data = json_decode(file_get_contents("php://input")); 
// set emp_attend_sum_payroll id to be deleted 
$emp_attend_sum_payroll->id = $data->id; 
// delete the emp_attend_sum_payroll 
if($emp_attend_sum_payroll->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp attend sum payroll was deleted.")); 
} 
// if unable to delete the emp_attend_sum_payroll 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete emp attend sum payroll.")); 
} 
?>
