<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "terminarz";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nick = $_POST['nick'];
    $haslozhash = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO uzytkownicy (nick, haslo) VALUES (?, ?)");
    $stmt->bind_param("ss", $nick, $haslozhash);

    if ($stmt->execute()) {
        echo "Konto utworzone! <a href='logowanie.html'>Zaloguj się teraz</a>";
    } else {
        echo ($conn->errno == 1062) ? "Nick zajęty!" : "Błąd: " . $conn->error;
    }
}
?>