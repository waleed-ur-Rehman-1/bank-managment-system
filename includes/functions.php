<?php
function generateAccountNumber() {
    return 'ACC' . time() . rand(100, 999);
}

function updateBalance($account_number, $amount, $operation = 'add') {
    $conn = getConnection();
    
    if ($operation === 'add') {
        $stmt = $conn->prepare("UPDATE accounts SET balance = balance + ? WHERE account_number = ?");
    } else {
        $stmt = $conn->prepare("UPDATE accounts SET balance = balance - ? WHERE account_number = ?");
    }
    
    $stmt->bind_param("ds", $amount, $account_number);
    return $stmt->execute();
}

function createTransaction($sender, $receiver, $amount, $type, $description = null) {
    $conn = getConnection();
    $reference_id = 'TXN' . time() . rand(1000, 9999);
    
    $stmt = $conn->prepare("INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, status, description, reference_id) VALUES (?, ?, ?, ?, 'completed', ?, ?)");
    $stmt->bind_param("ssdsss", $sender, $receiver, $amount, $type, $description, $reference_id);
    
    return $stmt->execute();
}

function getUserAccounts($user_id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE user_id = ? AND status = 'active'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getTotalBalance($user_id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT SUM(balance) as total FROM accounts WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'] ?? 0;
}

function getRecentTransactions($account_number, $limit = 10) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM transactions WHERE sender_account = ? OR receiver_account = ? ORDER BY created_at DESC LIMIT ?");
    $stmt->bind_param("ssi", $account_number, $account_number, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>