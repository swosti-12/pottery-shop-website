<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $issue_type = sanitize($_POST['issue_type']);
    $message = sanitize($_POST['message']);

    // Get database connection (PDO)
    $db = Database::getInstance()->getConnection();

    // Insert into database using PDO prepared statement
    $stmt = $db->prepare("
        INSERT INTO contact_messages 
        (first_name, last_name, email, issue_type, message)
        VALUES (:first_name, :last_name, :email, :issue_type, :message)
    ");

    $success = $stmt->execute([
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':email'      => $email,
        ':issue_type' => $issue_type,
        ':message'    => $message
    ]);

    if ($success) {
        setFlashMessage('Thank you for contacting us! We received your message.', 'success');
    } else {
        setFlashMessage('There was an error submitting your request. Please try again.', 'error');
    }

    redirect('contact.php');
}

$page_title = 'Contact Us';
include 'includes/header.php';
?>



<section class="contact-page">
    <div class="container">
        <div class="contact-layout">
            <div class="contact-info-section">
                <h2>Get in Touch</h2>
                <p class="contact-welcome">We'd like to hear from you!</p>
                <p class="contact-instruction">Have a question about our pottery or need help with an order? We're here to help!</p>
                <div class="contact-email">
                    <span class="email-label">Email:</span>
                    <a href="mailto:info@potteryhaven.com" class="email-link">info@potteryhaven.com</a>
                </div>
            </div>

            <div class="contact-form-container">
                <form method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="required-star">*</span></label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <!-- NEW ISSUE TYPE FIELD -->
                    <div class="form-group">
                        <label for="issue_type">Select Your Issue <span class="required-star">*</span></label>
                        <select id="issue_type" name="issue_type" required>
                            <option value="">-- Choose an Issue --</option>
                            <option value="Order Inquiry">Order Inquiry</option>
                            <option value="Product Information">Product Information</option>
                            <option value="Shipping & Delivery">Shipping & Delivery</option>
                            <option value="Return / Refund">Return / Refund</option>
                            <option value="Custom Pottery Request">Custom Pottery Request</option>
                            <option value="Website Issue">Website Issue</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>

                    <button type="submit" class="btn-contact-submit">Send</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.contact-page {
    padding: 80px 0;
    background: var(--background);
}

.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 60px;
    align-items: start;
}

.contact-info-section h2 {
    color: var(--primary-color);
    font-size: 3rem;
    margin-bottom: 30px;
    font-weight: 700;
    line-height: 1.1;
}

.contact-form-container {
    background: white;
    padding: 45px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.contact-form .form-group {
    margin-bottom: 25px;
}

.contact-form .form-group label {
    display: block;
    margin-bottom: 10px;
    color: var(--dark-color);
    font-weight: 600;
    font-size: 0.95rem;
}

.contact-form input,
.contact-form textarea,
.contact-form select {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    font-family: inherit;
    transition: all 0.3s;
    outline: none;
    background: white;
}

.contact-form select:focus,
.contact-form input:focus,
.contact-form textarea:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(160, 82, 45, 0.1);
}

.contact-form textarea {
    resize: vertical;
    min-height: 140px;
    line-height: 1.6;
}

.btn-contact-submit {
    width: 100%;
    padding: 14px 24px;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 10px;
}

.btn-contact-submit:hover {
    background: var(--secondary-color);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(160, 82, 45, 0.3);
}

@media (max-width: 968px) {
    .contact-layout {
        grid-template-columns: 1fr;
        gap: 50px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
