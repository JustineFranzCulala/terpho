<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/team.php'; 

// instantiate database and team object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$team = new Team($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query records 
$stmt = $team->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $team_arr=array(); 
 $team_arr["records"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $team_item=array( 
 "id" => $id, 
 "Team_ID" => $Team_ID, 
 "Team_Name" => $Team_Name, 
 "Description" => $Description 
 ); 

 array_push($team_arr["records"], $team_item); 
 } 

 // set response code - 200 OK 
 http_response_code(200); 

 // show data 
 echo json_encode($team_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No team records found.")); 
} 
?>