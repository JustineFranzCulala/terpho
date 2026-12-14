<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/id.php';

// instantiate database and id object
$database = new Database();
$db = $database->getConnection();

// initialize object
$id = new Id($db);

// query ids
$stmt = $id->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// ids array
$id_arr=array();
$id_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-pdofetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$id_item=array(
"id" => $id, 
 "Count" => $Count, 
 "Table" => $Table, 
); 
array_push($id_arr["records"], $id_item);
}

// set response code - 200 OK
http_response_code(200);

// show ids data in json format
echo json_encode($id_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no ids found
echo json_encode(
array("message" => "No id found.")
);
}

?>