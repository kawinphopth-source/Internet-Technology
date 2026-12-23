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

echo ($myage >= 20) ? "Welcome to the age of majority\n" : "You are no adult!\n";
if ($myage > 20 || $myage == 20) {
    echo 'Reaching the age of majority';
} elseif ($myage < 20) {
    echo 'Not reaching the age of majority';
} else {
    if ($myage != 20 && $myage < 0) {
        echo 'You are not human!';
    }
}
switch ($myage) {
    case "20":
        echo 'You reach the age of majority!';
        break;
    case "19":
        echo 'You will reach the age of majority in 1 year!';
        break;
    default:
        echo 'You are not in the age of 19 or 20!';
        break;
}
?>

</body>
</html>
