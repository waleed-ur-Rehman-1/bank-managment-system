<?php 
require_once 'includes/header.php';
?>

<!-- Spinner Loader -->
<div class="spinner-wrapper" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: white; display: flex; justify-content: center; align-items: center; z-index: 9999;">
    <div class="spinner" style="width: 50px; height: 50px; border: 3px solid #1a472a; border-top-color: #ffd700; border-radius: 50%; animation: spin 1s linear infinite;"></div>
</div>

<style>
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .hero-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #1a472a 0%, #2d6a4f 100%);
    }
    
    .feature-item {
        padding: 10px 0;
        font-size: 1.1rem;
    }
    
    .service-card {
        transition: all 0.3s ease;
    }
    
    .service-card:hover {
        transform: translateY(-10px);
    }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 reveal">
                <h1 class="display-3 fw-bold text-white mb-4">Welcome to<br><span style="color: #ffd700;">HBL Digital Bank</span></h1>
                <p class="lead text-white-50 mb-4">Experience the future of banking with our secure, fast, and user-friendly online banking system. Manage your finances anytime, anywhere.</p>
                <div class="d-flex gap-3">
                    <a href="register.php" class="btn btn-light btn-lg px-4 py-2 rounded-pill">Open Account</a>
                    <a href="login.php" class="btn btn-outline-light btn-lg px-4 py-2 rounded-pill">Login</a>
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <h3 class="mb-4" style="color: #1a472a;">Why Choose Us?</h3>
                        <div class="feature-list">
                            <div class="feature-item mb-3">
                                <i class="fas fa-shield-alt text-success me-3 fa-lg"></i>
                                <span>100% Secure Transactions</span>
                            </div>
                            <div class="feature-item mb-3">
                                <i class="fas fa-mobile-alt text-success me-3 fa-lg"></i>
                                <span>Mobile Banking & Easypaisa Integration</span>
                            </div>
                            <div class="feature-item mb-3">
                                <i class="fas fa-chart-line text-success me-3 fa-lg"></i>
                                <span>Real-time Account Management</span>
                            </div>
                            <div class="feature-item mb-3">
                                <i class="fas fa-headset text-success me-3 fa-lg"></i>
                                <span>24/7 Customer Support</span>
                            </div>
                            <div class="feature-item mb-3">
                                <i class="fas fa-clock text-success me-3 fa-lg"></i>
                                <span>Instant Money Transfer</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="container py-5">
    <div class="row text-center mb-5 reveal">
        <div class="col-12">
            <h2 class="display-5 fw-bold" style="color: #1a472a;">Our Services</h2>
            <p class="lead text-muted">Comprehensive banking solutions for all your needs</p>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4 reveal">
            <div class="card h-100 text-center p-4 service-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-university fa-4x" style="color: #1a472a;"></i>
                    </div>
                    <h4 class="mb-3">Account Management</h4>
                    <p class="text-muted">Open savings, current, or business accounts with ease. Manage all your accounts from one dashboard.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 reveal">
            <div class="card h-100 text-center p-4 service-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-exchange-alt fa-4x" style="color: #1a472a;"></i>
                    </div>
                    <h4 class="mb-3">Money Transfer</h4>
                    <p class="text-muted">Instant transfers between accounts. Send money to any bank account in seconds with zero fees.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 reveal">
            <div class="card h-100 text-center p-4 service-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-mobile-alt fa-4x" style="color: #1a472a;"></i>
                    </div>
                    <h4 class="mb-3">Easypaisa Integration</h4>
                    <p class="text-muted">Pay bills and transfer to mobile wallets. Seamless integration with Easypaisa for quick payments.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 reveal">
            <div class="card h-100 text-center p-4 service-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-chart-pie fa-4x" style="color: #1a472a;"></i>
                    </div>
                    <h4 class="mb-3">Financial Dashboard</h4>
                    <p class="text-muted">Track your spending, view analytics, and get insights into your financial health.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 reveal">
            <div class="card h-100 text-center p-4 service-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-file-invoice-dollar fa-4x" style="color: #1a472a;"></i>
                    </div>
                    <h4 class="mb-3">Bill Payments</h4>
                    <p class="text-muted">Pay electricity, gas, water, and internet bills directly from your account.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 reveal">
            <div class="card h-100 text-center p-4 service-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-history fa-4x" style="color: #1a472a;"></i>
                    </div>
                    <h4 class="mb-3">Transaction History</h4>
                    <p class="text-muted">View detailed transaction history with filters and download statements.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="container-fluid py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4 reveal">
                <div class="stat-card p-4">
                    <h2 class="display-4 fw-bold" style="color: #1a472a;">50K+</h2>
                    <p class="text-muted">Happy Customers</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 reveal">
                <div class="stat-card p-4">
                    <h2 class="display-4 fw-bold" style="color: #1a472a;">₨ 10B+</h2>
                    <p class="text-muted">Transactions Processed</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 reveal">
                <div class="stat-card p-4">
                    <h2 class="display-4 fw-bold" style="color: #1a472a;">24/7</h2>
                    <p class="text-muted">Customer Support</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 reveal">
                <div class="stat-card p-4">
                    <h2 class="display-4 fw-bold" style="color: #1a472a;">100%</h2>
                    <p class="text-muted">Secure Banking</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container py-5">
    <div class="row justify-content-center reveal">
        <div class="col-md-8 text-center">
            <div class="card bg-primary text-white border-0" style="background: linear-gradient(135deg, #1a472a, #2d6a4f);">
                <div class="card-body p-5">
                    <h3 class="mb-3">Ready to Get Started?</h3>
                    <p class="mb-4">Join thousands of satisfied customers who trust HBL Digital Bank for their financial needs.</p>
                    <a href="register.php" class="btn btn-light btn-lg px-5 rounded-pill">Open Account Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>