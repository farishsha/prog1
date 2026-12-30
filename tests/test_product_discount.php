<?php
 $prd_nm=$_POST["product_description"];
 $price=$_POST["list_price"];
 $disc_per=$_POST["discount_percent"];
 $dis_amt=($price*$dis_per)/100;
 $sub_tot=$price-$dis_amt;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Product Discount Calculator</title>
    <link rel="stylesheet" type="text/css" href="main.css" />
</head>
<body>
    <div id="content">
        <h1>Product Discount Calculator</h1>

        <label>Product Description:</label>
        <span><?php echo $prd_nm; ?></span><br />

        <label>List Price:</label>
        <span><?php echo $price; ?></span><br />

        <label>Standard Discount:</label>
        <span><?php echo $disc_per; ?></span><br />

        <label>Discount Amount:</label>
        <span><?php echo $dis_amt; ?></span><br />

        <label>Discount Price:</label>
        <span><?php echo $sub_tot; ?></span><br />

        

    </div>
</body>
</html>
