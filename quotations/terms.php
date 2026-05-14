<?php
require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'];

// Get quotation
$stmt = $pdo->prepare("SELECT * FROM quotations WHERE id = :id");
$stmt->execute([':id' => $id]);
$q = $stmt->fetch();

// Get all terms - FIXED table name
$all_terms = $pdo->query("SELECT * FROM terms_conditions")->fetchAll();

// Save selected terms
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['terms'])) {
        foreach ($_POST['terms'] as $term_id) {
            $custom_content = $_POST['term_content_' . $term_id] ?? '';
            $stmt = $pdo->prepare("INSERT INTO quotation_terms (quotation_id, term_id, custom_content) VALUES (?, ?, ?)");
            $stmt->execute([$id, $term_id, $custom_content]);
        }
    }
    header("Location: print.php?id=" . $id);
    exit;
}

include '../includes/header.php';
?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>

    <div class="flex-grow-1 p-4" style="background:#f5f6fa; min-height:100vh;">
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Step Indicator -->
                <div class="d-flex justify-content-center mb-4">
                    <div class="step completed">
                        <div class="step-circle"><i class="fas fa-check"></i></div>
                        <small>Create</small>
                    </div>
                    <div class="step-divider"></div>
                    <div class="step completed">
                        <div class="step-circle"><i class="fas fa-check"></i></div>
                        <small>Add Items</small>
                    </div>
                    <div class="step-divider"></div>
                    <div class="step active">
                        <div class="step-circle">3</div>
                        <small>Terms</small>
                    </div>
                    <div class="step-divider"></div>
                    <div class="step">
                        <div class="step-circle">4</div>
                        <small>Print</small>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">
                            <i class="fas fa-gavel me-2" style="color: #4361ee;"></i>
                            Terms & Conditions
                        </h4>
                        <small class="text-muted">Step 3: Select terms for quotation #<?= htmlspecialchars($q['quotation_no']) ?></small>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php if(empty($all_terms)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-exclamation-circle fa-3x text-muted mb-3"></i>
                                    <p>No terms available. <a href="../terms/add.php">Add terms first</a></p>
                                </div>
                            <?php else: ?>
                                <?php foreach($all_terms as $term): ?>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="terms[]" 
                                                   value="<?= $term['id'] ?>" 
                                                   id="term_<?= $term['id'] ?>">
                                            <label class="form-check-label fw-bold" for="term_<?= $term['id'] ?>">
                                                <?= htmlspecialchars($term['title']) ?>
                                            </label>
                                        </div>
                                        <textarea name="term_content_<?= $term['id'] ?>" 
                                                  class="form-control mt-2" 
                                                  rows="3"><?= htmlspecialchars($term['description']) ?></textarea>
                                        <small class="text-muted">You can modify for this quotation only</small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="view.php?id=<?= $id ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Items
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Save & Continue <i class="fas fa-arrow-right ms-2"></i>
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
.step { text-align: center; padding: 0 10px; }
.step-circle {
    width: 35px; height: 35px; border-radius: 50%;
    background: #dee2e6; color: #6c757d;
    display: flex; align-items: center; justify-content: center;
    font-weight: bold; margin: 0 auto 5px;
}
.step.active .step-circle {
    background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); color: white;
}
.step.completed .step-circle {
    background: #28a745; color: white;
}
.step-divider {
    width: 40px; height: 2px; background: #dee2e6; margin-top: 17px;
}
.step small { color: #6c757d; font-size: 0.75rem; }
.step.active small { color: #4361ee; font-weight: 600; }
.step.completed small { color: #28a745; }
</style>

<?php include '../includes/footer.php'; ?>