
<html>
<head>
<title>Employee Salary Calculator</title>
</head>
<body>

<h2>Employee Salary Calculator</h2>

<table border="1" cellpadding="8">
<tr>
<th>Salary Components</th>
<th>Percentage</th>
</tr>
<tr>
<td>HRA</td>
<td>20%</td>
</tr>
<tr>
<td>DA</td>
<td>10%</td>
</tr>
<tr>
<td>PF</td>
<td>5%</td>
</tr>
</table>

<br><br>

<form method="post">
Enter Employee Name:
<input type="text" name="ename" required>
<br><br>

Enter Basic Salary:
<input type="number" name="salary" required>
<br><br>

<input type="submit" name="submit" value="Calculate Salary">
</form>

<?php
if(isset($_POST['submit']))
{
$name = $_POST['ename'];
$basic = $_POST['salary'];

$hra = $basic * 20 / 100;
$da = $basic * 10 / 100;
$pf = $basic * 5 / 100;

$gross = $basic + $hra + $da;
$net_salary = $gross - $pf;

echo "<h3>Employee Salary Details</h3>";

echo "Employee Name: " . $name . "<br>";
echo "Basic Salary: Rs. " . $basic . "<br>";
echo "HRA: Rs. " . $hra . "<br>";
echo "DA: Rs. " . $da . "<br>";
echo "PF Deduction: Rs. " . $pf . "<br>";
echo "Gross Salary: Rs. " . $gross . "<br>";
echo "<b>Net Salary: Rs. " . $net_salary . "</b>";
}
?>

</body>
</html>