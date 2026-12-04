<?php 
  include_once 'header.php';
?>

<!-- Page Content -->
<main class="w3-content" style="max-width:1000px">

<!-- Admin -->
<section class="w3-padding-64">
<h1 class="w3-center">Admin</h1>
<hr>

<?php
require_once '../includes/db.inc.php';

$sql = "SELECT * FROM orders INNER JOIN menu_items ON orders.itemID = menu_items.itemID INNER JOIN users ON orders.userID = users.userID WHERE order_status = 'complete' ORDER BY orderID DESC;";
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
        echo "<div class='orderInfo'>";
        echo "<content>order#" . $orders[$arrayIndex]['order_number'] . "</content>";
        echo "<content>" . $orders[$arrayIndex]['userName'] . "</content>";

        //order status
        switch ($orders[$arrayIndex]['order_status']) {
            case "complete":
                echo "<content>order in progress</content>";
                break;
            case "ready":
                echo "<content>ready for pick up!</content>";
                break;
            case "closed":
                echo "<content>order closed</content>";
                break;
            default:
                echo "<content>order error</content>";
        }

        echo "<content class='w3-button w3-light-grey'>mark ready for pickup</content>";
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

        echo "<hr>";
        echo "<content>$" . $total . "</content>";
        echo "</details></div></div>";
    }
    
}

?>

<!--

This is the prototype html for the loop: it is being kept for reference

<div class=orderDisplay>
    <div class='orderInfo'>
        <content>order#2</content>
        <content>username</content>
        <content>order in progress</content>
        <content class='w3-button w3-light-grey'>mark ready for pickup</content>
    </div>
    <hr>
    <div class='itemInfo'>
        <details>
            <summary>
                Expand itemized list
            </summary>
            <content>list item</content>
            <content>list item</content>
            <content>list item</content>
        </details>
    </div>
</div>
-->

</section>
</main>
</div>


<?php 
  include_once 'footer.php';
?>
