<!DOCTYPE html>
<html>
<head>
    <title>Shopping Discount Calculator</title>
</head>
<body>

<h2>Shopping Discount Calculator</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Purchase Amount</th>
        <th>Discount</th>
    </tr>
    <tr>
        <td>5000 and above</td>
        <td>20%</td>
    </tr>
    <tr>
        <td>3000 - 4999</td>
        <td>10%</td>
    </tr>
    <tr>
        <td>1000 - 2999</td>
        <td>5%</td>
    </tr>
    <tr>
        <td>Below 1000</td>
        <td>0%</td>
    </tr>
</table>

<br>

<form method="post">
    Enter Shopping Amount:
    <input type="number" name="amount" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $amount = $_POST['amount'];

    if($amount >= 5000)
    {
        $discount = $amount * 20 / 100;
    }
    elseif($amount >= 3000)
    {
        $discount = $amount * 10 / 100;
    }
    elseif($amount >= 1000)
    {
        $discount = $amount * 5 / 100;
    }
    else
    {
        $discount = 0;
    }

    $final_amount = $amount - $discount;

    echo "<h3>Shopping Details</h3>";
    echo "Shopping Amount: Rs. " . $amount . "<br>";
    echo "Discount: Rs. " . $discount . "<br>";
    echo "Final Amount: Rs. " . $final_amount;
}
?>

</body>
</html>