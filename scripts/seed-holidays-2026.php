<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../config/database.php';$db=(new Database())->getConnection();
$source='https://omcrs.nia.gov.ph/?q=system/files/mc/2025_089.pdf';
$rows=[
['2026-01-01',"New Year's Day",'regular'],['2026-04-02','Maundy Thursday','regular'],['2026-04-03','Good Friday','regular'],['2026-04-09','Araw ng Kagitingan','regular'],['2026-05-01','Labor Day','regular'],['2026-06-12','Independence Day','regular'],['2026-08-31','National Heroes Day','regular'],['2026-11-30','Bonifacio Day','regular'],['2026-12-25','Christmas Day','regular'],['2026-12-30','Rizal Day','regular'],
['2026-08-21','Ninoy Aquino Day','special_nonworking'],['2026-11-01',"All Saints' Day",'special_nonworking'],['2026-12-08','Feast of the Immaculate Conception','special_nonworking'],['2026-12-31','Last Day of the Year','special_nonworking'],['2026-02-25','EDSA People Power Revolution Anniversary','special_working'],['2026-02-17','Chinese New Year','special_nonworking'],['2026-04-04','Black Saturday','special_nonworking'],['2026-11-02',"All Souls' Day",'special_nonworking'],['2026-12-24','Christmas Eve','special_nonworking']
];
$stmt=$db->prepare('INSERT IGNORE INTO app_holidays(holiday_date,name,kind,source) VALUES (?,?,?,?)');foreach($rows as $row)$stmt->execute(array_merge($row,[$source]));
$stmt->execute(['2026-03-20',"Eid'l Fitr",'regular','https://pco.gov.ph/news_releases/proclamation-no-1189-s-2026-declaring-friday-20-march-2026-a-regular-holiday-throughout-the-country-in-observance-of-eidl-fitr-feast-of-ramadhan/']);
$stmt->execute(['2026-05-27',"Eid'l Adha",'regular','https://pco.gov.ph/news_releases/palace-declares-may-27-as-a-regular-holiday-for-eidl-adha-observance/']);
echo "2026 national holiday baseline imported without overwriting company changes.\n";
