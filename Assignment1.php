<?php

echo "<h2>Question 1</h2>";

$age = 20;

if($age >= 18)
{
    echo "Login Accepted";
}
else
{
    echo "Login Rejected";
}

echo "<hr>";

echo "<h2>Question 2</h2>";

function operation($num1,$num2)
{
    echo "Multiplication = ".($num1*$num2)."<br>";
    echo "Difference = ".($num1-$num2)."<br>";

    if($num2 != 0)
    {
        echo "Division = ".($num1/$num2);
    }
    else
    {
        echo "Cannot divide by zero";
    }
}

operation(20,5);

echo "<hr>";

echo "<h2>Question 3</h2>";

function sumArray($arr)
{
    $sum = 0;

    foreach($arr as $value)
    {
        $sum += $value;
    }

    return $sum;
}

$numbers = array(10,20,30,40);

echo "Sum = ".sumArray($numbers);

echo "<hr>";

echo "<h2>Question 4</h2>";

$films = array("Fast","Predestination","Persuit","Prestige");
$keyword = "Prestige";

$found = false;

foreach($films as $film)
{
    if($film == $keyword)
    {
        echo "Yes";
        $found = true;
        break;
    }
}

if($found == false)
{
    echo "No";
}

echo "<hr>";
echo "<h2>Question 5</h2>";

function RouteBubble($arr)
{
    $n = count($arr);

    for($i=0; $i<$n-1; $i++)
    {
        for($j=0; $j<$n-$i-1; $j++)
        {
            if($arr[$j] > $arr[$j+1])
            {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j+1];
                $arr[$j+1] = $temp;
            }
        }
    }

    return $arr;
}

$data = array(5,2,8,1,9,4);

$result = RouteBubble($data);

foreach($result as $value)
{
    echo $value . " ";
}

echo "<hr>";

echo "<h2>Question 6</h2>";

$tests = array(5,4,9,3,1,7,5,8,6);

$max = $tests[0];

for($i=1; $i<count($tests); $i++)
{
    if($tests[$i] > $max)
    {
        $max = $tests[$i];
    }
}

echo "Max = ".$max;

echo "<hr>";

echo "<h2>Question 7</h2>";

$films = array("avatar","Prestige","avatar","Prestige");
$keyword = "avatar";

$count = 0;

foreach($films as $film)
{
    if($film == $keyword)
    {
        $count++;
    }
}

echo "Count = ".$count;

echo "<hr>";

echo "<h2>Question 8</h2>";

function RouteRandomPass($length)
{
    $characters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";

    $password = "";

    for($i=0; $i<$length; $i++)
    {
        $password .= $characters[rand(0, strlen($characters)-1)];
    }

    return $password;
}

echo RouteRandomPass(8);

echo "<hr>";
echo "<h2>Question 9</h2>";

$tests = array(1,"tariq",1.5,true,7,'s',false);

echo "<b>Using For Loop</b><br>";

for($i=0; $i<count($tests); $i++)
{
    if(is_bool($tests[$i]))
    {
        if($tests[$i] == true)
            echo "Yes";
        else
            echo "No";
    }
    else
    {
        echo $tests[$i];
    }

    echo "<br>";
}

echo "<br><b>Using While Loop</b><br>";

$i = 0;

while($i < count($tests))
{
    if(is_bool($tests[$i]))
    {
        if($tests[$i] == true)
            echo "Yes";
        else
            echo "No";
    }
    else
    {
        echo $tests[$i];
    }

    echo "<br>";
    $i++;
}

echo "<hr>";

echo "<h2>Question 10</h2>";

$tests = array(6,4,9,3,12,8,7);

sort($tests);

foreach($tests as $value)
{
    echo $value . " ";
}

echo "<hr>";

echo "<h2>Question 11</h2>";

$arr1 = array('a','b','c','d');
$arr2 = array('c','d','e','f');

foreach($arr1 as $value1)
{
    foreach($arr2 as $value2)
    {
        if($value1 == $value2)
        {
            echo $value1 . " ";
        }
    }
}

echo "<hr>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Question 12</title>
</head>
<body>

<h2>Question 12</h2>

<form method="POST">
    Product Price:
    <input type="text" name="price"><br><br>

    Quantity:
    <input type="text" name="qty"><br><br>

    <input type="submit" name="btn" value="Calculate">
</form>

<?php

if(isset($_POST["btn"]))
{
    $price = $_POST["price"];
    $qty = $_POST["qty"];

    if(!is_numeric($price) || !is_numeric($qty))
    {
        echo "Please enter numbers only.";
    }
    elseif($price < 0 || $qty < 0)
    {
        echo "Negative numbers are not allowed.";
    }
    else
    {
        $total = $price * $qty;

        if($total < 1000)
        {
            $discount = 10;
        }
        else
        {
            $discount = 15;
        }

        $discountValue = ($total * $discount) / 100;
        $finalPrice = $total - $discountValue;

        echo "<br>Total Before Discount = ".$total;
        echo "<br>Discount = ".$discount."%";
        echo "<br>Total After Discount = ".$finalPrice;
    }
}

?>

</body>
</html>