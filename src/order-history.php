<?php 
  include_once 'header.php';
?>

<!-- Page Content -->
<main class="w3-content" style="max-width:1000px">

<!-- Order History -->
<section class="w3-padding-64">
<h1 class="w3-center">Order History</h1>
<hr>

<!-- The following code was copied from "admin.php", then customized to fit the functionality (Adan Morones 12/4/2026) -->
<?php
require_once '../includes/db.inc.php';

$sql = "SELECT orderID, order_number, order_status, menu_items.itemID, itemName, itemPrice FROM orders INNER JOIN menu_items ON orders.itemID = menu_items.itemID WHERE orders.userID = " . $_SESSION["uid"] . " ORDER BY orderID DESC;";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)){
        $orders[] = $row; //stores all fetched data in a multidimensional array
    }
    
    $orderCount = 1;
    $orderCounter = $orders[0]['order_number']; //stores the latest order number in loop for counting unique orders
    $lastOrderId = 0; // will be used later in the itemized list section to prevent while loop from going beyond the end of the array and causing a null exception

    foreach($orders as $order){
        if($order['order_number'] !== $orderCounter){
            $orderCount++;
            $orderCounter = $order['order_number'];
        }
        $lastOrderId = $order['orderID'];
    }


    $arrayIndex = 0;
    for($x = 0; $x < $orderCount; $x++){
        //variables to be used in loop
        $currentOrder = $orders[$arrayIndex]['order_number'];
        $total = 0;

        //html
        echo "<div class=orderDisplay>";
        echo "<input type='hidden' name='orderNum' value='" . $orders[$arrayIndex]['order_number'] . "'>";
        echo "<div class='orderInfo'>";
        echo "<content>Your Order ID: " . $orders[$arrayIndex]['order_number'] . "</content>";

        //order status
        switch ($orders[$arrayIndex]['order_status']) {
            case "complete":
                echo "<content>Order in progress</content>";
                break;
            case "ready":
                echo "<content>Ready for pick up!</content>";
                break;
            case "closed":
                echo "<content>Order closed</content>";
                break;
            default:
                echo "<input type='button' class='w3-button w3-light-grey orderBtn' name='order' onclick='document.location=`your-order.php`' value='Complete your order'>";
        }

        echo "</div><hr>";
        echo "<div class='itemInfo'>";
        echo "<details>";
        echo "<summary>Expand itemized list</summary>";

        //itemized list
        while($orders[$arrayIndex]['order_number'] == $currentOrder){
            echo "<content>$" . $orders[$arrayIndex]['itemPrice'] . " - " . $orders[$arrayIndex]['itemName'] . "</content>";
            $total += $orders[$arrayIndex]['itemPrice'];
            if($orders[$arrayIndex]['orderID'] == $lastOrderId){
                break;
            }
            $arrayIndex++;
        }

        echo "</details><hr>";
        echo "<content>Total:<br>$" . $total . "</content>";
        echo "</div></div>";
    }
    
}

?>

</section>
</main>
</div>

<?php 
  include_once 'footer.php';
?>
