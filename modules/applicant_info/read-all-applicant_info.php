<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/applicant_info.php';

// instantiate database and applicant_info object
$database = new Database();
$db = $database->getConnection();

// initialize object
$applicant_info = new Applicant_info($db);

// query applicant_info
$stmt = $applicant_info->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// applicant_info array
$applicant_info_arr=array();
$applicant_info_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-pdofetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$applicant_info_item=array(
"id" => $id, 
 "Application_ID" => $Application_ID, 
 "First_Name" => $First_Name,
 "Last_Name" => $Last_Name, 
 "Middle_Name" => $Middle_Name, 
 "Gender" => $Gender, 
 "DOB" => $DOB, 
 "Region" => $Region, 
 "Province" => $Province, 
 "Barangay" => $Barangay, 
 "City" => $City, 
 "Address" => $Address, 
 "Email_Address" => $Email_Address, 
 "Mobile_Number" => $Mobile_Number, 
 "Education_Attainment" => $Education_Attainment, 
 "Work_Availability" => $Work_Availability, 
 "Resume" => $Resume, 
 "Offer_ID" => $Offer_ID, 
 "Date_Applied" => $Date_Applied, 
 "Status" => $Status, 
 "Remarks" => $Remarks, 
); 
array_push($applicant_infot_arr["records"], $applicant_info_item);
}

// set response code - 200 OK
http_response_code(200);

// show applicant_info data in json format
echo json_encode($applicant_info_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no applicant_info found
echo json_encode(
array("message" => "No applicant info found.")
);
}

?>
