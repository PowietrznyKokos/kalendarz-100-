<?php
session_start();
$db = mysqli_connect("localhost", "root", "", "terminarz");

$zalogowany = isset($_SESSION['zalogowany_id']);
$user_id = $zalogowany ? $_SESSION['zalogowany_id'] : 0;

$m = isset($_GET['m']) ? (int)$_GET['m'] : (int)date('m');
$y = isset($_GET['y']) ? (int)$_GET['y'] : (int)date('Y');

$pierwszy_dzien = mktime(0, 0, 0, $m, 1, $y);
$liczba_dni = date('t', $pierwszy_dzien);
$dzien_tyg_start = date('N', $pierwszy_dzien);

$miesiace = ["", "Styczeń", "Luty", "Marzec", "Kwiecień", "Maj", "Czerwiec", "Lipiec", "Sierpień", "Wrzesień", "Październik", "Listopad", "Grudzień"];

if (isset($_POST['zapisz']) && $zalogowany) {
    $data = $_POST['data_zad'];
    $tytul = $_POST['tytuł'];
    $godzina = $_POST['godzina'];
    $opis = $_POST['wpis_zad'];

    $wpis_do_bazy = "<b>$godzina</b> - $tytul <br> $opis";
    $wpis_bezpieczny = mysqli_real_escape_string($db, $wpis_do_bazy);

    mysqli_query($db, "INSERT INTO zadania (dataZadania, wpis, id_uzytkownika) VALUES ('$data', '$wpis_bezpieczny', '$user_id')");
}

$zadania = [];
if ($zalogowany) {
    $wynik = mysqli_query($db, "SELECT * FROM zadania WHERE id_uzytkownika = '$user_id'");
    while($row = mysqli_fetch_assoc($wynik)) {
        if(!isset($zadania[$row['dataZadania']])) $zadania[$row['dataZadania']] = "";
        $zadania[$row['dataZadania']] .= $row['wpis'] . "<hr>";
    }
}

$prev_m = $m - 1; $prev_y = $y;
if($prev_m < 1) { $prev_m = 12; $prev_y--; }
$next_m = $m + 1; $next_y = $y;
if($next_m > 12) { $next_m = 1; $next_y++; }
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kalendarz Szkolny</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

<header>
    <a href="?m=<?php echo $prev_m; ?>&y=<?php echo $prev_y; ?>"> Poprzedni </a>
    <h1> <?php echo $miesiace[$m] . " " . $y; ?> </h1>
    
    <div class="user-nav" style="display: flex; align-items: center; gap: 15px;">
        <?php if($zalogowany): ?>
            <span>Witaj, <b><?php echo $_SESSION['zalogowany_nick']; ?></b>!</span>
            <a href="wyloguj.php">Wyloguj</a>
        <?php else: ?>
            <a href="logowanie.html">Sign in</a>
            <a href="rejestracja.html">Sign up</a>
        <?php endif; ?>
    </div>

    <a href="?m=<?php echo $next_m; ?>&y=<?php echo $next_y; ?>"> Następny </a>
</header>

<div class="dni-tygodnia">
    <div>Pon</div><div>Wt</div><div>Śr</div><div>Czw</div><div>Pt</div><div>Sob</div><div>Ndz</div>
</div>

<main>
    <?php
    for ($i = 1; $i < $dzien_tyg_start; $i++) {
        echo "<div class='dzien pusty'></div>";
    }

    for ($d = 1; $d <= $liczba_dni; $d++) {
        $data_pelna = sprintf("%04d-%02d-%02d", $y, $m, $d);
        echo "<div class='dzien' onclick=\"otworzPopup('$data_pelna')\">";
        echo "<b>$d</b><br>";
        if(isset($zadania[$data_pelna])) {
            echo "<p>" . $zadania[$data_pelna] . "</p>";
        }
        echo "</div>"; 
    }
    ?>
</main>

<footer><p>Stronę wykonał: 12345678910</p></footer>

<div id="tlo" onclick="zamknij()"></div>
<div id="popup">
    <form method="POST" action="">
        <h3>Zadanie na: <span id="data-span"></span></h3>
        <input type="hidden" name="data_zad" id="data-input">
        <label>Tytuł</label><br>
        <input type="text" name="tytuł" required><br>
        <label>Godzina</label><br>
        <input type="time" name="godzina" required><br>
        <label>Opis</label><br>
        <textarea name="wpis_zad" required></textarea><br>
        <button type="submit" name="zapisz">Dodaj</button>
        <button type="button" onclick="zamknij()">Anuluj</button>
    </form>
</div>

<script>
    function otworzPopup(data) {
        var zalogowany = <?php echo $zalogowany ? 'true' : 'false'; ?>;
        if(!zalogowany) {
            alert("Zaloguj się, aby zarządzać swoimi zadaniami!");
            return;
        }
        document.getElementById('tlo').style.display = 'block';
        document.getElementById('popup').style.display = 'block';
        document.getElementById('data-span').innerHTML = data;
        document.getElementById('data-input').value = data;
    }
    function zamknij() {
        document.getElementById('tlo').style.display = 'none';
        document.getElementById('popup').style.display = 'none';
    }
</script>
</body>
</html>