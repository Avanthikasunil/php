<!DOCTYPE html>
<html>
<head>
<title>Factorial Calculator</title>
</head>
<body>

<h2>Factorial Calculator</h2>

<form method="post">
Enter a Number:
<input type="number" name="num" min="0" required><br><br>

<input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
$n = $_POST['num'];
$fact = 1;

for($i = 1; $i <= $n; $i++)
{
$fact = $fact * $i;
}

echo "<h3>Number = $n</h3>";
echo "<h3>Factorial = $fact</h3>";
}
?>

</body>
</html>