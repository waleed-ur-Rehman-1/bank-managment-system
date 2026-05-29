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

// Get user's accounts
$my_accounts = $conn->query("SELECT * FROM accounts WHERE user_id = $user_id AND status = 'active'");

// Get all other users' accounts for reference
$other_accounts = $conn->query("
    SELECT a.*, u.full_name, u.email 
    FROM accounts a 
    JOIN users u ON a.user_id = u.user_id 
    WHERE a.user_id != $user_id AND a.status = 'active'
");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $from_account = $_POST['from_account'];
    $to_account = $_POST['to_account'];
    $amount = floatval($_POST['amount']);
    $description = $_POST['description'] ?? 'Money transfer';
    
    if ($amount <= 0) {
        $error = "Please enter a valid amount";
    } elseif ($from_account == $to_account) {
        $error = "Cannot transfer to the same account";
    } else {
        // Check sender balance
        $check = $conn->query("SELECT balance, account_number FROM accounts WHERE account_number = '$from_account' AND user_id = $user_id");
        $sender = $check->fetch_assoc();
        
        if (!$sender) {
            $error = "Invalid sender account";
        } elseif ($sender['balance'] < $amount) {
            $error = "Insufficient balance! Your balance is ₨ " . number_format($sender['balance'], 2);
        } else {
            // Check if receiver account exists
            $receiver_check = $conn->query("SELECT account_number, user_id FROM accounts WHERE account_number = '$to_account' AND status = 'active'");
            $receiver = $receiver_check->fetch_assoc();
            
            if (!$receiver) {
                $error = "Receiver account not found or inactive";
            } else {
                // Start transaction
                $conn->begin_transaction();
                
                try {
                    // Deduct from sender
                    $conn->query("UPDATE accounts SET balance = balance - $amount WHERE account_number = '$from_account'");
                    
                    // Add to receiver
                    $conn->query("UPDATE accounts SET balance = balance + $amount WHERE account_number = '$to_account'");
                    
                    // Record transaction
                    $conn->query("INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, description) 
                                 VALUES ('$from_account', '$to_account', $amount, 'transfer', '$description')");
                    
                    $conn->commit();
                    $message = "✓ Successfully transferred ₨ " . number_format($amount, 2) . " to account $to_account";
                    
                    // Refresh accounts list
                    $my_accounts = $conn->query("SELECT * FROM accounts WHERE user_id = $user_id AND status = 'active'");
                } catch (Exception $e) {
                    $conn->rollback();
                    $error = "Transaction failed! Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transfer Money - HBL Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
        .container { margin-top: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .card-header { background: linear-gradient(135deg, #1a472a, #2d6a4f); color: white; border-radius: 15px 15px 0 0; padding: 15px 20px; }
        .btn-primary { background: #1a472a; border: none; }
        .btn-primary:hover { background: #2d6a4f; }
        .recipient-card { cursor: pointer; transition: all 0.3s; border: 2px solid transparent; }
        .recipient-card:hover { border-color: #1a472a; background: #f8f9fa; transform: translateY(-3px); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-exchange-alt me-2"></i> Transfer Money</h4>
                    </div>
                    <div class="card-body">
                        <?php if($message): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" id="transferForm">
                            <div class="mb-3">
                                <label><i class="fas fa-arrow-right-from-bracket me-2"></i> From Account</label>
                                <select name="from_account" class="form-control" required>
                                    <option value="">Select your account</option>
                                    <?php while($acc = $my_accounts->fetch_assoc()): ?>
                                    <option value="<?php echo $acc['account_number']; ?>">
                                        <?php echo $acc['account_number']; ?> - <?php echo ucfirst($acc['account_type']); ?> 
                                        (₨ <?php echo number_format($acc['balance'], 2); ?>)
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label><i class="fas fa-arrow-right-to-bracket me-2"></i> To Account Number</label>
                                <input type="text" name="to_account" id="to_account" class="form-control" 
                                       placeholder="Enter receiver's account number" required>
                                <small class="text-muted">Enter the account number you want to send money to</small>
                            </div>
                            
                            <div class="mb-3">
                                <label><i class="fas fa-money-bill-wave me-2"></i> Amount (PKR)</label>
                                <input type="number" name="amount" class="form-control" step="0.01" min="0.01" required>
                            </div>
                            
                            <div class="mb-3">
                                <label><i class="fas fa-comment me-2"></i> Description (Optional)</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Transfer reason"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i> Transfer Now
                            </button>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <a href="dashboard.php" class="text-decoration-none">← Back to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i> Available Recipients</h5>
                    </div>
                    <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                        <?php if($other_accounts->num_rows > 0): ?>
                            <div class="row g-2">
                                <?php while($recipient = $other_accounts->fetch_assoc()): ?>
                                <div class="col-md-12">
                                    <div class="recipient-card p-3 border rounded" onclick="selectRecipient('<?php echo $recipient['account_number']; ?>')">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong><i class="fas fa-user-circle"></i> <?php echo $recipient['full_name']; ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-envelope"></i> <?php echo $recipient['email']; ?>
                                                </small>
                                                <br>
                                                <small class="text-primary">
                                                    <i class="fas fa-credit-card"></i> Account: <?php echo $recipient['account_number']; ?>
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-success"><?php echo ucfirst($recipient['account_type']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No other users found to transfer to.</p>
                                <small>You can still transfer by entering any valid account number.</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function selectRecipient(accountNumber) {
            document.getElementById('to_account').value = accountNumber;
            document.getElementById('to_account').focus();
            // Scroll to form
            document.getElementById('transferForm').scrollIntoView({ behavior: 'smooth' });
        }
        
        // Quick fill for demo
        function fillDemoTransfer(account) {
            document.getElementById('to_account').value = account;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>