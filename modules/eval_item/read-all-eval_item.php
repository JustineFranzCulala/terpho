<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/eval_item.php';

// instantiate database and eval_item object
$database = new Database();
$db = $database->getConnection();

// initialize object
$eval_item = new Eval_item($db);

// query eval_items
$stmt = $eval_item->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// eval_items array
$eval_item_arr=array();
$eval_item_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-pdofetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$eval_item_item=array(
"Item_ID" => $Item_ID, 
 "Criteria_ID" => $Criteria_ID, 
 "Item_Description" => $Item_Description, 
); 
array_push($eval_item_arr["records"], $eval_item_item);
}

// set response code - 200 OK
http_response_code(200);

// show eval_items data in json format
echo json_encode($eval_item_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no eval_items found
echo json_encode(
array("message" => "No eval item found.")
);
}

?>