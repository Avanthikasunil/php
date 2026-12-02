
<html>
<head>
<title>Average of Three Numbers</title>
</head>
<body>

<h2>Average Calculator</h2>

<form method="post">
Enter First Number:
<input type="number" name="n1" required><br><br>

Enter Second Number:
<input type="number" name="n2" required><br><br>

Enter Third Number:
<input type="number" name="n3" required><br><br>

<input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
$a = $_POST['n1'];
$b = $_POST['n2'];
$c = $_POST['n3'];

$total = $a + $b + $c;
$average = $total / 3;

echo "<h3>Total = $total</h3>";
echo "<h3>Average = $average</h3>";
}
?>

</body>
</html>