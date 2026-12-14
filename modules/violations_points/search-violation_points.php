<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations_points.php'; 

// instantiate database and violations_points object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$violations_points = new Violations_points($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query violations_points 
$stmt = $violations_points->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
    // violations_points array 
    $violations_points_arr=array(); 
    $violations_points_arr["records"]=array(); 

    // retrieve our table contents 
    // fetch() is faster than fetchAll() 
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
        extract($row); 

        $violations_points_item=array( 
            "id" => $id, 
            "Offense_Points_ID" => $Offense_Points_ID, 
            "Offense_Points" => $Offense_Points, 
            "Offense_Action" => $Offense_Action 
        ); 

        array_push($violations_points_arr["records"], $violations_points_item); 
    } 

    // set response code - 200 OK 
    http_response_code(200); 

    // show violations_points data 
    echo json_encode($violations_points_arr); 
} 

else{ 
    // set response code - 404 Not found 
    http_response_code(404); 

    // tell the user no violations_points found 
    echo json_encode(array("message" => "No violation points found.")); 
} 
?>