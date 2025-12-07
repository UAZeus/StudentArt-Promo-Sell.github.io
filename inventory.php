<?php
$allowed_roles = ['admin'];
?>

<?php
include('dbconfig.php');
include('header.php');
include('session.php');

// Only Administrator or Cashier can access
if ($usertype != 'admin' && $usertype != 'cashier') {
    echo "<h3 style='text-align:center; color:red;'>Access Denied: Administrators or Cashiers Only</h3>";
    exit;
}

// Fetch product list to populate Product dropdown (show pcode - productname)
$productList = $conn->query("SELECT productid, pcode, productname FROM product ORDER BY productname ASC");

// ===== ADD INVENTORY =====
if (isset($_POST['add_inventory'])) {
    $productid    = intval($_POST['productid']);
    $num_item     = intval($_POST['num_item']);
    $unit         = trim($_POST['unit']);
    $last_updated = trim($_POST['last_updated']);
    // status comes from select, but we'll override if qty <= 0
    $status_input = isset($_POST['status']) ? trim($_POST['status']) : '';

    // Auto-set status when qty <= 0
    $status = ($num_item <= 0) ? "Out of Stock" : ($status_input !== '' ? $status_input : 'Available');

    if (!empty($productid) && ($num_item !== null) && !empty($unit) && !empty($last_updated)) {
        $stmt = $conn->prepare("INSERT INTO inventory (productid, num_item, unit, last_updated, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $productid, $num_item, $unit, $last_updated, $status);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success text-center'>Inventory record added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger text-center'>Error: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='alert alert-danger text-center'>Please fill in all fields.</div>";
    }
}

// ===== DELETE INVENTORY =====
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM inventory WHERE inventoryid=$id");
    header("Location: inventory.php");
    exit;
}

// ===== UPDATE INVENTORY =====
if (isset($_POST['update_inventory'])) {
    $inventoryid  = intval($_POST['inventoryid']);
    $productid    = intval($_POST['productid']);
    $num_item     = intval($_POST['num_item']);
    $unit         = trim($_POST['unit']);
    $last_updated = trim($_POST['last_updated']);
    $status_input = isset($_POST['status']) ? trim($_POST['status']) : '';

    // Auto-set status when qty <= 0
    $status = ($num_item <= 0) ? "Out of Stock" : ($status_input !== '' ? $status_input : 'Available');

    $stmt = $conn->prepare("UPDATE inventory SET productid=?, num_item=?, unit=?, last_updated=?, status=? WHERE inventoryid=?");
    $stmt->bind_param("iisssi", $productid, $num_item, $unit, $last_updated, $status, $inventoryid);
    if ($stmt->execute()) {
        echo "<div class='alert alert-info text-center'>Inventory updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . htmlspecialchars($stmt->error) . "</div>";
    }
    $stmt->close();
}

// ===== EDIT INVENTORY =====
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $resultEdit = $conn->query("SELECT * FROM inventory WHERE inventoryid=$id");
    $editData = $resultEdit->fetch_assoc();
}

