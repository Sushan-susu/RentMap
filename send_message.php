<?php
require_once __DIR__ . '/config.php';
function done(string $msg,int $code=200):void{http_response_code($code);echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>RentMap</title><body><p>'.e($msg).'</p><p><a href="contact.php">Back to contact</a></p></body></html>';exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: contact.php');exit;}
if(!verify_csrf_token())done('Session expired. Please try again.',403);
if(!empty($_POST['website']))done('Message rejected.',400);
$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$subject=trim((string)($_POST['subject']??''));$message=trim((string)($_POST['message']??''));
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$message===''||mb_strlen($message)>5000)done('Enter a valid name, email and message.',400);
if(CONTACT_EMAIL===''||!filter_var(CONTACT_EMAIL,FILTER_VALIDATE_EMAIL)){error_log('RentMap CONTACT_EMAIL is not configured.');done('Contact email is not configured on this server yet.',503);}
$subject=preg_replace('/[\r\n]+/',' ',$subject?:'RentMap contact message');
$body="Name: {$name}\nEmail: {$email}\n\n{$message}";
$headers='From: '.CONTACT_EMAIL."\r\nReply-To: ".$email."\r\nContent-Type: text/plain; charset=UTF-8";
if(!mail(CONTACT_EMAIL,$subject,$body,$headers)){error_log('RentMap mail delivery failed.');done('Message could not be sent right now. Please try later.',500);}
done('Thank you. Your message has been sent.');
?>