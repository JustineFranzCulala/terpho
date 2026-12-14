<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/news.php';

// get database connection
$database = new Database();
$db = $database->getConnection();

// prepare news object
$news = new News($db);

// get id of record to be edited
$data = json_decode(file_get_contents("php://input"));

// set ID property of record to be edited
$news->id = $data->id;

// set property values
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

// update the record
if($news->update()){
// set response code - 200 ok
http_response_code(200);

// tell the user
echo json_encode(array("message" => "News record was updated."));
}

// if unable to update, tell the user
else{
// set response code - 503 service unavailable
http_response_code(503);

// tell the user
echo json_encode(array("message" => "Unable to update news record."));
}
?>