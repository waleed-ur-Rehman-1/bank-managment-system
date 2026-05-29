<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$conn = getConnection();
$user_id = $_SESSION['user_id'];

// Get user info
$result = $conn->query("SELECT * FROM users WHERE user_id = $user_id");
$user = $result->fetch_assoc();

// Get user's accounts
$accounts = $conn->query("SELECT * FROM accounts WHERE user_id = $user_id");

// Get total balance
$balance_result = $conn->query("SELECT SUM(balance) as total FROM accounts WHERE user_id = $user_id");
$total_balance = $balance_result->fetch_assoc()['total'] ?? 0;

// Get user's account numbers for transaction query
$user_account_numbers = [];
$temp_accounts = $conn->query("SELECT account_number FROM accounts WHERE user_id = $user_id");
while($acc = $temp_accounts->fetch_assoc()) {
    $user_account_numbers[] = "'" . $acc['account_number'] . "'";
}

$account_list = implode(',', $user_account_numbers);

// Get recent transactions for user's accounts
$recent_transactions = [];
if (!empty($user_account_numbers)) {
    $recent_transactions_result = $conn->query("
        SELECT t.*, 
               a1.account_number as sender_acc,
               a2.account_number as receiver_acc,
               u1.full_name as sender_name,
               u2.full_name as receiver_name
        FROM transactions t
        LEFT JOIN accounts a1 ON t.sender_account = a1.account_number
        LEFT JOIN accounts a2 ON t.receiver_account = a2.account_number
        LEFT JOIN users u1 ON a1.user_id = u1.user_id
        LEFT JOIN users u2 ON a2.user_id = u2.user_id
        WHERE t.sender_account IN ($account_list) OR t.receiver_account IN ($account_list)
        ORDER BY t.created_at DESC LIMIT 10
    ");
    
    if ($recent_transactions_result) {
        while($row = $recent_transactions_result->fetch_assoc()) {
            $recent_transactions[] = $row;
        }
    }
}

// Get all accounts for reference (to show available recipients)
$all_accounts = $conn->query("
    SELECT a.*, u.full_name, u.email 
    FROM accounts a 
    JOIN users u ON a.user_id = u.user_id 
    WHERE a.user_id != $user_id AND a.status = 'active'
    LIMIT 10
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - HBL Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 30px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #1a472a !important;
        }
        
        .navbar-brand span {
            color: #ffd700;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 5px 15px;
            border-radius: 20px;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 70px;
            width: 260px;
            height: calc(100vh - 70px);
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            overflow-y: auto;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .nav-item {
            padding: 12px 25px;
            transition: all 0.3s;
        }
        
        .nav-item:hover {
            background: rgba(26, 71, 42, 0.1);
        }
        
        .nav-item.active {
            background: #1a472a;
            border-left: 4px solid #ffd700;
        }
        
        .nav-item.active a {
            color: white;
        }
        
        .nav-item a {
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 30px;
        }
        
        .balance-card {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        
        .card-header {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 15px 20px;
        }
        
        .btn-primary {
            background: #1a472a;
            border: none;
        }
        
        .btn-primary:hover {
            background: #2d6a4f;
        }
        
        .transaction-item {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .transaction-item:hover {
            background: #f8f9fa;
        }
        
        .amount-positive {
            color: #28a745;
            font-weight: bold;
        }
        
        .amount-negative {
            color: #dc3545;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid">
            <button class="btn btn-link d-md-none" onclick="toggleSidebar()" style="text-decoration: none;">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand" href="#">HBL <span>Digital</span></a>
            <div class="user-info">
                <i class="fas fa-user-circle me-2"></i>
                <span><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></span>
                <span class="text-muted mx-2">|</span>
                <small><?php echo htmlspecialchars($user['email'] ?? ''); ?></small>
                <a href="logout.php" class="btn btn-danger btn-sm ms-3">Logout</a>
            </div>
        </div>
    </nav>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-nav">
            <div class="nav-item active">
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="transfer.php">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Transfer Money</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="deposit.php">
                    <i class="fas fa-plus-circle"></i>
                    <span>Deposit</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="withdraw.php">
                    <i class="fas fa-minus-circle"></i>
                    <span>Withdraw</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <!-- Welcome Message -->
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Welcome <strong><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></strong>! You can transfer money to other users using their account numbers.
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="balance-card">
                        <h5>Total Balance</h5>
                        <h2>₨ <?php echo number_format($total_balance, 2); ?></h2>
                        <small>Across <?php echo $accounts ? $accounts->num_rows : 0; ?> accounts</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Quick Actions</h5>
                            <div class="d-grid gap-2">
                                <a href="transfer.php" class="btn btn-primary">Send Money</a>
                                <a href="deposit.php" class="btn btn-outline-success">Deposit</a>
                                <a href="withdraw.php" class="btn btn-outline-danger">Withdraw</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- User's Accounts -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-university me-2"></i> Your Accounts</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Account Number</th>
                                    <th>Type</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($accounts && $accounts->num_rows > 0): ?>
                                    <?php while($acc = $accounts->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($acc['account_number']); ?></strong></td>
                                        <td><?php echo ucfirst($acc['account_type']); ?></td>
                                        <td class="amount-positive">₨ <?php echo number_format($acc['balance'], 2); ?></td>
                                        <td><span class="badge bg-success"><?php echo $acc['status']; ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="copyToClipboard('<?php echo $acc['account_number']; ?>')">
                                                <i class="fas fa-copy"></i> Copy
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No accounts found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Available Recipients (Other Users) -->
            <?php if($all_accounts && $all_accounts->num_rows > 0): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i> Available Recipients (Other Users)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Account Number</th>
                                    <th>Account Holder</th>
                                    <th>Email</th>
                                    <th>Account Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($acc = $all_accounts->fetch_assoc()): ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars($acc['account_number']); ?></code></td>
                                    <td><?php echo htmlspecialchars($acc['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($acc['email']); ?></td>
                                    <td><?php echo ucfirst($acc['account_type']); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-success" onclick="copyToClipboard('<?php echo $acc['account_number']; ?>')">
                                            <i class="fas fa-copy"></i> Copy Account
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Recent Transactions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i> Recent Transactions</h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($recent_transactions)): ?>
                        <?php foreach($recent_transactions as $trans): ?>
                        <div class="transaction-item">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($trans['created_at'] ?? 'now')); ?></small>
                                </div>
                                <div class="col-md-4">
                                    <strong><?php echo ucfirst($trans['transaction_type'] ?? 'Unknown'); ?></strong>
                                    <br>
                                    <small>
                                        <?php if(isset($trans['sender_account']) && isset($trans['receiver_account']) && $trans['sender_account'] == $trans['receiver_account']): ?>
                                            Self transaction
                                        <?php elseif(isset($trans['sender_account']) && isset($trans['receiver_account'])): ?>
                                            From: <?php echo htmlspecialchars($trans['sender_account']); ?><br>
                                            To: <?php echo htmlspecialchars($trans['receiver_account']); ?>
                                        <?php elseif(isset($trans['sender_account'])): ?>
                                            From: <?php echo htmlspecialchars($trans['sender_account']); ?>
                                        <?php elseif(isset($trans['receiver_account'])): ?>
                                            To: <?php echo htmlspecialchars($trans['receiver_account']); ?>
                                        <?php else: ?>
                                            Transaction
                                        <?php endif; ?>
                                    </small>
                                </div>
                                <div class="col-md-3 text-end">
                                    <span class="<?php echo ($trans['transaction_type'] == 'deposit' || $trans['receiver_account']) ? 'amount-positive' : 'amount-negative'; ?>">
                                        <?php echo ($trans['transaction_type'] == 'deposit' || isset($trans['receiver_account'])) ? '+' : '-'; ?> 
                                        ₨ <?php echo number_format($trans['amount'] ?? 0, 2); ?>
                                    </span>
                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="badge bg-success"><?php echo $trans['status'] ?? 'completed'; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <p class="text-muted">No transactions yet</p>
                            <small>Make your first transfer to see transactions here</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('active');
            }
        }
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Account number copied: ' + text);
            }).catch(function() {
                alert('Could not copy. Please select and copy manually: ' + text);
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>