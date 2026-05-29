<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HBL Digital Bank - Secure Online Banking</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --hbl-primary: #1a472a;
            --hbl-secondary: #2d6a4f;
            --hbl-accent: #ffd700;
            --hbl-light: #f8f9fa;
            --hbl-dark: #212529;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            overflow-x: hidden;
        }
        
        /* Scroll Animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }
        
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            background: white;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.15);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--hbl-primary) !important;
        }
        
        .navbar-brand span {
            color: var(--hbl-accent);
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 70px;
            width: 280px;
            height: calc(100vh - 70px);
            background: white;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            z-index: 999;
            overflow-y: auto;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .sidebar-nav .nav-item {
            padding: 12px 25px;
            margin: 5px 0;
            transition: all 0.3s ease;
        }
        
        .sidebar-nav .nav-item:hover {
            background: rgba(26, 71, 42, 0.1);
        }
        
        .sidebar-nav .nav-item.active {
            background: var(--hbl-primary);
            border-left: 4px solid var(--hbl-accent);
        }
        
        .sidebar-nav .nav-item.active a {
            color: white;
        }
        
        .sidebar-nav .nav-item a {
            color: var(--hbl-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
        }
        
        .sidebar-nav .nav-item i {
            width: 24px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--hbl-primary), var(--hbl-secondary));
            color: white;
            padding: 20px;
            border: none;
        }
        
        .balance-card {
            background: linear-gradient(135deg, var(--hbl-primary), var(--hbl-secondary));
            color: white;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 25px;
        }
        
        /* Buttons */
        .btn-hbl {
            background: var(--hbl-primary);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-hbl:hover {
            background: var(--hbl-secondary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 71, 42, 0.3);
            color: white;
        }
        
        .btn-outline-hbl {
            border: 2px solid var(--hbl-primary);
            color: var(--hbl-primary);
            background: transparent;
            padding: 10px 25px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-hbl:hover {
            background: var(--hbl-primary);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Forms */
        .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--hbl-primary);
            box-shadow: 0 0 0 0.2rem rgba(26, 71, 42, 0.25);
        }
        
        /* Transaction List */
        .transaction-list {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .transaction-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .transaction-item:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }
        
        .transaction-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .transaction-icon.deposit {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .transaction-icon.withdrawal {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .transaction-icon.transfer {
            background: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .navbar-toggler {
                display: block;
            }
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
        }
        
        /* Loading Spinner */
        .spinner-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--hbl-primary);
            border-top-color: var(--hbl-accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>