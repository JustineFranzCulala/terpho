<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_rfid_v1.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare attendance_rfid_v1 object 
$attendance_rfid_v1 = new Attendance_rfid_v1($db); 
// get attendance_rfid_v1 id 
$data = json_decode(file_get_contents("php://input")); 
// set attendance_rfid_v1 id to be deleted 
$attendance_rfid_v1->id = $data->id; 
// delete the attendance_rfid_v1 
if($attendance_rfid_v1->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Attendance RFID v1 was deleted.")); 
} 
// if unable to delete the attendance_rfid_v1 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete attendance RFID v1.")); 
} 
?>
