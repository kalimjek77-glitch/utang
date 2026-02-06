<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['add_debtor'])){
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $conn->query("
        INSERT INTO debtors (name,total_debt,created_at,status,user_id)
        VALUES ('$name','$amount','$date','not paid','$user_id')
    ");
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM debtors WHERE id=$id AND user_id='$user_id'");
}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $amount = $_POST['amount'];

    $conn->query("
        UPDATE debtors 
        SET name='$name', total_debt='$amount'
        WHERE id=$id AND user_id='$user_id'
    ");
}

if(isset($_POST['pay'])){
    $debtor_id = $_POST['debtor_id'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $conn->query("
        INSERT INTO payments (debtor_id,amount,payment_date)
        VALUES ('$debtor_id','$amount','$date')
    ");

    $debtor = $conn->query("
        SELECT total_debt FROM debtors 
        WHERE id=$debtor_id AND user_id='$user_id'
    ")->fetch_assoc();

    $new_debt = $debtor['total_debt'] - $amount;

    if($new_debt <= 0){
        $new_debt = 0;
        $status = 'paid';
    } else {
        $status = 'not paid';
    }

    $conn->query("
        UPDATE debtors 
        SET total_debt='$new_debt', status='$status'
        WHERE id=$debtor_id AND user_id='$user_id'
    ");
}

$debtors = $conn->query("
    SELECT * FROM debtors
    WHERE user_id='$user_id'
    ORDER BY id DESC
");

$unpaid_debtors = $conn->query("
    SELECT id, name, total_debt 
    FROM debtors
    WHERE status='not paid' AND user_id='$user_id'
    ORDER BY name ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Listahan sang Utang</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    padding: 0;
    background: url('utang.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma;
}

header {
    background: linear-gradient(90deg,  #2907c2cb, #65c7d88e);
    padding: 20px 30px;
    color: white;
    font-size: 2em;
    text-transform: uppercase;
    position: relative;
}

.logout-btn {
    position: absolute;
    right: 25px;
    top: 20px;
    background: #e53935;
    padding: 6px 14px;
    border-radius: 6px;
    color: white;
    font-weight: bold;
    font-size: 14px;
    text-decoration: none;
}
.logout-btn:hover { background: #c62828; }

footer {
    background: linear-gradient(90deg, #65c7d88e, #2907c2cb);
    padding: 15px;
    color: white;
    text-align: center;
    font-weight: bold;
    position: fixed;
    bottom: 0;
    width: 100%;
}

.container {
    max-width: 1100px;
    margin: 40px auto 80px;
    padding: 20px;
}

h3 {
    color: #ffffffff;
    margin-bottom: 15px;
}

form {
    background:  #ffffff88;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

form input, form select {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    flex: 1 1 200px;
}

button,
.btn-add,
.btn-edit,
.btn-delete,
.btn-view,
.btn-pay {
    padding: 10px 18px;
    border-radius: 10px;
    border: none;
    font-weight: bold;
    cursor: pointer;
    color: white;
    text-decoration: none !important;
}

.btn-add {
     background:#1e88e5;
     }
.btn-add:hover {
     background:#1565c0; 
        }

.btn-pay { 
    background:#8e24aa;
 }
.btn-pay:hover {
     background:#6a1b9a;
     }

.btn-edit {
    background:#ffa726;
 }
.btn-edit:hover {
    background:#fb8c00; 
}

.btn-delete {
     background:#ef5350;
    }
.btn-delete:hover { 
    background:#d32f2f;
}

.btn-view {
    background:#3949ab;
 }
.btn-view:hover { 
    background:#283593; 
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.51);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

table th {
    background: #1213589c;
    color: white;
    padding: 12px;
}

table td {
    padding: 12px;
}

table td:last-child {
    white-space: nowrap;
    vertical-align: top;
}

.badge {
    padding: 5px 10px;
    border-radius: 12px;
    font-weight: bold;
    color: white;
}

.paid {
     background: #4CAF50;
    }
.not-paid { 
    background: #FB8C00;
 }

.edit-form {
    display: none;
    margin-top: 5px;
    gap: 5px;
    flex-wrap: wrap;
}
</style>

<script>
function toggleEditForm(id){
    let form = document.getElementById("edit-form-" + id);
    form.style.display = (form.style.display === "flex") ? "none" : "flex";
}
</script>

</head>
<body>

<header>
    𝕃𝕀𝕊𝕋𝔸ℍ𝔸ℕ 𝕊𝔸ℕ𝔾 𝕌𝕋𝔸ℕ𝔾
    <a href="logout.php" class="logout-btn">Logout</a>
</header>

<div class="container">
    <h3>Add Debtor</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Debtor Name" required>
        <input type="number" step="0.01" name="amount" placeholder="Debt Amount" required>
        <input type="date" name="date" required>
        <button type="submit" name="add_debtor" class="btn-add">Add</button>
    </form>

    <h3>Debtors List</h3>
    <table>
        <tr>
            <th>Name</th>
            <th>Remaining Debt</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $debtors->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= number_format($row['total_debt'],2) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <span class="badge <?= $row['status']=='paid'?'paid':'not-paid' ?>">
                    <?= ucfirst($row['status']) ?>
                </span>
            </td>
            <td>

                <?php if($row['user_id'] == $user_id): ?>

                    <button type="button" onclick="toggleEditForm(<?= $row['id'] ?>)" class="btn-edit">Edit</button>
                    <a href="?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Delete this debtor?')">Delete</a>
                    <a href="view.php?id=<?= $row['id'] ?>" class="btn-view">View</a>

                    <form method="POST" id="edit-form-<?= $row['id'] ?>" class="edit-form">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="text" name="name" placeholder="New Name" required>
                        <input type="number" step="0.01" name="amount" placeholder="New Amount" required>
                        <button type="submit" name="update" class="btn-edit">Save</button>
                    </form>

                <?php else: ?>
                    N/A
                <?php endif; ?>

            </td>
        </tr>
        <?php endwhile; ?>

    </table>

    <h3>Make Payment</h3>
    <form method="POST">
        <select name="debtor_id" required>
            <option value="">Select Debtor</option>
            <?php while($d = $unpaid_debtors->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>">
                <?= $d['name'] ?> (Remaining: <?= number_format($d['total_debt'],2) ?>)
            </option>
            <?php endwhile; ?>
        </select>

        <input type="number" step="0.01" name="amount" placeholder="Payment Amount" required>
        <input type="date" name="date" required>

        <button type="submit" name="pay" class="btn-pay">Pay</button>
    </form>

</div>

<footer>Utang mo, bayadan mo</footer>

</body>
</html>
