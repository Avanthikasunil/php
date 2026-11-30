<html>
<head>
<title>Cricket Details</title>
</head>
<body>
<h2>List of cricketers</h2>
<?php
$cricketer = array("VIRAT KOHLI", "M S DHONI", "SANJU SAMSON", "ROHIT SHARMA", "SACHIN DENDULKAR");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>cricketer Name</th>";
echo "</tr>";
for ($i = 0; $i < count($cricketer); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $cricketer[$i] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>