<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){
    die("Invalid debtor.");
}

$debtor_id = $_GET['id'];

$debtor = $conn->query("
    SELECT * FROM debtors 
    WHERE id='$debtor_id' AND user_id='$user_id'
")->fetch_assoc();

if(!$debtor){
    die("Debtor not found.");
}

$payments = $conn->query("
    SELECT * FROM payments 
    WHERE debtor_id='$debtor_id'
    ORDER BY payment_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment History</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: url('utang.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    padding: 0;
    color: #1a1a1a;
}

.container {
    max-width: 750px;
    margin: 50px auto;
    background: rgba(255,255,255,0.90);
    padding: 25px 30px;
    border-radius: 16px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.15);
}

h2 {
    text-align: center;
    color: #1a237e;
    margin-top: 0;
    font-size: 28px;
    letter-spacing: 1px;
}

h3 {
    text-align: center;
    color: #303f9f;
    margin-bottom: 8px;
}

.debtor-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #e8eaf6;
    padding: 15px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 16px;
}

.debtor-header .name {
    font-size: 20px;
    font-weight: bold;
    color: #1a237e;
}

.debtor-header .item strong {
    color: #1a237e;
}

.back-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #3949ab;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.2s;
}
.back-btn:hover {
    background: #283593;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 18px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

table th {
    background: #303f9f;
    color: white;
    padding: 12px;
    text-align: left;
    font-size: 15px;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    font-size: 15px;
}

table tr:hover {
    background: #f5f5f5;
}

.no-payments {
    text-align: center;
    padding: 15px;
    color: #555;
    font-style: italic;
}
</style>
</head>

<body>

<div class="container">

    <a href="dashboard.php" class="back-btn">← Back</a>

    <h2>Payment History</h2>

    <div class="debtor-header">
        <div class="name"><?= htmlspecialchars($debtor['name']) ?></div>

        <div class="item"><strong>Remaining:</strong> ₱<?= number_format($debtor['total_debt'],2) ?></div>

        <div class="item"><strong>Status:</strong> <?= ucfirst($debtor['status']) ?></div>
    </div>

    <h3>Payments</h3>

    <table>
        <tr>
            <th>Amount Paid</th>
            <th>Date Paid</th>
        </tr>

        <?php if($payments->num_rows > 0): ?>
            <?php while($p = $payments->fetch_assoc()): ?>
            <tr>
                <td>₱<?= number_format($p['amount'],2) ?></td>
                <td><?= $p['payment_date'] ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="2" class="no-payments">No payments yet</td>
            </tr>
        <?php endif; ?>
    </table>

</div>

</body>
</html>
