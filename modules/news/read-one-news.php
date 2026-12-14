<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header('Content-Type: application/json');

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/news.php';

// get database connection
$database = new Database();
$db = $database->getConnection();

// prepare news object
$news = new News($db);

// set ID property of record to read
$news->id = isset($_GET['id']) ? $_GET['id'] : die();

// read details of news record
$news->readOne();

if($news->News_ID!=null){
// create array
$news_arr = array(
"id" => $news->id,
"News_ID" => $news->News_ID,
"News_Title" => $news->News_Title,
"News_Date" => $news->News_Date,
"News_Description" => $news->News_Description,
"Date_Posted" => $news->Date_Posted,
"News_Photo" => $news->News_Photo,
"News_Photo_2" => $news->News_Photo_2,
"News_Photo_3" => $news->News_Photo_3,
"News_Photo_4" => $news->News_Photo_4,
"Status" => $news->Status
);

// set response code - 200 OK
http_response_code(200);

// make it json format
echo json_encode($news_arr);
}

else{
// set response code - 404 Not found
http_response_code(404);

// tell the user record does not exist
echo json_encode(array("message" => "News record does not exist."));
}
?>