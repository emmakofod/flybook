<?php
require 'database.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure' => false,
]);
session_start();

if($_GET["API_KEY"]=="Flight booker 1.2 plus edition"){
    switch($_GET["action"]){
        case "get":Get();break;
        case "login":Login();break;
        case "book":Book();break;
        default:break;
    }
}
else{
    echo "wrong Key";

}


function Get(){
    global $conn;
    switch($_GET["items"]){
        case "airport":
            $records = $conn->prepare('SELECT * FROM airports WHERE airport like ? or code like ?');
            $records->execute(['%'.$_GET['search'].'%', '%'.$_GET['search'].'%']);
            $results = $records->fetchAll(PDO::FETCH_ASSOC);
            if(count($results) > 0) {
                $obj=["status"=>"200","statusDescription"=>"Ok"];
                array_unshift($results,$obj);
                $jsonObj= json_encode($results);
            }
            else {
                $obj=["status"=>"440","statusDescription"=>"No matching airports found"];
                $jsonObj="[".json_encode($obj)."]";
            }
            echo $jsonObj;
            break;
        case "flights":
            $records = $conn->prepare('SELECT * FROM flights WHERE substring(date_time_depart,1,10)=? or substring(date_time_arriv,1,10)=? and airport_from=? and airport_to=?');
            $records->execute([$_GET['date'], $_GET['date'], $_GET['from'], $_GET['to']]);
            $results = $records->fetchAll(PDO::FETCH_ASSOC);
            if(count($results) > 0) {
                $obj=["status"=>"200","statusDescription"=>"Ok"];
                array_unshift($results,$obj);
                $jsonObj= json_encode($results);
            }
            else {
                $obj=["status"=>"460","statusDescription"=>"No matching flights found"];
                $jsonObj="[".json_encode($obj)."]";
            }
            echo $jsonObj;
    }
}

function Login(){
    global $conn;
    $records = $conn->prepare('SELECT id, name, password FROM passengers WHERE email=?');
    $records->execute([$_POST['email']]);
    $results = $records->fetchAll(PDO::FETCH_ASSOC);
    if(count($results) > 0 && password_verify($_POST['pass'], $results[0]['password'])) {
        unset($results[0]['password']);
        // Nyt session-ID ved login 
        session_regenerate_id(true);
        $_SESSION['user_id'] = $results[0]['id'];
        $obj=["status"=>"200","statusDescription"=>"Ok"];
        array_unshift($results,$obj);
        $jsonObj= json_encode($results);
    }
    else {
        $obj=["status"=>"450","statusDescription"=>"No user found"];
        $jsonObj="[".json_encode($obj)."]";
    }
    echo $jsonObj;
}

function Book(){
    global $conn;

    // Brugeren hentes fra sessionen på serveren
    if(isset($_SESSION['user_id'])) {
        $sql = "INSERT INTO bookings (passenger, flight,status) VALUES (?, ?, 'OK')";
        $stmt = $conn->prepare($sql);

        if ($stmt->execute([$_SESSION['user_id'], $_POST['flight']])){
            $obj=["status"=>"200","statusDescription"=>"OK"];
            $jsonObj="[".json_encode($obj)."]";
        }
        else{
            $obj=["status"=>"460","statusDescription"=>"problem with the booking"];
            $jsonObj="[".json_encode($obj)."]";

        }
    }
    else {
        $obj=["status"=>"470","statusDescription"=>"User token problem"];
        $jsonObj="[".json_encode($obj)."]";
    }
    echo $jsonObj;
}


?>