
<html>
<head>
<title>GST Calculator</title>
</head>
<body>

<h2>GST Calculator</h2>

<table border="1" cellpadding="8">
<tr>
<th>Purchase Amount</th>
<th>GST Rate</th>
</tr>
<tr>
<td>Below 1000</td>
<td>5%</td>
</tr>
<tr>
<td>1000 - 5000</td>
<td>12%</td>
</tr>
<tr>
<td>Above 5000</td>
<td>18%</td>
</tr>
</table>

<br><br>

<form method="post">
Enter Purchase Amount:
<input type="number" name="amount" required>
<input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
$amount = $_POST['amount'];

if($amount < 1000)
{
$gst_rate = 5;
}
elseif($amount <= 5000)
{
$gst_rate = 12;
}
else
{
$gst_rate = 18;
}

$gst = $amount * $gst_rate / 100;
$final_amount = $amount + $gst;

echo "<h3>GST Details</h3>";
echo "Purchase Amount: Rs. " . $amount . "<br>";
echo "GST Rate: " . $gst_rate . "%<br>";
echo "GST Amount: Rs. " . $gst . "<br>";
echo "Final Amount: Rs. " . $final_amount;
}
?>

</body>
</html>