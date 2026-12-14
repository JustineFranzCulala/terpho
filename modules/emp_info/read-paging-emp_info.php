<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_info.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and emp_info object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_info = new Emp_info($db); 
// query emp_infos 
$stmt = $emp_info->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_info array 
 $emp_info_arr=array(); 
 $emp_info_arr["records"]=array(); 
 $emp_info_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $emp_info=array( 
"id" => $id, 
"Employee_ID" => $Employee_ID, 
"Last_Name" => $Last_Name, 
"First_Name" => $First_Name, 
"Middle_Name" => $Middle_Name, 
"Gender" => $Gender, 
"Birthday" => $Birthday, 
"Civil_Status" => $Civil_Status, 
"Highest_Educ_Attainment" => $Highest_Educ_Attainment, 
"Course_Program" => $Course_Program, 
"School_Attended" => $School_Attended, 
"Year_Gradudated" => $Year_Gradudated, 
"Date_Hired" => $Date_Hired, 
"Position_ID" => $Position_ID, 
"Department_ID" => $Department_ID, 
"Monthly_Pay" => $Monthly_Pay, 
"Hourly_Rate" => $Hourly_Rate, 
"Company_Email" => $Company_Email, 
"Employment_Status" => $Employment_Status, 
"Employee_Type_ID" => $Employee_Type_ID, 
"Mobile_No" => $Mobile_No, 
"Paypal_Email" => $Paypal_Email, 
"Personal_Email" => $Personal_Email, 
"House_No_Street_Bldg" => $House_No_Street_Bldg, 
"Barangay_Town" => $Barangay_Town, 
"City_Municipality" => $City_Municipality, 
"Province" => $Province, 
"SSS_No" => $SSS_No, 
"Pag_Ibig_No" => $Pag_Ibig_No, 
"PhilHealth_No" => $PhilHealth_No, 
"Tin_No" => $Tin_No, 
"Tax_Code" => $Tax_Code, 
"User_Name" => $User_Name, 
"In_Case_Last_Name" => $In_Case_Last_Name, 
"In_Case_First_Name" => $In_Case_First_Name, 
"In_Case_Middle_Name" => $In_Case_Middle_Name, 
"In_Case_Relationship" => $In_Case_Relationship, 
"In_Case_Mobile_No" => $In_Case_Mobile_No, 
"PicPath" => $PicPath, 
"EmpPicture" => $EmpPicture, 
"ResFile" => $ResFile, 
"Resume" => $Resume, 
"Employment_Type" => $Employment_Type
 );
 array_push($emp_info_arr["records"], $emp_info_item); 
 } 
 // include paging 
 $total_rows=$emp_info->count(); 
 $page_url="{$home_url}emp_info/read-paging-emp_info.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $emp_info_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($emp_info_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user emp_infos does not exist 
 echo json_encode( 
 array("message" => "No emp_infos found.") 
 ); 
} 
?> 
