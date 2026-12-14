<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// get database connection
include_once __DIR__.'/../../config/database.php';

// instantiate news object
include_once __DIR__.'/../../backend/models/news.php';

$database = new Database();
$db = $database->getConnection();

$news = new News($db);

// get posted data
$data = json_decode(file_get_contents("php://input"));

// make sure data is not empty
if(
!empty($data->id) &&
!empty($data->News_ID) &&
!empty($data->News_Title) &&
!empty($data->News_Date) &&
!empty($data->News_Description) &&
!empty($data->Date_Posted) &&
!empty($data->News_Photo) &&
!empty($data->News_Photo_2) &&
!empty($data->News_Photo_3) &&
!empty($data->News_Photo_4) &&
!empty($data->Status)
){

// set news property values
$news->id = $data->id;
$news->News_ID = $data->News_ID;
$news->News_Title = $data->News_Title;
$news->News_Date = $data->News_Date;
$news->News_Description = $data->News_Description;
$news->Date_Posted = $data->Date_Posted;
$news->News_Photo = $data->News_Photo;
$news->News_Photo_2 = $data->News_Photo_2;
$news->News_Photo_3 = $data->News_Photo_3;
$news->News_Photo_4 = $data->News_Photo_4;
$news->Status = $data->Status;

// create the news record
if($news->create()){
// set response code - 201 created
http_response_code(201);

// tell the user
echo json_encode(array("message" => "News record was created."));
}

// if unable to create, tell the user
else{
// set response code - 503 service unavailable
http_response_code(503);

// tell the user
echo json_encode(array("message" => "Unable to create news record."));
}
}

// tell the user data is incomplete
else{
// set response code - 400 bad request
http_response_code(400);

// tell the user
echo json_encode(array("message" => "Unable to create news record. Data is incomplete."));
}
?>