<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$conn = getConnection();
$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

$accounts = $conn->query("SELECT * FROM accounts WHERE user_id = $user_id");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $account = $_POST['account'];
    $amount = floatval($_POST['amount']);
    
    // Check balance
    $check = $conn->query("SELECT balance FROM accounts WHERE account_number = '$account'");
    $balance = $check->fetch_assoc()['balance'];
    
    if ($amount <= $balance) {
        $conn->query("UPDATE accounts SET balance = balance - $amount WHERE account_number = '$account'");
        $conn->query("INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, description) 
                     VALUES ('$account', NULL, $amount, 'withdrawal', 'Cash withdrawal')");
        $message = "Successfully withdrew ₨ " . number_format($amount, 2);
    } else {
        $error = "Insufficient balance!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Withdraw - HBL Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
        .container { margin-top: 50px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .card-header { background: linear-gradient(135deg, #1a472a, #2d6a4f); color: white; }
        .btn-danger { background: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-minus-circle me-2"></i> Withdraw Money</h4>
                    </div>
                    <div class="card-body">
                        <?php if($message): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label>Select Account</label>
                                <select name="account" class="form-control" required>
                                    <?php while($acc = $accounts->fetch_assoc()): ?>
                                    <option value="<?php echo $acc['account_number']; ?>">
                                        <?php echo $acc['account_number']; ?> (₨ <?php echo number_format($acc['balance'], 2); ?>)
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Amount</label>
                                <input type="number" name="amount" class="form-control" step="0.01" required>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Withdraw</button>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="dashboard.php">← Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>