// ===== FETCH INVENTORY =====
$result = $conn->query("SELECT i.inventoryid, i.productid, i.num_item, i.unit, i.last_updated, i.status, p.pcode, p.productname
                        FROM inventory i
                        LEFT JOIN product p ON i.productid = p.productid
                        ORDER BY i.inventoryid DESC");
?>

<html>
    <head>
        <title>Inventory Management</title>
        <link href="css/inventory.css" rel="stylesheet">
        <link href="css/table.css" rel="stylesheet">
    </head>
    <body>
        <div class="container" style="margin-top:100px; max-width:1200px; text-align:center;">
            <!-- ===== ADD / EDIT FORM ===== -->
            <?php if ($editData) { ?>
                <div class="product-form">
                    <h2>Edit Inventory</h2>
                    <form method="POST" action="">
                        <input type="hidden" name="inventoryid" value="<?php echo $editData['inventoryid']; ?>">
                        <div class="form-row">
                            <!-- Product dropdown (selected product) -->
                            <select name="productid" required>
                                <option value="">Select Product</option>
                                <?php
                                // rewind product list result pointer
                                $productList->data_seek(0);
                                while ($prod = $productList->fetch_assoc()) {
                                    $sel = ($prod['productid'] == $editData['productid']) ? 'selected' : '';
                                    echo "<option value=\"{$prod['productid']}\" $sel>" . htmlspecialchars($prod['pcode'] . " - " . $prod['productname']) . "</option>";
                                }
                                ?>
                            </select>

                            <input type="number" name="num_item" placeholder="Quantity" value="<?php echo $editData['num_item']; ?>" required>

                            <!-- Unit dropdown -->
                            <select name="unit" required>
                                <option value="">Select Unit</option>
                                <option value="pcs" <?php if($editData['unit']=='pcs') echo 'selected'; ?>>Pieces (pcs)</option>
                                <option value="kg" <?php if($editData['unit']=='kg') echo 'selected'; ?>>Kilograms (kg)</option>
                                <option value="box" <?php if($editData['unit']=='box') echo 'selected'; ?>>Box</option>
                                <option value="pack" <?php if($editData['unit']=='pack') echo 'selected'; ?>>Pack</option>
                                <option value="bottle" <?php if($editData['unit']=='bottle') echo 'selected'; ?>>Bottle</option>
                            </select>

                            <input type="date" name="last_updated" placeholder="Last Updated" value="<?php echo $editData['last_updated']; ?>" required>

                            <!-- Status dropdown now clickable -->
                            <select name="status" required>
                                <option value="Available" <?php if($editData['status']=='Available') echo 'selected'; ?>>Available</option>
                                <option value="Low Stock" <?php if($editData['status']=='Low Stock') echo 'selected'; ?>>Low Stock</option>
                                <option value="Out of Stock" <?php if($editData['status']=='Out of Stock') echo 'selected'; ?>>Out of Stock</option>
                            </select>
                        </div>
                        <button type="submit" name="update_inventory">Update Inventory</button>
                        <a href="inventory.php" class="cancel-btn">Cancel</a>
                    </form>
                </div>
            <?php } else { ?>
                <div class="product-form">
                    <h2>Add Inventory</h2>
                    <form method="POST" action="">
                        <div class="form-row">
                            <!-- Product dropdown showing all products -->
                            <select name="productid" required>
                                <option value="">Select Product</option>
                                <?php
                                // rewind product list pointer (in case it was moved)
                                $productList->data_seek(0);
                                while ($prod = $productList->fetch_assoc()) {
                                    echo "<option value=\"{$prod['productid']}\">" . htmlspecialchars($prod['pcode'] . " - " . $prod['productname']) . "</option>";
                                }
                                ?>
                            </select>

                            <input type="number" name="num_item" placeholder="Quantity" required>

                            <!-- Unit dropdown -->
                            <select name="unit" required>
                                <option value="">Select Unit</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="kg">Kilograms (kg)</option>
                                <option value="box">Box</option>
                                <option value="pack">Pack</option>
                                <option value="bottle">Bottle</option>
                            </select>

                            <input type="date" name="last_updated" required>

                            <!-- Status dropdown (user selectable, but will be overridden if qty <= 0) -->
                            <select name="status" required>
                                <option value="Available">Available</option>
                                <option value="Low Stock">Low Stock</option>
                                <option value="Out of Stock">Out of Stock</option>
                            </select>
                        </div>
                        <button type="submit" name="add_inventory">Add Inventory</button>
                    </form>
                </div>
            <?php } ?>

            <!-- ===== INVENTORY TABLE ===== -->
            <?php if ($result && $result->num_rows > 0) { ?>
                <div class="product-table">
                    <h2>Inventory List</h2>
                    <table id="example">
                        <thead>
                            <tr>
                                <th>Inventory ID</th>
                                <th>Product (pcode - name)</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Last Updated</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $row['inventoryid']; ?></td>
                                    <td><?php echo htmlspecialchars(($row['pcode'] ? $row['pcode'] . ' - ' : '') . $row['productname']); ?></td>
                                    <td><?php echo $row['num_item']; ?></td>
                                    <td><?php echo $row['unit']; ?></td>
                                    <td><?php echo $row['last_updated']; ?></td>
                                    <td style="color:<?php echo ($row['status'] == 'Out of Stock') ? 'red' : 'green'; ?>;">
                                        <?php echo $row['status']; ?>
                                    </td>
                                    <td class="action-cell">
                                        <a href="?edit=<?php echo $row['inventoryid']; ?>" class="edit-btn">Edit</a>
                                        <a href="?delete=<?php echo $row['inventoryid']; ?>" onclick="return confirm('Delete this record?')" class="delete-btn">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <p>0 inventory records found.</p>
            <?php } ?>
        </div>
    </body>
<?php include('footer.php'); ?>
</html>
