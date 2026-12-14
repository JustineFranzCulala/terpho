<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/core.php';
include_once __DIR__.'/../../backend/shared/utilities.php';
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/news.php';

// utilities
$utilities = new Utilities();

// instantiate database and news object
$database = new Database();
$db = $database->getConnection();

// initialize object
$news = new News($db);

// query news
$stmt = $news->readPaging($from_record_num, $records_per_page);
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// news array
$news_arr=array();
$news_arr["records"]=array();
$news_arr["paging"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$news_item=array(
"id" => $id,
"News_ID" => $News_ID,
"News_Title" => $News_Title,
"News_Date" => $News_Date,
"News_Description" => $News_Description,
"Date_Posted" => $Date_Posted,
"News_Photo" => $News_Photo,
"News_Photo_2" => $News_Photo_2,
"News_Photo_3" => $News_Photo_3,
"News_Photo_4" => $News_Photo_4,
"Status" => $Status
);

array_push($news_arr["records"], $news_item);
}

// include paging
$total_rows=$news->count();
$page_url="{$home_url}news/read-paging-news.php?";
$paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);
$news_arr["paging"]=$paging;

// set response code - 200 OK
http_response_code(200);

// make it json format
echo json_encode($news_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell the user records does not exist
echo json_encode(
array("message" => "No news records found.")
);
}
?>