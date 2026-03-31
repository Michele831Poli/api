<?php
header("Content-Type: application/json");

// 🔌 Connessione DB

$conn = new mysqli("localhost", "root", "", "anagrafica");

if ($conn->connect_error) {
die(json_encode(["error" => "Connessione fallita"]));
        }

//  Metodo HTTP

$method = $_SERVER['REQUEST_METHOD'];

//  READ
        if ($method == "GET") {

        if (isset($_GET['id'])) {
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM persona WHERE id=$id");
echo json_encode($result->fetch_assoc());
        } else {
$result = $conn->query("SELECT * FROM persona");
$data = [];

        while ($row = $result->fetch_assoc()) {
$data[] = $row;
        }

echo json_encode($data);
    }
            }

//  CREATE

elseif ($method == "POST") {

    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $email = $_POST['email'];

    $sql = "INSERT INTO persona (nome, cognome, email)
    VALUES ('$nome', '$cognome', '$email')";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "Inserito"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }
}

//  UPDATE

elseif ($method == "PUT") {

    parse_str(file_get_contents("php://input"), $data);

    $id = $data['id'];
    $nome = $data['nome'];
    $cognome = $data['cognome'];
    $email = $data['email'];

    $sql = "UPDATE persona
    SET nome='$nome', cognome='$cognome', email='$email'
    WHERE id=$id";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "Aggiornato"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }
}

//  DELETE
elseif ($method == "DELETE") {

    parse_str(file_get_contents("php://input"), $data);

    $id = $data['id'];

    $sql = "DELETE FROM persona WHERE id=$id";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "Eliminato"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }
}

$conn->close();
?>