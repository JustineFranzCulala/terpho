<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/emp_de_minimis.php';

// instantiate database and emp_de_minimis object
$database = new Database();
$db = $database->getConnection();

// initialize object
$emp_de_minimis = new Emp_de_minimis($db);

// query emp_de_minimis
$stmt = $emp_de_minimis->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// emp_de_minimis array
$emp_de_minimis_arr=array();
$emp_de_minimis_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-pdofetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$emp_de_minimis_item=array(
"id" => $id, 
 "Emp_De_Minimis_ID" => $Emp_De_Minimis_ID, 
 "Position_ID" => $Position_ID,
 "Rice_Subsidy" => $Rice_Subsidy,  
 "Clothing_Allowance" => $Clothing_Allowance, 
 "Laundry_Allowance" => $Laundry_Allowance, 
 "Medical_Allowance" => $Medical_Allowance, 
 "Gross_Benefits" => $Gross_Benefits, 
 "Non_Taxable_Benefits" => $Non_Taxable_Benefits,
); 
array_push($emp_de_minimis_arr["records"], $emp_de_minimis_item);
}

// set response code - 200 OK
http_response_code(200);

// show emp_de_minimis data in json format
echo json_encode($emp_de_minimis_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no emp_de_minimis found
echo json_encode(
array("message" => "No emp de minimis found.")
);
}

?>