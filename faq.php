<?php
require_once 'config.php';
$page_title = 'FAQ - Nepal';
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Frequently Asked Questions</h1>
        <p>Find answers to common questions about our pottery shop</p>
    </div>
</section>

<section class="faq-page">
    <div class="container">
        <div class="faq-categories">
            <div class="category-nav">
                <button class="category-btn active" data-category="general">General</button>
                <button class="category-btn" data-category="ordering">Ordering</button>
                <button class="category-btn" data-category="shipping">Shipping</button>
                <button class="category-btn" data-category="returns">Returns</button>
                <button class="category-btn" data-category="payment">Payment</button>
            </div>

            <div class="faq-content">
                <!-- General FAQs -->
                <div class="faq-category active" id="general">
                    <h2>General Questions</h2>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Where is your pottery made?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>All our pottery is handmade by local Nepali artisans from various regions including Bhaktapur, Thimi, and Panauti. We support traditional craftsmanship while incorporating modern designs.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Are your products food-safe?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, all our pottery items that are intended for food use are made with food-safe glazes and materials. They are lead-free and microwave/dishwasher safe unless specified otherwise.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Do you offer custom orders?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes! We love creating custom pieces. You can contact us with your requirements, and we'll work with our artisans to create something special for you. Custom orders typically take 2-3 weeks.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ordering FAQs -->
                <div class="faq-category" id="ordering">
                    <h2>Ordering Process</h2>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>How do I place an order?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Simply browse our collection, add items to your cart, and proceed to checkout. You'll need to create an account or login, provide shipping details, and complete payment.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Can I modify or cancel my order?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>You can modify or cancel your order within 1 hour of placement by contacting our customer service. After that, orders enter processing and cannot be changed.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Do I need an account to order?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>While you can browse without an account, you'll need to create one to place an order. This helps us track your orders and provide better customer service.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping FAQs -->
                <div class="faq-category" id="shipping">
                    <h2>Shipping & Delivery</h2>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>How long does delivery take in Nepal?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Kathmandu Valley: 1-2 business days<br>
                                Major cities: 3-5 business days<br>
                                Remote areas: 5-7 business days</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>How are fragile items packaged?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>We use multiple layers of bubble wrap, cardboard dividers, and sturdy boxes. All fragile items are marked "HANDLE WITH CARE" and insured during transit.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Do you deliver to remote areas?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, we deliver across Nepal. Delivery to remote areas may take longer and have additional shipping charges. Contact us for specific locations.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Returns FAQs -->
                <div class="faq-category" id="returns">
                    <h2>Returns & Exchanges</h2>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>What is your return policy?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>We offer 30-day returns for most items in original condition. Custom items and personalized pieces cannot be returned. Shipping costs are non-refundable.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>What if my item arrives damaged?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Contact us immediately with photos of the damaged item and packaging. We'll arrange a replacement or refund and handle the insurance claim with the courier.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>How long do refunds take?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Refunds are processed within 3-5 business days after we receive and inspect the returned item. Bank transfers may take additional 2-3 days.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment FAQs -->
                <div class="faq-category" id="payment">
                    <h2>Payment Methods</h2>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>What payment methods do you accept?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>We accept:<br>
                                • Credit/Debit Cards (Visa, MasterCard)<br>
                                • eSewa<br>
                                • Khalti<br>
                                • Bank Transfer<br>
                                • Cash on Delivery (Kathmandu Valley only)</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Is cash on delivery available?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, Cash on Delivery is available for orders within Kathmandu Valley. A small processing fee may apply for COD orders.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Is my payment information secure?</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Absolutely! We use SSL encryption and partner with secure payment gateways. We never store your complete payment information on our servers.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-prompt">
            <div class="contact-card">
                <h3>Still have questions?</h3>
                <p>Our customer service team is here to help you</p>
                <div class="contact-actions">
                    <a href="contact.php" class="btn btn-primary">
                        <i class="fas fa-envelope"></i> Contact Us
                    </a>
                    <a href="tel:+977-1-4567890" class="btn btn-outline">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.faq-page {
    padding: 60px 0;
}

.category-nav {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.category-btn {
    background: white;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
    padding: 12px 24px;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
}

.category-btn:hover,
.category-btn.active {
    background: var(--primary-color);
    color: white;
}

.faq-category {
    display: none;
}

.faq-category.active {
    display: block;
}

.faq-category h2 {
    color: var(--primary-color);
    margin-bottom: 30px;
    text-align: center;
}

.faq-items {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: white;
    border-radius: 10px;
    margin-bottom: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.faq-question {
    padding: 20px 25px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease;
}

.faq-question:hover {
    background: #f8f9fa;
}

.faq-question h3 {
    margin: 0;
    color: #333;
    font-size: 1.1rem;
}

.faq-question i {
    color: var(--primary-color);
    transition: transform 0.3s ease;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 25px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item.active .faq-answer {
    padding: 0 25px 25px 25px;
    max-height: 500px;
}

.faq-answer p {
    margin: 0;
    color: #666;
    line-height: 1.6;
}

.contact-prompt {
    margin-top: 60px;
    text-align: center;
}

.contact-card {
    background: linear-gradient(135deg, var(--primary-color), #2c3e50);
    color: white;
    padding: 50px;
    border-radius: 15px;
    max-width: 600px;
    margin: 0 auto;
}

.contact-card h3 {
    margin-bottom: 10px;
    font-size: 1.8rem;
}

.contact-card p {
    margin-bottom: 30px;
    opacity: 0.9;
}

.contact-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .category-nav {
        flex-direction: column;
        align-items: center;
    }
    
    .category-btn {
        width: 200px;
    }
    
    .faq-question {
        padding: 15px 20px;
    }
    
    .faq-question h3 {
        font-size: 1rem;
    }
    
    .contact-card {
        padding: 30px 20px;
    }
    
    .contact-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .contact-actions .btn {
        width: 200px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category switching
    const categoryBtns = document.querySelectorAll('.category-btn');
    const categories = document.querySelectorAll('.faq-category');
    
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update active button
            categoryBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Show selected category
            categories.forEach(cat => cat.classList.remove('active'));
            document.getElementById(category).classList.add('active');
        });
    });
    
    // FAQ accordion
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', function() {
            const isActive = item.classList.contains('active');
            
            // Close all items
            faqItems.forEach(i => i.classList.remove('active'));
            
            // Open clicked item if it wasn't active
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>