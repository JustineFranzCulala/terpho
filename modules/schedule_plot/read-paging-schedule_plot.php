<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule_plot.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and schedule_plot object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$schedule_plot = new Schedule_plot($db); 

// query records 
$stmt = $schedule_plot->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $schedule_plot_arr=array(); 
 $schedule_plot_arr["records"]=array(); 
 $schedule_plot_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $schedule_plot_item=array( 
 "id" => $id, 
 "Attendance_Date_In" => $Attendance_Date_In, 
 "Employee_ID" => $Employee_ID, 
 "Log_In_Day" => $Log_In_Day, 
 "Time_In" => $Time_In, 
 "Log_Out_Day" => $Log_Out_Day, 
 "Time_Out" => $Time_Out, 
 "Max_Hours" => $Max_Hours, 
 "User_ID" => $User_ID 
 ); 

 array_push($schedule_plot_arr["records"], $schedule_plot_item); 
 } 

 // include paging 
 $total_rows=$schedule_plot->count(); 
 $page_url="{$home_url}schedule_plot/read-paging-schedule-plot.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $schedule_plot_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($schedule_plot_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Schedule plot records found.")); 
} 
?>