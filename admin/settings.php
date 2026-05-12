<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key !== 'submit') {
            $stmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
    }
    setFlashMessage('Settings saved successfully', 'success');
    redirect('settings.php');
}

// Get current settings
$settings_array = [];
$settings = $db->query("SELECT * FROM site_settings")->fetchAll();
foreach ($settings as $setting) {
    $settings_array[$setting['setting_key']] = $setting['setting_value'];
}

$page_title = 'Site Settings';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h1>Site Settings</h1>
        <p>Manage your website configuration and preferences</p>
    </div>

    <form method="POST" class="settings-form">
        <!-- General Settings -->
        <div class="settings-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <div>
                    <h3>General Settings</h3>
                    <p>Basic website information and contact details</p>
                </div>
            </div>
            
            <div class="settings-grid">
                <div class="setting-group">
                    <label class="setting-label">
                        <span class="label-text">Site Name</span>
                        <span class="label-hint">Display name of your website</span>
                    </label>
                    <input type="text" name="site_name" class="setting-input" 
                           value="<?php echo htmlspecialchars($settings_array['site_name'] ?? ''); ?>"
                           placeholder="Enter site name">
                </div>

                <div class="setting-group">
                    <label class="setting-label">
                        <span class="label-text">Site Email</span>
                        <span class="label-hint">Primary contact email address</span>
                    </label>
                    <input type="email" name="site_email" class="setting-input" 
                           value="<?php echo htmlspecialchars($settings_array['site_email'] ?? ''); ?>"
                           placeholder="contact@example.com">
                </div>

                <div class="setting-group">
                    <label class="setting-label">
                        <span class="label-text">Site Phone</span>
                        <span class="label-hint">Contact phone number</span>
                    </label>
                    <input type="tel" name="site_phone" class="setting-input" 
                           value="<?php echo htmlspecialchars($settings_array['site_phone'] ?? ''); ?>"
                           placeholder="+1 (555) 123-4567">
                </div>
            </div>
        </div>

        <!-- Shipping Settings -->
        <div class="settings-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <div>
                    <h3>Shipping Settings</h3>
                    <p>Configure shipping costs and free shipping options</p>
                </div>
            </div>
            
            <div class="settings-grid">
                <div class="setting-group">
                    <label class="setting-label">
                        <span class="label-text">Shipping Cost (₨)</span>
                        <span class="label-hint">Standard shipping charge</span>
                    </label>
                    <div class="input-with-symbol">
                        <span class="input-symbol">₨</span>
                        <input type="number" name="shipping_cost" class="setting-input" 
                               value="<?php echo htmlspecialchars($settings_array['shipping_cost'] ?? '150'); ?>"
                               min="0" step="10">
                    </div>
                </div>

                <div class="setting-group">
                    <label class="setting-label">
                        <span class="label-text">Free Shipping Threshold (₨)</span>
                        <span class="label-hint">Minimum order amount for free shipping</span>
                    </label>
                    <div class="input-with-symbol">
                        <span class="input-symbol">₨</span>
                        <input type="number" name="free_shipping_threshold" class="setting-input" 
                               value="<?php echo htmlspecialchars($settings_array['free_shipping_threshold'] ?? '5000'); ?>"
                               min="0" step="100">
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Gateway Settings -->
        <div class="settings-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div>
                    <h3>Payment Gateway Settings</h3>
                    <p>Configure payment gateway credentials</p>
                </div>
            </div>
            
            <div class="settings-grid">
                <div class="setting-group">
                    <label class="setting-label">
                        <span class="label-text">eSewa Merchant ID</span>
                        <span class="label-hint">Your eSewa merchant identifier</span>
                    </label>
                    <input type="text" name="esewa_merchant_id" class="setting-input" 
                           value="<?php echo htmlspecialchars($settings_array['esewa_merchant_id'] ?? ''); ?>"
                           placeholder="EPAYTEST">
                </div>

                <div class="setting-group">
                    <label class="setting-label">
                        <span class="label-text">Khalti Public Key</span>
                        <span class="label-hint">Your Khalti merchant public key</span>
                    </label>
                    <input type="text" name="khalti_public_key" class="setting-input" 
                           value="<?php echo htmlspecialchars($settings_array['khalti_public_key'] ?? ''); ?>"
                           placeholder="test_public_key_...">
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="submit" name="submit" class="btn btn-primary btn-large">
                <i class="fas fa-save"></i>
                Save All Settings
            </button>
            <button type="reset" class="btn btn-secondary">
                <i class="fas fa-undo"></i>
                Reset Changes
            </button>
        </div>
    </form>
</div>

<style>
.settings-form {
    display: flex;
    flex-direction: column;
    gap: 2rem;
    max-width: 100%;
}

.settings-section {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
    overflow: hidden;
}

.section-header {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.section-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
    font-size: 1.25rem;
}

.section-header h3 {
    margin: 0 0 0.25rem 0;
    font-size: 1.25rem;
    font-weight: 600;
}

.section-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    padding: 2rem;
}

.setting-group {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.setting-label {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.label-text {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.95rem;
}

.label-hint {
    color: #6c757d;
    font-size: 0.85rem;
    line-height: 1.4;
}

.setting-input {
    padding: 0.875rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.2s ease;
    background: #fff;
    width: 100%;
    box-sizing: border-box;
}

.setting-input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.setting-input::placeholder {
    color: #adb5bd;
}

.input-with-symbol {
    position: relative;
    display: flex;
    align-items: center;
}

.input-symbol {
    position: absolute;
    left: 1rem;
    color: #6c757d;
    font-weight: 600;
    z-index: 1;
}

.input-with-symbol .setting-input {
    padding-left: 2.5rem;
}

/* Number input specific styles */
.setting-input[type="number"] {
    -moz-appearance: textfield;
}

.setting-input[type="number"]::-webkit-outer-spin-button,
.setting-input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
    justify-content: flex-start;
    padding: 1.5rem 0;
    border-top: 1px solid #e9ecef;
    margin-top: 1rem;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.75rem;
    border: none;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: inherit;
}

.btn-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    box-shadow: 0 2px 4px rgba(52, 152, 219, 0.2);
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .settings-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
        padding: 1.5rem;
    }
    
    .section-header {
        padding: 1.25rem 1.5rem;
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
    
    .section-icon {
        align-self: center;
    }
    
    .form-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .settings-grid {
        padding: 1rem;
    }
    
    .section-header {
        padding: 1rem 1.25rem;
    }
    
    .section-header h3 {
        font-size: 1.1rem;
    }
    
    .section-header p {
        font-size: 0.85rem;
    }
}

/* Animation for save button */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.btn-primary:active {
    animation: pulse 0.3s ease;
}

/* Focus states for accessibility */
.setting-input:focus-visible {
    outline: 2px solid #3498db;
    outline-offset: 2px;
}

.btn:focus-visible {
    outline: 2px solid #3498db;
    outline-offset: 2px;
}
</style>

<?php include 'includes/admin_footer.php'; ?>