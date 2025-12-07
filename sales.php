<?php
require_once("header.php");
?>

<html>
    <head>
        <title>Sales</title>
        <link href="css/saless.css" rel="stylesheet">
        <link href="css/table.css" rel="stylesheet">
    </head>
    <body>
        <div class="container filter-bg">
            <h2>Sales Transaction</h2>

            <form method="POST" action="">
                <div class="form-row">
                    <label>Product:</label>
                    <select name="pid" required>
                        <option value="">Select product</option>
                    </select>
                    <label>Quantity:</label>
                    <input type="text" name="qty" placeholder="Enter qty" required>
                    <input type="submit" name="add" value="Add Item">
                </div>
            </form>

            <h3>Current Items</h3>
            <table class="table table-hover table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                            <tr>
                                <td>hmm</td>
                                <td>hmm</td>
                                <td>hmm</td>
                                <td>hmm</td>
                                <td>hmm</td>
                            </tr>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No items added yet.</td>
                        </tr>
                </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end">Total:</td>
                            <td>50000</td>
                        </tr>
                    </tfoot>
            </table>

            <form method="POST" action="">
                <div style="text-align:right; margin-top:10px;">
                    <label><b>Total:</b></label>
                    <input type="text" name="total" value="hmm">
                    <input type="submit" name="save_sale" value="Save Sale">
                </div>
            </form>

            <div class="history">
            <table id="example" class="table table-hover table-striped align-middle">
                <thead>
                    <tr>
                        <th>Sales ID</th>
                        <th>OR Number</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>QR Code</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                            <tr>
                                <td>sales></td>
                                <td>sales></td>
                                <td>sales></td>
                                <td>sales></td>
                                <td>sales></td>
                                <td><img src='iasdasd'></td>
                                <td class="action-icons">
                                    <a href="view_sale.php" title="View" class="view">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No sales history found.</td>
                        </tr>
                </tbody>
            </table>
            </div>
        </div>
    </body>
</html>
