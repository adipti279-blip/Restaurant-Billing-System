<?php
if(isset($_POST['bill'])){
$name=$_POST['name'];
$num=$_POST['num'];
$items=array("Pizza"=>250,"Burger"=>200,"Pasta"=>300,"Sandwich"=>150,"Cold Drink"=>80,"Biryani"=>600);
$quantities=array("Pizza"=>$_POST['qty1'],"Burger"=>$_POST['qty2'],"Pasta"=>$_POST['qty3'],"Sandwich"=>$_POST['qty4'],"Cold Drink"=>$_POST['qty5'],"Biryani"=>$_POST['qty6']);
$total=0;

$qty1=$_POST['qty1'];
$qty2=$_POST['qty2'];
$qty3=$_POST['qty3'];
$qty4=$_POST['qty4'];
$qty5=$_POST['qty5'];
$qty6=$_POST['qty6'];

$pizza_total = 250 * $qty1;
$burger_total = 200 * $qty2;
$pasta_total = 300 * $qty3;
$sandwich_total = 150 * $qty4;
$drink_total = 80 * $qty5;
$biryani_total = 600 * $qty6;

foreach($items as $item=>$price){
$qty=$quantities[$item];
$amount=$price*$qty;
$total=$total+$amount;
}
if($total>7000){
	$discount=$total*0.25;
}
elseif($total>4000){
	$discount=$total*0.10;
}
elseif($total>2000){
	$discount=$total*0.05;
}
else{
	$discount=0;
}
$final_bill=$total-$discount;
echo"<h2>Bill Details</h2>";
echo"Customer Name:".$name."<br><br>";
echo"Mobile Number:".$num."<br><br>";
echo"Total Amount:".$total."<br><br>";
echo"Discount:".$discount."<br><br>";
echo"Final Bill Amount:",$final_bill."<br><br>";

$file=fopen("bill.txt","a");
$data="Customer Name:$name\n"."Mobile Number:$num\n"."Total Amount:$total\n"."Discount=$discount\n"."Final Bill Amount:$final_bill"."--------------------\n";
file_put_contents("bill.txt",$data,FILE_APPEND);

$csv_file=fopen("bill.csv","a");
fputcsv($csv_file,array($name,$num,$total,$discount,$final_bill));
fclose($csv_file);
}

?>

<html>

<head>
    <title>Bill Details</title>
</head>

<body>

<h2 align="center">BILL DETAILS</h2>

<table border="1" cellpadding="10" align="center">

    <tr>
        <th>Food Item</th>
        <th>Quantity</th>
        <th>Total Price</th>
    </tr>

    <tr>
        <td>Pizza</td>
        <td><?php echo $qty1; ?></td>
        <td><?php echo $pizza_total; ?></td>
    </tr>

    <tr>
        <td>Burger</td>
        <td><?php echo $qty2; ?></td>
        <td><?php echo $burger_total; ?></td>
    </tr>

    <tr>
        <td>Pasta</td>
        <td><?php echo $qty3; ?></td>
        <td><?php echo $pasta_total; ?></td>
    </tr>

    <tr>
        <td>Sandwich</td>
        <td><?php echo $qty4; ?></td>
        <td><?php echo $sandwich_total; ?></td>
    </tr>

    <tr>
        <td>Cold Drink</td>
        <td><?php echo $qty5; ?></td>
        <td><?php echo $drink_total; ?></td>
    </tr>

    <tr>
        <td>Biryani</td>
        <td><?php echo $qty6; ?></td>
        <td><?php echo $biryani_total; ?></td>
    </tr>


    <tr>
        <th colspan="2">Total Amount</th>
        <th><?php echo $total; ?></th>
    </tr>

    <tr>
        <th colspan="2">Discount</th>
        <th><?php echo $discount; ?></th>
    </tr>

    <tr>
        <th colspan="2">Final Bill</th>
        <th><?php echo $final_bill; ?></th>
    </tr>

</table>

</body>

</html>

