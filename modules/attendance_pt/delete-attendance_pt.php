<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_pt.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare attendance_pt object 
$attendance_pt = new Attendance_pt($db); 
// get attendance_pt id 
$data = json_decode(file_get_contents("php://input")); 
// set attendance_pt id to be deleted 
$attendance_pt->id = $data->id; 
// delete the attendance_pt 
if($attendance_pt->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Attendance pt was deleted.")); 
} 
// if unable to delete the attendance_pt 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete attendance pt.")); 
} 
?>
