<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM quotations WHERE id=:id");
$stmt->execute([':id'=>$id]);
$q = $stmt->fetch();

$items = $pdo->query("SELECT * FROM items")->fetchAll();

include '../includes/header.php';
?>

<div class="d-flex">

<?php include '../includes/sidebar.php'; ?>

<div class="container-fluid p-4">

<h3>Quotation: <?= $q['quotation_no'] ?></h3>

<!-- BARCODE -->
<div class="card mb-3">
<div class="card-body">

<div class="row">

<div class="col-md-4 mb-2">
    <input type="text" id="barcode" class="form-control" placeholder="Scan / Enter Barcode">
</div>

<div class="col-md-4">
    <select id="item_id" class="form-control">
        <option value="">Select Item</option>

        <?php foreach($items as $i): ?>
            <option value="<?= $i['id'] ?>">
                <?= $i['name'] ?>
            </option>
        <?php endforeach; ?>

    </select>
</div>

<div class="col-md-2">
    <input type="number" id="qty" class="form-control" placeholder="Qty">
</div>

<div class="col-md-2">
    <input type="number" id="price" class="form-control" placeholder="Price">
</div>

<div class="col-md-12 mt-2">
    <button type="button" class="btn btn-success" onclick="addItem()">
        Add Item
    </button>
</div>

</div>

</div>
</div>

<!-- ITEM TABLE -->
<table class="table table-bordered">

<thead>
<tr>
    <th>Item</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
    <th>Action</th>
</tr>
</thead>

<tbody id="itemTable"></tbody>

</table>

<!-- TOTALS -->
<hr>

<div class="row">

    <div class="col-md-4">
        <h5>Subtotal: <span id="subtotal">0</span></h5>
    </div>

    <div class="col-md-4">
        <h5>GST Total: <span id="gst_total">0</span></h5>
    </div>

    <div class="col-md-4">
        <h4>Grand Total: <span id="grand_total">0</span></h4>
    </div>

</div>

<!-- FINAL BUTTON -->
<div class="mt-3">
    <button class="btn btn-primary" onclick="saveFinal()">
        Save Final Quotation
    </button>
      <a href="terms.php?id=<?= $q['id'] ?>" class="btn btn-info">
        <i class="fas fa-arrow-right me-2"></i>Next: Terms & Conditions
    </a>
</div>

</div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>

let quotation_id = <?= $q['id'] ?>;

// LOAD ITEMS
function loadItems(){
    $.ajax({
        url: "../ajax/get_items.php?quotation_id=" + quotation_id,
        type: "GET",
        cache: false,
        success: function(data){
            $("#itemTable").html(data);
        }
    });
}

// LOAD TOTALS
function loadTotals(){
    $.ajax({
        url: "../ajax/calculate_total.php?quotation_id=" + quotation_id,
        type: "GET",
        cache: false,
        dataType: "json",
        success: function(data){
            $("#subtotal").text(parseFloat(data.subtotal).toFixed(2));
            $("#gst_total").text(parseFloat(data.gst_total).toFixed(2));
            $("#grand_total").text(parseFloat(data.grand_total).toFixed(2));
        }
    });
}

// MASTER REFRESH
function refreshAll(){
    loadItems();
    loadTotals();
}

// INITIAL LOAD
$(document).ready(function(){
    refreshAll();
});

// ADD ITEM
function addItem(){
    var item_id = $("#item_id").val();
    var qty = $("#qty").val();
    var price = $("#price").val();

    if(item_id == "" || qty == "" || price == ""){
        alert("Please fill all fields: Item, Qty, and Price");
        return false;
    }

    $.ajax({
        url: "../ajax/add_item.php",
        type: "POST",
        data: {
            quotation_id: quotation_id,
            item_id: item_id,
            qty: qty,
            price: price
        },
        success: function(res){
            if(res.trim() == "success"){
                $("#item_id").val("");
                $("#qty").val("");
                $("#price").val("");
                $("#barcode").val("");
                refreshAll();
            } else {
                alert("Error adding item");
            }
        },
        error: function(xhr, status, error){
            console.error("Error:", error);
            alert("Failed to add item. Check console for details.");
        }
    });
}

// BARCODE SCAN
$("#barcode").on("keypress", function(e){
    if(e.which === 13){
        e.preventDefault();
        var barcode = $(this).val().trim();
        
        if(barcode == "") return;

        $.ajax({
            url: "../ajax/search_item.php",
            type: "POST",
            data: { barcode: barcode },
            success: function(res){
                var item = JSON.parse(res);
                
                if(item && item.id){
                    $("#item_id").val(item.id);
                    $("#price").val(item.sale_price);
                    $("#qty").val(1);
                    $("#barcode").val("");
                    $("#qty").focus();
                } else {
                    alert("Item not found with barcode: " + barcode);
                    $("#barcode").val("");
                }
            }
        });
    }
});

// AUTO FILL PRICE
$("#item_id").on("change", function(){
    var id = $(this).val();
    
    if(id == "") return;

    $.ajax({
        url: "../ajax/get_item.php",
        type: "POST",
        data: { id: id },
        success: function(res){
            var item = JSON.parse(res);
            
            if($("#price").val() == "" || $("#price").val() == "0"){
                $("#price").val(item.sale_price);
            }
        }
    });
});

// DELETE ITEM
function deleteItem(id){
    if(confirm("Remove this item?")){
        $.ajax({
            url: "../ajax/delete_item.php",
            type: "POST",
            data: { id: id },
            success: function(res){
                if(res.trim() == "deleted"){
                    refreshAll();
                }
            }
        });
    }
}

// SAVE FINAL
function saveFinal(){
    if(confirm("Save and finalize this quotation?")){
        $.ajax({
            url: "../ajax/save_final_total.php",
            type: "POST",
            data: { quotation_id: quotation_id },
            success: function(res){
                if(res.trim() == "saved"){
                    alert("Quotation saved successfully!");
                    window.location.href = "index.php";
                }
            }
        });
    }
}

</script>

<?php include '../includes/footer.php'; ?>