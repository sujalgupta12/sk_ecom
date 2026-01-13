<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
    <link rel="stylesheet" href="customers.css">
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

/* Table Styling */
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
    text-align: left;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

/* Customer Info */
.customer {
    display: flex;
    align-items: center;
    gap: 10px;
}

.customer img {
    border-radius: 50%;
}

/* Status */
.active {
    color: #28a745;
    font-weight: bold;
}

.blocked {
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

.block {
    background: #dc3545;
}

.unblock {
    background: #28a745;
}

    </style>
</head>
<body>

<div class="container">
    <h2>Customers List</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>#001</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Rahul Sharma
                </td>
                <td>rahul@gmail.com</td>
                <td>9876543210</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

            <tr>
                <td>#002</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Neha Verma
                </td>
                <td>neha@gmail.com</td>
                <td>9123456780</td>
                <td><span class="blocked">Blocked</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="unblock">Unblock</button>
                </td>
            </tr>

            <tr>
                <td>#003</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Amit Patel
                </td>
                <td>amit@gmail.com</td>
                <td>9988776655</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

            <tr>
                <td>#004</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Rahul Sharma
                </td>
                <td>rahul@gmail.com</td>
                <td>9876543210</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

            <tr>
                <td>#005</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Neha Verma
                </td>
                <td>neha@gmail.com</td>
                <td>9123456780</td>
                <td><span class="blocked">Blocked</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="unblock">Unblock</button>
                </td>
            </tr>

            <tr>
                <td>#006</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Amit Patel
                </td>
                <td>amit@gmail.com</td>
                <td>9988776655</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

            <tr>
                <td>#007</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Rahul Sharma
                </td>
                <td>rahul@gmail.com</td>
                <td>9876543210</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

            <tr>
                <td>#008</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Neha Verma
                </td>
                <td>neha@gmail.com</td>
                <td>9123456780</td>
                <td><span class="blocked">Blocked</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="unblock">Unblock</button>
                </td>
            </tr>

            <tr>
                <td>#009</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Amit Patel
                </td>
                <td>amit@gmail.com</td>
                <td>9988776655</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

            <tr>
                <td>#010</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Rahul Sharma
                </td>
                <td>rahul@gmail.com</td>
                <td>9876543210</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

            <tr>
                <td>#011</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Neha Verma
                </td>
                <td>neha@gmail.com</td>
                <td>9123456780</td>
                <td><span class="blocked">Blocked</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="unblock">Unblock</button>
                </td>
            </tr>

            <tr>
                <td>#012</td>
                <td class="customer">
                    <img src="https://via.placeholder.com/40">
                    Amit Patel
                </td>
                <td>amit@gmail.com</td>
                <td>9988776655</td>
                <td><span class="active">Active</span></td>
                <td>
                    <button class="view">View</button>
                    <button class="block">Block</button>
                </td>
            </tr>

        </tbody>
    </table>
</div>

</body>
</html>
