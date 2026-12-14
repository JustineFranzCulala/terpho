<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/allowance_type.php';

// instantiate database and allowance_type object
$database = new Database();
$db = $database->getConnection();

// initialize object
$allowance_type = new Allowance_type($db);

// query allowance_type
$stmt = $allowance_type->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// allowance_type array
$allowance_type_arr=array();
$allowance_type_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-pdofetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$allowance_type_item=array(
"id" => $id, 
"Allowance_ID" => $Allowance_ID, 
"Allowance_Name" => $Allowance_Name, 
"Description" => $Description, 
"Amount" => $Amount, 
"Status" => $Status, 
"Remarks" => $Remarks, 
"Created_By" => $Created_By, 
"Date_Created" => $Date_Created, 
"Modified_By" => $Modified_By, 
"Date_Modified" => $Date_Modified, 
); 
array_push($allowance_typet_arr["records"], $allowance_type_item);
}

// set response code - 200 OK
http_response_code(200);

// show allowance_type data in json format
echo json_encode($allowance_type_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no allowance_type found
echo json_encode(
array("message" => "No allowance type found.")
);
}

?>