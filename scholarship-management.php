<?php
// scholarship-management.php
// Applications: Uses real DB data, not sample. "View Application" modal displays full details. No AJAX, all PHP and Bootstrap.

include 'db.php';

// Helper: fetch documents for a scholarship row (from JSON)
function getDocumentsDisplay($documents) {
    $docsArr = [];
    if ($documents) {
        $arr = json_decode($documents, true);
        if (is_array($arr)) {
            foreach ($arr as $doc) {
                if (isset($doc['name'])) {
                    $docsArr[] = htmlspecialchars($doc['name']);
                }
            }
        }
    }
    return implode(', ', $docsArr);
}

// Helper: fetch document uploads for an application (from JSON)
function getAppUploadsDisplay($uploads) {
    $html = '';
    $arr = json_decode($uploads, true);
    if ($arr && is_array($arr)) {
        foreach ($arr as $doc => $file) {
            $html .= '<li><strong>' . htmlspecialchars($doc) . ':</strong> ' .
                '<a href="uploads/' . htmlspecialchars($file) . '" target="_blank" style="color:#2563eb;">View</a></li>';
        }
    } else {
        $html = '<li>—</li>';
    }
    return $html;
}

// Handle scholarship CRUD/status
$successMsg = '';
$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add/Edit Scholarship
    if (isset($_POST['submit_scholarship'])) {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $title = trim($_POST['title']);
        $short_summary = trim($_POST['short_summary']);
        $description = trim($_POST['description']);
        $academic_level = trim($_POST['academic_level']);
        $field_of_study = trim($_POST['field_of_study']);
        $min_gpa = $_POST['min_gpa'] !== '' ? floatval($_POST['min_gpa']) : null;
        $residency = trim($_POST['residency']);
        $financial_need = $_POST['financial_need'];
        $open_date = $_POST['open_date'];
        $deadline_date = $_POST['deadline_date'];
        $docs = isset($_POST['documents']) ? $_POST['documents'] : [];
        $essay_prompt = trim($_POST['essay_prompt']);
        $documents = json_encode(array_map(fn($doc)=>["name"=>$doc], $docs));
        if ($id) {
            // Edit
            $stmt = $conn->prepare("UPDATE scholarships SET title=?, short_summary=?, description=?, academic_level=?, field_of_study=?, min_gpa=?, residency=?, financial_need=?, open_date=?, deadline_date=?, documents=?, essay_prompt=? WHERE id=?");
            $stmt->bind_param("sssssdssssssi", $title, $short_summary, $description, $academic_level, $field_of_study, $min_gpa, $residency, $financial_need, $open_date, $deadline_date, $documents, $essay_prompt, $id);
            $stmt->execute();
            $stmt->close();
            $successMsg = "Scholarship updated successfully!";
        } else {
            // Create
            $stmt = $conn->prepare("INSERT INTO scholarships (title, short_summary, description, academic_level, field_of_study, min_gpa, residency, financial_need, open_date, deadline_date, documents, essay_prompt) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssdssssss", $title, $short_summary, $description, $academic_level, $field_of_study, $min_gpa, $residency, $financial_need, $open_date, $deadline_date, $documents, $essay_prompt);
            $stmt->execute();
            $stmt->close();
            $successMsg = "Scholarship created successfully!";
        }
    }

    // Delete Scholarship
    if (isset($_POST['delete_scholarship'])) {
        $id = intval($_POST['delete_scholarship']);
        $conn->query("DELETE FROM scholarships WHERE id=$id");
        $successMsg = "Scholarship deleted successfully!";
    }

    // Update Application Status
    if (isset($_POST['update_status_id'], $_POST['update_status_value'])) {
        $id = intval($_POST['update_status_id']);
        $status = $_POST['update_status_value'];
        $stmt = $conn->prepare("UPDATE scholarship_applications SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
        $successMsg = "Application status updated!";
    }
}

// For display
$scholars = $conn->query("SELECT * FROM scholarships ORDER BY open_date DESC");
$applications = $conn->query("SELECT a.*, s.title as scholarship_title, s.essay_prompt FROM scholarship_applications a LEFT JOIN scholarships s ON a.scholarship_id = s.id ORDER BY FIELD(a.status,'Waiting','Denied','Approved'), a.submitted_at DESC");

