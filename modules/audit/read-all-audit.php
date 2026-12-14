<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/audit.php';

// instantiate database and audit object
$database = new Database();
$db = $database->getConnection();

// initialize object
$audit = new Audit($db);

// query audit
$stmt = $audit->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// audit array
$audit_arr=array();
$audit_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-pdofetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$audit_item=array(
"id" => $id, 
"Employee_ID" => $Employee_ID, 
"Module_Name" => $Module_Name,
"Action_Taken" => $Action_Taken, 
"Date" => $Date, 
"Time" => $Time, 
"Reference_ID" => $Reference_ID, 
); 
array_push($audit_arr["records"], $audit_item);
}

// set response code - 200 OK
http_response_code(200);

// show audit data in json format
echo json_encode($audit_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no audit found
echo json_encode(
array("message" => "No audit found.")
);
}

?>