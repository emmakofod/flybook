<?php
require 'database.php';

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
//    echo "1";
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
//    echo "1";
    $records = $conn->prepare('SELECT id, name, password FROM passengers WHERE email=?');
    $records->execute([$_POST['email']]);
    $results = $records->fetchAll(PDO::FETCH_ASSOC);
    // var_dump( $results);
    if(count($results) > 0 && password_verify($_POST['pass'], $results[0]['password'])) {
        unset($results[0]['password']);
        $token=bin2hex(random_bytes(32));
        $sql = "UPDATE passengers SET token=? where email=?";
        $stmt = $conn->prepare($sql);
//        echo $sql;
        if( $stmt->execute([$token, $_POST['email']]) ) {
            $results[0]["token"]=$token;
        }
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

    $records = $conn->prepare('SELECT * FROM passengers WHERE id=? and token=?');
    $records->execute([$_POST['passenger'], $_POST['token']]);
    $results = $records->fetchAll(PDO::FETCH_ASSOC);
    // var_dump( $results);
    if(count($results) > 0 && $_POST['token'] !== '') {
        $sql = "INSERT INTO bookings (passenger, flight, status) VALUES (?, ?, 'OK')";
        $stmt = $conn->prepare($sql);

        if ($stmt->execute([$_POST['passenger'], $_POST['flight']])){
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