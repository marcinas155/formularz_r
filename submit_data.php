<?php

$response = ["success" => false, "message" => ""];

$servername = "localhost";
$username = "root";
$password = "tajnehaslo";
$dbname = "rekrutacja_db";

try {
  
    $conn = new mysqli($servername, $username, $password, $dbname);
} catch (Exception $e) {
    $response["message"] = "Błąd połączenia z bazą: " . $e->getMessage();
    echo json_encode($response);
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = $_POST['firstName'];
    $userEmail = $_POST['userEmail'];
    $phoneNumber = $_POST['phoneNumber'];
    $peselNumber = $_POST['peselNumber'];
    $userBirthdate = $_POST['userBirthdate'];
    $userPassword = $_POST['userPassword'];
    

    $sql = "INSERT INTO users (name, email, phone, pesel, birthdate, password)
            VALUES ('$firstName', '$userEmail', '$phoneNumber', '$peselNumber', '$userBirthdate', '$userPassword')";

    if ($conn->query($sql) === TRUE) {
        $response["success"] = true;
        $response["message"] = "Dane zapisane pomyślnie!";
    } else {
        $response["message"] = "Błąd zapisu danych: " . $conn->error;
    }

    $conn->close();
} else {
    $response["message"] = "Nieprawidłowa metoda żądania.";
}


echo json_encode($response);

?>