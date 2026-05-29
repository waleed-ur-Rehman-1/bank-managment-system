<?php
require_once 'includes/auth.php';
requireLogin();

$user = getCurrentUser();
$accounts = getUserAccounts($_SESSION['user_id']);
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account_number = sanitizeInput($_POST['account_number']);
    $phone_number = sanitizeInput($_POST['phone_number']);
    $amount = floatval($_POST['amount']);
    
    if ($amount <= 0) {
        $error = 'Please enter a valid amount';
    } elseif ($amount > 50000) {
        $error = 'Maximum Easypaisa transfer limit is ₨ 50,000';
    } else {
        $conn = getConnection();
        
        // Check account balance
        $stmt = $conn->prepare("SELECT balance FROM accounts WHERE account_number = ? AND user_id = ?");
        $stmt->bind_param("si", $account_number, $_SESSION['user_id']);
        $stmt->execute();
        $account = $stmt->get_result()->fetch_assoc();
        
        if (!$account) {
            $error = 'Invalid account';
        } elseif ($account['balance'] < $amount) {
            $error = 'Insufficient balance';
        } else {
            $conn->begin_transaction();
            
            try {
                // Deduct from account
                $stmt = $conn->prepare("UPDATE accounts SET balance = balance - ? WHERE account_number = ?");
                $stmt->bind_param("ds", $amount, $account_number);
                $stmt->execute();
                
                // Record Easypaisa payment
                $transaction_ref = 'EP' . time() . rand(1000, 9999);
                $stmt = $conn->prepare("INSERT INTO easypaisa_payments (user_id, phone_number, amount, status, transaction_ref) VALUES (?, ?, ?, 'completed', ?)");
                $stmt->bind_param("isds", $_SESSION['user_id'], $phone_number, $amount, $transaction_ref);
                $stmt->execute();
                
                // Create transaction record
                $stmt = $conn->prepare("INSERT INTO transactions (sender_account, amount, transaction_type, status, reference_id, description) VALUES (?, ?, 'easypaisa', 'completed', ?, ?)");
                $description = "Easypaisa transfer to " . $phone_number;
                $stmt->bind_param("sdss", $account_number, $amount, $transaction_ref, $description);
                $stmt->execute();
                
                $conn->commit();
                $message = "Successfully sent ₨ " . number_format($amount, 2) . " to " . $phone_number . " via Easypaisa";
            } catch (Exception $e) {
                $conn->rollback();
                $error = 'Transaction failed. Please try again.';
            }
        }
    }
}
?>

<!-- HTML form for Easypaisa transfer similar to transfer.php -->