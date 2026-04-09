<?php
// 1. Pobieranie parametrów z URL lub ustawienie domyślnych (dzisiejsza data)
$month = isset($_GET['m']) ? (int)$_GET['m'] : date('m');
$year  = isset($_GET['y']) ? (int)$_GET['y'] : date('Y');

// Zabezpieczenie zakresu miesięcy
if ($month < 1) { $month = 12; $year--; }
if ($month > 12) { $month = 1; $year++; }

// 2. Przygotowanie danych o miesiącu
$firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
$numberDays = date('t', $firstDayOfMonth);
$dateComponents = getdate($firstDayOfMonth);

$monthName = $dateComponents['month']; 
$dayOfWeek = $dateComponents['wday']; // 0 (niedziela) do 6 (sobota)

// Polskie nazwy miesięcy
$monthsPl = [
    1 => 'Styczeń', 'Luty', 'Marzec', 'Kwiecień', 'Maj', 'Czerwiec',
    'Lipiec', 'Sierpień', 'Wrzesień', 'Październik', 'Listopad', 'Grudzień'
];

// Linki do nawigacji
$prevMonth = $month - 1;
$prevYear = $year;
$nextMonth = $month + 1;
$nextYear = $year;
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kalendarz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1><?php echo $monthsPl[(int)$month] . " " . $year; ?></h1>

    <form method="GET">
        <select name="m">
            <?php foreach($monthsPl as $num => $name): ?>
                <option value="<?php echo $num; ?>" <?php if($num == $month) echo 'selected'; ?>><?php echo $name; ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="y" value="<?php echo $year; ?>" min="1970" max="2100">
        
    </form>

    <div class="nav-links">
        <a href="?m=<?php echo $prevMonth; ?>&y=<?php echo $prevYear; ?>">&laquo; Poprzedni</a>
        <a href="?m=<?php echo date('m'); ?>&y=<?php echo date('Y'); ?>">Dzisiaj</a>
        <a href="?m=<?php echo $nextMonth; ?>&y=<?php echo $nextYear; ?>">Następny &raquo;</a>
    </div>

    <table class="calendar-table">
        <tr>
            <th>Nd</th><th>Pn</th><th>Wt</th><th>Śr</th><th>Czw</th><th>Pt</th><th>Sob</th>
        </tr>
        <tr>
            <?php
            // Puste miejsca
            for ($i = 0; $i < $dayOfWeek; $i++) {
                echo "<td></td>";
            }

            $currentDay = 1;
            while ($currentDay <= $numberDays) {
                if ($dayOfWeek == 7) {
                    $dayOfWeek = 0;
                    echo "</tr><tr>";
                }

                $isToday = ($currentDay == date('j') && $month == date('m') && $year == date('Y')) ? "class='today'" : "";
                
                echo "<td $isToday>$currentDay</td>";

                $currentDay++;
                $dayOfWeek++;
            }

            // Dopełnienie końca tabeli
            while ($dayOfWeek < 7 && $dayOfWeek != 0) {
                echo "<td></td>";
                $dayOfWeek++;
            }
            ?>
        </tr>
    </table>

</body>
</html>