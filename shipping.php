<?php
require_once 'config.php';
$page_title = 'Shipping Information - Nepal';
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Shipping Information</h1>
        <p>Delivery across Nepal with reliable shipping partners</p>
    </div>
</section>

<section class="shipping-info">
    <div class="container">
        <div class="shipping-content">
            <div class="shipping-section">
                <h2><i class="fas fa-shipping-fast"></i> Delivery Areas & Times</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-city"></i>
                        </div>
                        <h3>Kathmandu Valley</h3>
                        <p>Kathmandu, Lalitpur, Bhaktapur</p>
                        <span class="delivery-time">1-2 Business Days</span>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Major Cities</h3>
                        <p>Pokhara, Biratnagar, Birgunj, Bharatpur, etc.</p>
                        <span class="delivery-time">3-5 Business Days</span>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-mountain"></i>
                        </div>
                        <h3>Remote Areas</h3>
                        <p>Hilly and mountainous regions</p>
                        <span class="delivery-time">5-7 Business Days</span>
                    </div>
                </div>
            </div>

            <div class="shipping-section">
                <h2><i class="fas fa-money-bill-wave"></i> Shipping Costs</h2>
                <div class="simple-shipping-info">
                    <div class="shipping-card free-shipping">
                        <div class="shipping-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="shipping-details">
                            <h3>Free Shipping</h3>
                            <p>On all orders above Rs 5,000</p>
                            <span class="shipping-note">No hidden charges</span>
                        </div>
                    </div>
                    
                    <div class="shipping-card standard-shipping">
                        <div class="shipping-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="shipping-details">
                            <h3>Standard Shipping</h3>
                            <p>Flat rate of Rs150 for orders below Rs 5,000</p>
                            <span class="shipping-note">Applicable across Nepal</span>
                        </div>
                    </div>
                </div>

                <div class="shipping-examples">
                    <h4>Examples:</h4>
                    <div class="examples-grid">
                        <div class="example-card">
                            <div class="example-amount">Rs 3,000</div>
                            <div class="example-shipping">+ Rs 150 shipping</div>
                            <div class="example-total">Total: Rs 3,150</div>
                        </div>
                        <div class="example-card">
                            <div class="example-amount">Rs 4,500</div>
                            <div class="example-shipping">+ Rs 150 shipping</div>
                            <div class="example-total">Total: Rs 4,650</div>
                        </div>
                        <div class="example-card free-example">
                            <div class="example-amount">Rs 5,500</div>
                            <div class="example-shipping free">FREE shipping</div>
                            <div class="example-total">Total: Rs 5,500</div>
                        </div>
                        <div class="example-card free-example">
                            <div class="example-amount">Rs 8,000</div>
                            <div class="example-shipping free">FREE shipping</div>
                            <div class="example-total">Total: Rs 8,000</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="shipping-section">
                <h2><i class="fas fa-truck-loading"></i> Shipping Partners</h2>
                <div class="partners-grid">
                    <div class="partner-card">
                        <h4>Professional Couriers</h4>
                        <p>Reliable service across Nepal</p>
                    </div>
                    <div class="partner-card">
                        <h4>Parcel Nepal</h4>
                        <p>Specialized in fragile items</p>
                    </div>
                    <div class="partner-card">
                        <h4>City Express</h4>
                        <p>Fast delivery in urban areas</p>
                    </div>
                    <div class="partner-card">
                        <h4>Himalayan Express</h4>
                        <p>Remote area specialists</p>
                    </div>
                </div>
            </div>

            <div class="shipping-section">
                <h2><i class="fas fa-question-circle"></i> Frequently Asked Questions</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <h4>How do I get free shipping?</h4>
                        <p>Simply order products worth Rs 5,000 or more and shipping will be completely free. The discount is automatically applied at checkout.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Is shipping really Rs 150 for all orders below Rs5,000?</h4>
                        <p>Yes! Regardless of your location in Nepal, shipping costs only Rs 150 for orders below Rs5,000. No extra charges for remote areas.</p>
                    </div>
                    <div class="faq-item">
                        <h4>How do I track my order?</h4>
                        <p>You will receive a tracking number via SMS and email once your order is shipped. You can track it on our website or the courier company's website.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Do you deliver on weekends?</h4>
                        <p>Yes, we deliver on Saturdays. Sunday deliveries are available in Kathmandu Valley only.</p>
                    </div>
                    <div class="faq-item">
                        <h4>What if I'm not available for delivery?</h4>
                        <p>The courier will attempt delivery 3 times. After that, the package will be returned to our warehouse and you can reschedule delivery.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-header {
    background: linear-gradient(135deg, var(--primary-color), #2c3e50);
    color: white;
    padding: 60px 0;
    text-align: center;
}

.page-header h1 {
    margin-bottom: 10px;
    font-size: 2.5rem;
}

.shipping-info {
    padding: 60px 0;
}

.shipping-section {
    margin-bottom: 50px;
}

.shipping-section h2 {
    color: var(--primary-color);
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.info-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
    border-left: 4px solid var(--primary-color);
}

.info-icon {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 15px;
}

.info-card h3 {
    margin-bottom: 10px;
    color: #333;
}

.info-card p {
    color: #666;
    margin-bottom: 15px;
}

.delivery-time {
    background: var(--primary-color);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: bold;
}

.simple-shipping-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.shipping-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 20px;
    border-left: 4px solid var(--primary-color);
}

.shipping-card.free-shipping {
    border-left-color: #28a745;
    background: linear-gradient(135deg, #fff, #f8fff9);
}

.shipping-card.standard-shipping {
    border-left-color: #ffc107;
    background: linear-gradient(135deg, #fff, #fffbf0);
}

.shipping-icon {
    font-size: 2.5rem;
    color: var(--primary-color);
    flex-shrink: 0;
}

.shipping-card.free-shipping .shipping-icon {
    color: #28a745;
}

.shipping-card.standard-shipping .shipping-icon {
    color: #ffc107;
}

.shipping-details h3 {
    margin-bottom: 5px;
    color: #333;
}

.shipping-details p {
    color: #666;
    margin-bottom: 5px;
}

.shipping-note {
    font-size: 0.9rem;
    color: #888;
    font-style: italic;
}

.shipping-examples {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.shipping-examples h4 {
    margin-bottom: 20px;
    color: #333;
    text-align: center;
}

.examples-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.example-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    border: 2px solid #e9ecef;
}

.example-card.free-example {
    background: #d4edda;
    border-color: #28a745;
}

.example-amount {
    font-size: 1.3rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 8px;
}

.example-shipping {
    color: #666;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.example-shipping.free {
    color: #28a745;
    font-weight: bold;
}

.example-total {
    font-weight: bold;
    color: #333;
    font-size: 1.1rem;
}

.partners-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.partner-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-left: 4px solid var(--primary-color);
}

.partner-card h4 {
    color: #333;
    margin-bottom: 10px;
}

.faq-list {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.faq-item {
    padding: 25px;
    border-bottom: 1px solid #eee;
}

.faq-item:last-child {
    border-bottom: none;
}

.faq-item h4 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .simple-shipping-info {
        grid-template-columns: 1fr;
    }
    
    .shipping-card {
        flex-direction: column;
        text-align: center;
    }
    
    .examples-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>