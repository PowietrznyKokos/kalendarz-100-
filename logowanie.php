<?php
session_start();
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "terminarz";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nick = $_POST['logowanie_nick'];
    $haslo_wpisane = $_POST['logowanie_pass'];

    $stmt = $conn->prepare("SELECT id, haslo FROM uzytkownicy WHERE nick = ?");
    $stmt->bind_param("s", $nick);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($uzytkownik = $result->fetch_assoc()) {
        if (password_verify($haslo_wpisane, $uzytkownik['haslo'])) {
            $_SESSION['zalogowany_id'] = $uzytkownik['id'];
            $_SESSION['zalogowany_nick'] = $nick;
            header("Location: index.php");
            exit();
        } else {
            echo "Błędne hasło! <a href='logowanie.html'>Spróbuj ponownie</a>";
        }
    } else {
        echo "Użytkownik nie istnieje! <a href='rejestracja.html'>Zarejestruj się</a>";
    }
}
?>