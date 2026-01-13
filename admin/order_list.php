<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order List</title>
    <link rel="stylesheet" href="order-list.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 20px;
}

.container {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}

h2 {
    margin-bottom: 15px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #343a40;
    color: #fff;
}

th, td {
    padding: 12px;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

/* Payment Status */
.paid {
    color: #28a745;
    font-weight: bold;
}

.pending {
    color: #ffc107;
    font-weight: bold;
}

/* Order Status */
.delivered {
    color: #28a745;
    font-weight: bold;
}

.processing {
    color: #007bff;
    font-weight: bold;
}

.cancelled {
    color: #dc3545;
    font-weight: bold;
}

/* Buttons */
button {
    border: none;
    padding: 6px 10px;
    border-radius: 4px;
    cursor: pointer;
    color: #fff;
}

.view {
    background: #007bff;
}

.invoice {
    background: #6c757d;
}

    </style>
</head>
<body>

<div class="container">
    <h2>Order List</h2>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>#ORD1001</td>
                <td>Rahul Sharma</td>
                <td>06 Jan 2026</td>
                <td><span class="paid">Paid</span></td>
                <td><span class="delivered">Delivered</span></td>
                <td>₹2,499</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

            <tr>
                <td>#ORD1002</td>
                <td>Neha Verma</td>
                <td>05 Jan 2026</td>
                <td><span class="pending">Pending</span></td>
                <td><span class="processing">Processing</span></td>
                <td>₹1,199</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

            <tr>
                <td>#ORD1003</td>
                <td>Amit Patel</td>
                <td>04 Jan 2026</td>
                <td><span class="paid">Paid</span></td>
                <td><span class="cancelled">Cancelled</span></td>
                <td>₹3,750</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

           <tr>
                <td>#ORD1001</td>
                <td>Rahul Sharma</td>
                <td>06 Jan 2026</td>
                <td><span class="paid">Paid</span></td>
                <td><span class="delivered">Delivered</span></td>
                <td>₹2,499</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

            <tr>
                <td>#ORD1002</td>
                <td>Neha Verma</td>
                <td>05 Jan 2026</td>
                <td><span class="pending">Pending</span></td>
                <td><span class="processing">Processing</span></td>
                <td>₹1,199</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

            <tr>
                <td>#ORD1003</td>
                <td>Amit Patel</td>
                <td>04 Jan 2026</td>
                <td><span class="paid">Paid</span></td>
                <td><span class="cancelled">Cancelled</span></td>
                <td>₹3,750</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

            <tr>
                <td>#ORD1001</td>
                <td>Rahul Sharma</td>
                <td>06 Jan 2026</td>
                <td><span class="paid">Paid</span></td>
                <td><span class="delivered">Delivered</span></td>
                <td>₹2,499</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

            <tr>
                <td>#ORD1002</td>
                <td>Neha Verma</td>
                <td>05 Jan 2026</td>
                <td><span class="pending">Pending</span></td>
                <td><span class="processing">Processing</span></td>
                <td>₹1,199</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

            <tr>
                <td>#ORD1003</td>
                <td>Amit Patel</td>
                <td>04 Jan 2026</td>
                <td><span class="paid">Paid</span></td>
                <td><span class="cancelled">Cancelled</span></td>
                <td>₹3,750</td>
                <td>
                    <button class="view">View</button>
                    <button class="invoice">Invoice</button>
                </td>
            </tr>

        </tbody>
    </table>
</div>

</body>
</html>
