<!DOCTYPE html>
<html>
<body>

<?php
$a = 40;
$b = 10;
$c = 2;
$d = 6;
$e = 9;

$myage = ($a - $b) * $c / $d + $e;
echo 'Name: Kawinphop Surname: Thongprong ID:6830202531 Major: Science Year: 2';
echo " Age: {$myage}";

echo ($myage >= 20) ? "<br>Welcome to the age of majority\n" : "<br>You are no adult!\n";
if ($myage > 20 || $myage == 20) {
    echo '<br>Reaching the age of majority';
} elseif ($myage < 20) {
    echo '<br>Not reaching the age of majority';
} else {
    if ($myage != 20 && $myage < 0) {
        echo '<br>You are not human!';
    }
}
switch ($myage) {
    case "20":
        echo '<br>You reach the age of majority!';
        break;
    case "19":
        echo '<br>You will reach the age of majority in 1 year!';
        break;
    default:
        echo '<br>You are not in the age of 19 or 20!';
        break;
}
?>

</body>
</html>
