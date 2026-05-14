<?php
require '../includes/auth_check.php';
require '../config/database.php';

$customers = $pdo->query("SELECT * FROM customers ORDER BY name")->fetchAll();
include '../includes/header.php';
?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>

    <div class="flex-grow-1 p-4" style="background:#f5f6fa; min-height:100vh;">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Step Indicator -->
                <div class="d-flex justify-content-center mb-4">
                    <div class="step active">
                        <div class="step-circle">1</div>
                        <small>Create</small>
                    </div>
                    <div class="step-divider"></div>
                    <div class="step">
                        <div class="step-circle">2</div>
                        <small>Add Items</small>
                    </div>
                    <div class="step-divider"></div>
                    <div class="step">
                        <div class="step-circle">3</div>
                        <small>Terms</small>
                    </div>
                    <div class="step-divider"></div>
                    <div class="step">
                        <div class="step-circle">4</div>
                        <small>Save</small>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">
                            <i class="fas fa-file-invoice me-2" style="color: #4361ee;"></i>
                            Create New Quotation
                        </h4>
                        <small class="text-muted">Step 1: Select customer and set quotation details</small>
                    </div>
                    <div class="card-body">
                        <form action="save.php" method="POST">
                            
                            <!-- CUSTOMER -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Select Customer *
                                </label>
                                <select name="customer_id" class="form-select" required>
                                    <option value="">-- Choose Customer --</option>
                                    <?php foreach($customers as $c): ?>
                                        <option value="<?= $c['id'] ?>">
                                            <?= htmlspecialchars($c['name']) ?> 
                                            <?= !empty($c['phone']) ? '- ' . htmlspecialchars($c['phone']) : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- DATES -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-calendar-alt me-2"></i>Quotation Date *
                                    </label>
                                    <input type="date" 
                                           name="quotation_date" 
                                           class="form-control" 
                                           value="<?= date('Y-m-d') ?>" 
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-hourglass-end me-2"></i>Validity Date *
                                    </label>
                                    <input type="date" 
                                           name="validity_date" 
                                           class="form-control" 
                                           min="<?= date('Y-m-d') ?>" 
                                           required>
                                </div>
                            </div>

                            <!-- NOTES -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-sticky-note me-2"></i>Notes
                                </label>
                                <textarea name="notes" 
                                          class="form-control" 
                                          rows="3" 
                                          placeholder="Any additional notes or special instructions..."></textarea>
                            </div>

                            <hr>

                            <!-- BUTTONS -->
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Quotations
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Continue <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.step {
    text-align: center;
    padding: 0 10px;
}
.step-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #dee2e6;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin: 0 auto 5px;
}
.step.active .step-circle {
    background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
    color: white;
}
.step-divider {
    width: 40px;
    height: 2px;
    background: #dee2e6;
    margin-top: 17px;
}
.step small {
    color: #6c757d;
    font-size: 0.75rem;
}
.step.active small {
    color: #4361ee;
    font-weight: 600;
}
</style>

<?php include '../includes/footer.php'; ?>