
<html>
<head>
<title>Celsius to Fahrenheit</title>
</head>
<body>

<h2>Temperature Converter</h2>

<form method="post">
Enter Celsius:
input type="number" name="celsius" step="any" required><br><br>

<input type="submit" name="submit" value="Convert">
</form>

<?php
if(isset($_POST['submit']))
{
$c = $_POST['celsius'];

$f = ($c * 9/5) + 32;

echo "<h3>Celsius = $c °C</h3>";
echo "<h3>Fahrenheit = $f °F</h3>";
}
?>

</body>
</html>