<?php
//clé api de la prof (merci a elle :) !!)
$apiKey = 'aa08f06fab3f4c4ead05d17a4505a6db';
$city =$_GET['city']??'Nice';
$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric&lang=fr";
//on envoi les données
$response = file_get_contents($url);
//messsage d'erreur
if($response === FALSE){
    http_response_code(500);
    echo json_encode(['erreur'=>'Erreur lors de la récupération des données']);
    exit;
}

header('Content-Type: application/json');
echo $response;
?>