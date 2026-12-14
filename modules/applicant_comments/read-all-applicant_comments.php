<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/applicant_comments.php';

// instantiate database and applicant_comment object
$database = new Database();
$db = $database->getConnection();

// initialize object
$applicant_comments = new Applicant_comments($db);

// query applicant_comments
$stmt = $applicant_comments->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// applicant_comments array
$applicant_comments_arr=array();
$applicant_comments_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-pdofetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$applicant_comments_item=array(
"id" => $id, 
"Application_ID" => $Application_ID, 
"Comment_ID" => $Comment_ID,
"Application_Stage" => $Application_Stage, 
"Stage_Comment" => $Stage_Comment, 
); 
array_push($applicant_comments_arr["records"], $applicant_comments_item);
}

// set response code - 200 OK
http_response_code(200);

// show applicant_comments data in json format
echo json_encode($applicant_comments_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no applicant_comments found
echo json_encode(
array("message" => "No applicant comments found.")
);
}

?>