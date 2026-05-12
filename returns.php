<?php
require_once 'config.php';
$page_title = 'Returns & Refunds - Nepal';
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Returns & Refunds</h1>
        <p>Easy returns and quick refunds for your satisfaction</p>
    </div>
</section>

<section class="returns-info">
    <div class="container">
        <div class="returns-content">
            <div class="returns-section">
                <h2><i class="fas fa-undo-alt"></i> Return Policy</h2>
                <div class="policy-cards">
                    <div class="policy-card">
                        <div class="policy-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <h3>30-Day Return Window</h3>
                        <p>You can return most items within 30 days of delivery</p>
                    </div>
                    
                    <div class="policy-card">
                        <div class="policy-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h3>Original Condition</h3>
                        <p>Items must be unused and in original packaging</p>
                    </div>
                    
                    <div class="policy-card">
                        <div class="policy-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <h3>Tags Attached</h3>
                        <p>All original tags and labels must be intact</p>
                    </div>
                </div>
            </div>

            <div class="returns-section">
                <h2><i class="fas fa-exchange-alt"></i> Return Process</h2>
                <div class="process-steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Request Return</h4>
                            <p>Login to your account and request return from order history</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Get Approval</h4>
                            <p>We'll approve your return within 24 hours</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Package Item</h4>
                            <p>Pack the item securely in original packaging</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h4>Schedule Pickup</h4>
                            <p>We'll arrange free pickup from your location</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">5</div>
                        <div class="step-content">
                            <h4>Receive Refund</h4>
                            <p>Get refund within 3-5 business days after inspection</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="returns-section">
                <h2><i class="fas fa-money-bill-wave"></i> Refund Policy</h2>
                <div class="refund-info">
                    <div class="refund-card">
                        <h3>Refund Methods</h3>
                        <ul>
                            <li><strong>Bank Transfer:</strong> Refund to your bank account (3-5 business days)</li>
                            <li><strong>eSewa/Khalti:</strong> Instant refund to your digital wallet</li>
                            <li><strong>Store Credit:</strong> Immediate credit for future purchases</li>
                        </ul>
                    </div>
                    <div class="refund-card">
                        <h3>Deductions</h3>
                        <ul>
                            <li>Original shipping charges are non-refundable</li>
                            <li>Return shipping is free for defective/wrong items</li>
                            <li>Restocking fee may apply for opened items</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="returns-section">
                <h2><i class="fas fa-times-circle"></i> Non-Returnable Items</h2>
                <div class="non-returnable">
                    <div class="non-returnable-item">
                        <i class="fas fa-times"></i>
                        <span>Customized or personalized items</span>
                    </div>
                    <div class="non-returnable-item">
                        <i class="fas fa-times"></i>
                        <span>Damaged due to customer misuse</span>
                    </div>
                    <div class="non-returnable-item">
                        <i class="fas fa-times"></i>
                        <span>Items without original packaging</span>
                    </div>
                    <div class="non-returnable-item">
                        <i class="fas fa-times"></i>
                        <span>Perishable goods</span>
                    </div>
                </div>
            </div>

            <div class="contact-support">
                <h3>Need Help with Returns?</h3>
                <p>Contact our customer support team</p>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+977-1-4567890</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>returns@pottershop.com.np</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>9:00 AM - 6:00 PM, Sun-Fri</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.returns-info {
    padding: 60px 0;
}

.returns-section {
    margin-bottom: 50px;
}

.returns-section h2 {
    color: var(--primary-color);
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.policy-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.policy-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
    border-top: 4px solid var(--primary-color);
}

.policy-icon {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 15px;
}

.policy-card h3 {
    margin-bottom: 10px;
    color: #333;
}

.process-steps {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.step {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee;
}

.step:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.step-number {
    background: var(--primary-color);
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 20px;
    flex-shrink: 0;
}

.step-content h4 {
    color: #333;
    margin-bottom: 5px;
}

.refund-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.refund-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.refund-card h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
}

.refund-card ul {
    list-style: none;
    padding: 0;
}

.refund-card li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.refund-card li:last-child {
    border-bottom: none;
}

.non-returnable {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.non-returnable-item {
    display: flex;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.non-returnable-item:last-child {
    border-bottom: none;
}

.non-returnable-item i {
    color: #e74c3c;
    margin-right: 15px;
    font-size: 1.2rem;
}

.contact-support {
    background: linear-gradient(135deg, var(--primary-color), #2c3e50);
    color: white;
    padding: 40px;
    border-radius: 10px;
    text-align: center;
    margin-top: 50px;
}

.contact-support h3 {
    margin-bottom: 10px;
}

.contact-info {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

@media (max-width: 768px) {
    .step {
        flex-direction: column;
        text-align: center;
    }
    
    .step-number {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .contact-info {
        flex-direction: column;
        gap: 20px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>