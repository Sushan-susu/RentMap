<?php
require_once __DIR__ . '/db.php';
function fail_request(string $message,int $code=400):void{http_response_code($code);echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>RentMap</title><body><p>'.htmlspecialchars($message,ENT_QUOTES,'UTF-8').'</p><p><a href="form.php">Return to form</a></p></body></html>';exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: form.php');exit;}
if(!verify_csrf_token())fail_request('Session expired. Reload the form and try again.',403);
foreach(['owner_name','address','room_type','rent','status','additional_description'] as $f)if(!isset($_POST[$f])||trim((string)$_POST[$f])==='')fail_request('Please complete all required fields.');
$owner_name=trim($_POST['owner_name']);$address=trim($_POST['address']);$room_type=trim($_POST['room_type']);$rent=filter_var($_POST['rent'],FILTER_VALIDATE_FLOAT);$status=in_array($_POST['status'],['Available','Unavailable'],true)?$_POST['status']:null;
if(!$rent||$rent<0||!$status||mb_strlen($owner_name)>100||mb_strlen($room_type)>100)fail_request('Check owner name, room type, rent and status.');
$list=static function($v){if(!is_array($v))return [];return array_values(array_filter(array_map(static function($x){return is_string($x)?trim($x):'';},$v),static function($x){return $x!=='';}));};
$contact_numbers=implode(', ',$list($_POST['contact_number']??[]));$whatsapp_numbers=implode(', ',$list($_POST['whatsapp_numbers']??[]));$facilities=implode(', ',$list($_POST['facilities']??[]));$restrictions=implode(', ',$list($_POST['restrictions']??[]));$available_for=implode(', ',$list($_POST['available_for']??[]));
$extra_facilities=trim((string)($_POST['extra_facilities']??''));$wifi_charge=trim((string)($_POST['wifi_charge']??''));$electricity_charge=trim((string)($_POST['electricity_charge']??''));$other_charges=trim((string)($_POST['other_charges']??''));$other_restrictions=trim((string)($_POST['other_restrictions']??''));$additional_description=trim($_POST['additional_description']);
$dir=__DIR__.'/uploads/';if(!is_dir($dir)&&!mkdir($dir,0755,true))fail_request('Upload folder could not be created.',500);if(!is_writable($dir))fail_request('Upload folder is not writable.',500);
$finfo=new finfo(FILEINFO_MIME_TYPE);$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];$stored=[];
foreach(['image1','image2','image3'] as $field){
 if(!isset($_FILES[$field])||$_FILES[$field]['error']!==UPLOAD_ERR_OK)fail_request('Please upload all three images.');
 if($_FILES[$field]['size']<1||$_FILES[$field]['size']>5*1024*1024)fail_request('Each image must be under 5 MB.');
 $mime=$finfo->file($_FILES[$field]['tmp_name']);if(!isset($allowed[$mime]))fail_request('Only JPG, PNG and WEBP images are accepted.');
 $name=bin2hex(random_bytes(16)).'.'.$allowed[$mime];if(!move_uploaded_file($_FILES[$field]['tmp_name'],$dir.$name))fail_request('Image could not be saved.',500);$stored[]='uploads/'.$name;
}
$sql='INSERT INTO room_detail (owner_name,contact_numbers,whatsapp_numbers,address,room_type,facilities,extra_facilities,rent,wifi_charge,electricity_charge,other_charges,available_for,restrictions,other_restrictions,additional_description,image1,image2,image3,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
$stmt=$conn->prepare($sql);if(!$stmt){foreach($stored as $p)@unlink(__DIR__.'/'.$p);error_log($conn->error);fail_request('Listing could not be saved. Try again later.',500);}
$stmt->bind_param('sssssssdsssssssssss',$owner_name,$contact_numbers,$whatsapp_numbers,$address,$room_type,$facilities,$extra_facilities,$rent,$wifi_charge,$electricity_charge,$other_charges,$available_for,$restrictions,$other_restrictions,$additional_description,$stored[0],$stored[1],$stored[2],$status);
if(!$stmt->execute()){foreach($stored as $p)@unlink(__DIR__.'/'.$p);error_log($stmt->error);$stmt->close();fail_request('Listing could not be saved. Try again later.',500);}
$stmt->close();$conn->close();header('Location: index.php?submitted=1');exit;
?>