// For Edit Modal
$editScholarship = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $result = $conn->query("SELECT * FROM scholarships WHERE id=$edit_id");
    $editScholarship = $result->fetch_assoc();
}

// For Application View Modal
$viewApplication = null;
if (isset($_GET['view_app_id'])) {
    $view_app_id = intval($_GET['view_app_id']);
    $result = $conn->query("SELECT a.*, s.title as scholarship_title, s.essay_prompt FROM scholarship_applications a LEFT JOIN scholarships s ON a.scholarship_id = s.id WHERE a.id=$view_app_id");
    $viewApplication = $result->fetch_assoc();
}

$activeMenu = 'scholarship';
include 'admin-header.php';
include 'admin-sidebar.php';
?>

<main id="mainContent" class="main-content" style="margin-left:250px; padding-top:70px; min-height:100vh;">
    <div class="container-xl py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="section-title">Scholarship Management</div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scholarshipModal">
                <i class="fa fa-plus"></i> Add Scholarship
            </button>
        </div>
        <?php if($successMsg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
        <?php endif; ?>
        <?php if($errorMsg): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
        <?php endif; ?>

        <!-- Scholarship List -->
        <div class="card p-4 mb-4">
            <h5 class="mb-3" style="color:#2563eb;font-weight:700;">Scholarship List</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-scholarship align-middle" id="scholarshipsTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Academic Level</th>
                            <th>Min GPA</th>
                            <th>Open Date</th>
                            <th>Deadline</th>
                            <th>Financial Need</th>
                            <th style="width:170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($sch = $scholars->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <span class="fw-semibold"><?=htmlspecialchars($sch['title'])?></span>
                                <div class="text-muted" style="font-size:13px;"><?=htmlspecialchars($sch['short_summary'])?></div>
                            </td>
                            <td><?=htmlspecialchars($sch['academic_level'])?></td>
                            <td><?=is_null($sch['min_gpa']) ? '-' : number_format($sch['min_gpa'],2)?></td>
                            <td><?=htmlspecialchars($sch['open_date'])?></td>
                            <td><?=htmlspecialchars($sch['deadline_date'])?></td>
                            <td>
                                <?php if($sch['financial_need']=='Yes'): ?>
                                    <span class="badge bg-success">Yes</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">No</span>
                                <?php endif;?>
                            </td>
                            <td>
                                <a href="?edit_id=<?=$sch['id']?>" class="btn btn-sm btn-edit btn-table me-2">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this scholarship?');">
                                    <input type="hidden" name="delete_scholarship" value="<?=$sch['id']?>">
                                    <button type="submit" class="btn btn-sm btn-delete btn-table">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile;?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Applications List (Real Data) -->
        <div class="card p-4 mb-4">
            <h5 class="mb-3" style="font-size:1.4rem; color:#0b3d91;">Applications</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-app align-middle" id="applicationsTable">
                    <thead>
                        <tr>
                            <th>Scholarship</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Academic Level</th>
                            <th>Submitted At</th>
                            <th>Status</th>
                            <th style="width:120px;">View</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($app = $applications->fetch_assoc()): ?>
                        <tr class="<?=strtolower($app['status'])?>">
                            <td><?=htmlspecialchars($app['scholarship_title'])?></td>
                            <td><?=htmlspecialchars($app['name'])?></td>
                            <td><?=htmlspecialchars($app['email'])?></td>
                            <td><?=htmlspecialchars($app['academic_level'])?></td>
                            <td><?=htmlspecialchars(date('d M Y H:i',strtotime($app['submitted_at'])))?></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="update_status_id" value="<?=$app['id']?>">
                                    <select name="update_status_value" class="form-select btn-status btn-sm <?=($app['status']=='Approved'?'btn-success':($app['status']=='Denied'?'btn-danger':'btn-warning'))?>" style="min-width:100px;" onchange="this.form.submit()">
                                        <option value="Approved" <?=($app['status']=='Approved'?'selected':'')?>>Approved</option>
                                        <option value="Denied" <?=($app['status']=='Denied'?'selected':'')?>>Denied</option>
                                        <option value="Waiting" <?=($app['status']=='Waiting'?'selected':'')?>>Waiting</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <a href="?view_app_id=<?=$app['id']?>" class="btn btn-sm btn-info">
                                    <i class="fa fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endwhile;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Modal for Add/Edit Scholarship -->
<div class="modal fade" id="scholarshipModal" tabindex="-1" aria-labelledby="scholarshipModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" autocomplete="off">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="scholarshipModalLabel"><?= $editScholarship ? 'Edit Scholarship' : 'Add Scholarship' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.location.href='scholarship-management.php'"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" value="<?= $editScholarship ? intval($editScholarship['id']) : '' ?>">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Title <span class="text-danger">*</span></label>
              <input type="text" name="title" class="form-control" required value="<?= $editScholarship ? htmlspecialchars($editScholarship['title']) : '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Short Summary <span class="text-danger">*</span></label>
              <input type="text" name="short_summary" class="form-control" maxlength="400" required value="<?= $editScholarship ? htmlspecialchars($editScholarship['short_summary']) : '' ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="2"><?= $editScholarship ? htmlspecialchars($editScholarship['description']) : '' ?></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label">Academic Level <span class="text-danger">*</span></label>
              <select name="academic_level" class="form-select" required>
                <option value="">Select</option>
                <?php
                $levels = ["High School","Undergraduate","Postgraduate","Diploma","Doctoral"];
                foreach($levels as $level) {
                    echo '<option'.($editScholarship && $editScholarship['academic_level']==$level ? ' selected':'').'>'.$level.'</option>';
                }
                ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Field of Study</label>
              <input type="text" name="field_of_study" class="form-control" placeholder="E.g. Engineering, Arts" value="<?= $editScholarship ? htmlspecialchars($editScholarship['field_of_study']) : '' ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Min GPA</label>
              <input type="number" step="0.01" min="0" max="10" name="min_gpa" class="form-control" placeholder="E.g. 7.5" value="<?= $editScholarship && $editScholarship['min_gpa']!==null ? floatval($editScholarship['min_gpa']) : '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Residency</label>
              <input type="text" name="residency" class="form-control" placeholder="E.g. Tamil Nadu" value="<?= $editScholarship ? htmlspecialchars($editScholarship['residency']) : '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Financial Need <span class="text-danger">*</span></label>
              <select name="financial_need" class="form-select" required>
                <option value="">Select</option>
                <option value="Yes" <?= $editScholarship && $editScholarship['financial_need']=='Yes' ? 'selected' : '' ?>>Yes</option>
                <option value="No" <?= $editScholarship && $editScholarship['financial_need']=='No' ? 'selected' : '' ?>>No</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Open Date <span class="text-danger">*</span></label>
              <input type="date" name="open_date" class="form-control" required value="<?= $editScholarship ? htmlspecialchars($editScholarship['open_date']) : '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Deadline Date <span class="text-danger">*</span></label>
              <input type="date" name="deadline_date" class="form-control" required value="<?= $editScholarship ? htmlspecialchars($editScholarship['deadline_date']) : '' ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Required Documents</label>
              <div class="d-flex flex-wrap gap-3 mb-2">
                <?php
                $docsList = ["Aadhaar Card","Income Certificate","Marksheet","Bank Passbook","Community Certificate","Passport Size Photo"];
                $selectedDocs = [];
                if($editScholarship && $editScholarship['documents']) {
                    $docArr = json_decode($editScholarship['documents'],true);
                    if(is_array($docArr)) {
                        foreach($docArr as $docObj) {
                            if(isset($docObj['name'])) $selectedDocs[] = $docObj['name'];
                        }
                    }
                }
                foreach($docsList as $doc) {
                    echo '<div class="form-check">';
                    echo '<input class="form-check-input" type="checkbox" value="'.htmlspecialchars($doc).'" name="documents[]" id="doc_'.strtolower(str_replace(' ','_',$doc)).'"'.(in_array($doc,$selectedDocs)?' checked':'').'>';
                    echo '<label class="form-check-label" for="doc_'.strtolower(str_replace(' ','_',$doc)).'">'.htmlspecialchars($doc).'</label>';
                    echo '</div>';
                }
                // Other docs
                $otherDocs = array_diff($selectedDocs, $docsList);
                foreach($otherDocs as $otherDoc) {
                    echo '<div class="input-group mb-2">';
                    echo '<input type="text" class="form-control" name="documents[]" value="'.htmlspecialchars($otherDoc).'" required>';
                    echo '<button type="button" class="btn btn-outline-danger" onclick="this.parentNode.remove()">Remove</button>';
                    echo '</div>';
                }
                ?>
              </div>
              <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addOtherDocInput()">Add Document</button>
            </div>
            <div class="col-12">
              <label class="form-label">Essay Prompt</label>
              <textarea name="essay_prompt" class="form-control" rows="2"><?= $editScholarship ? htmlspecialchars($editScholarship['essay_prompt']) : '' ?></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="submit_scholarship" class="btn btn-success"><?= $editScholarship ? 'Update' : 'Save' ?></button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Application Details Modal (Show if viewing application) -->
<?php if ($viewApplication): ?>
<div class="modal fade show" id="applicationDetailsModal" tabindex="-1" aria-labelledby="applicationDetailsModalLabel" aria-modal="true" role="dialog" style="display:block; background:rgba(0,0,0,0.5);">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="applicationDetailsModalLabel">Application Details</h5>
        <a href="scholarship-management.php" class="btn-close btn-close-white" aria-label="Close"></a>
      </div>
      <div class="modal-body" id="applicationDetailsBody" style="background:#f6f9fc;">
        <div class="row g-3">
            <div class="col-md-6">
                <strong>Name:</strong> <span><?= htmlspecialchars($viewApplication['name']) ?></span>
            </div>
            <div class="col-md-6">
                <strong>Email:</strong> <span><?= htmlspecialchars($viewApplication['email']) ?></span>
            </div>
            <div class="col-md-6">
                <strong>Mobile:</strong> <span><?= htmlspecialchars($viewApplication['mobile']) ?></span>
            </div>
            <div class="col-md-6">
                <strong>Academic Level:</strong> <span><?= htmlspecialchars($viewApplication['academic_level']) ?></span>
            </div>
            <div class="col-md-6">
                <strong>Scholarship:</strong> <span><?= htmlspecialchars($viewApplication['scholarship_title']) ?></span>
            </div>
            <div class="col-md-6">
                <strong>Submitted At:</strong> <span><?= htmlspecialchars(date('d M Y H:i',strtotime($viewApplication['submitted_at']))) ?></span>
            </div>
            <div class="col-12">
                <strong>Status:</strong> <span class="badge bg-<?=($viewApplication['status']=='Approved'?'success':($viewApplication['status']=='Denied'?'danger':'warning'))?>"><?= htmlspecialchars($viewApplication['status']) ?></span>
            </div>
            <div class="col-12 mt-2">
                <strong>Message:</strong>
                <div class="border rounded p-2 mb-2" style="background:#fff;"><?= htmlspecialchars($viewApplication['message']) ?></div>
            </div>
            <div class="col-12 mt-2">
                <strong>Required Documents:</strong>
                <ul style="padding-left:18px;"><?= getAppUploadsDisplay($viewApplication['document_uploads']) ?></ul>
            </div>
            <?php if ($viewApplication['essay_prompt']): ?>
            <div class="col-12 mt-2">
                <strong>Essay Prompt:</strong> <div class="fw-semibold"><?= htmlspecialchars($viewApplication['essay_prompt']) ?></div>
                <?php if ($viewApplication['essay_answer']): ?>
                <strong>Essay Answer:</strong>
                <div class="border rounded p-2 mt-1 mb-2" style="background:#fff;"><?= htmlspecialchars($viewApplication['essay_answer']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
      </div>
      <div class="modal-footer">
        <a href="scholarship-management.php" class="btn btn-outline-secondary">Close</a>
      </div>
    </div>
  </div>
</div>
<!-- Auto-scroll to modal on open -->
<script>window.onload = ()=>{document.body.classList.add('modal-open');}</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function addOtherDocInput() {
    var div = document.createElement('div');
    div.className = "input-group mb-2";
    div.innerHTML = `<input type="text" class="form-control" name="documents[]" placeholder="Other document name" required>
        <button type="button" class="btn btn-outline-danger" onclick="this.parentNode.remove()">Remove</button>`;
    var docWrap = document.querySelector('.modal-body .d-flex.flex-wrap');
    docWrap.parentElement.appendChild(div);
}
// Show modal if editing
<?php if($editScholarship): ?>
    document.addEventListener('DOMContentLoaded', function(){
        var modal = new bootstrap.Modal(document.getElementById('scholarshipModal'));
        modal.show();
    });
<?php endif; ?>
</script>