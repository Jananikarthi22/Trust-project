<?php
$activeMenu = 'course';
include 'admin-header.php';
include 'admin-sidebar.php';
include 'db.php';

// Handle Add Department
if (isset($_POST['add_dept'])) {
    $category = $_POST['category'] ?? '';
    $name = trim($_POST['dept_name'] ?? '');
    if ($category && $name) {
        $stmt = $conn->prepare("INSERT INTO departments (category, name) VALUES (?, ?)");
        $stmt->bind_param("ss", $category, $name);
        $stmt->execute();
        $stmt->close();
        echo "<script>window.location='course-management.php';</script>";
        exit;
    }
}

// Handle Edit Department
if (isset($_POST['edit_dept'])) {
    $dept_id = intval($_POST['dept_id']);
    $name = trim($_POST['dept_name'] ?? '');
    $category = $_POST['category'] ?? '';
    if ($name && $category) {
        $stmt = $conn->prepare("UPDATE departments SET name=?, category=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $category, $dept_id);
        $stmt->execute();
        $stmt->close();
        echo "<script>window.location='course-management.php';</script>";
        exit;
    }
}

// Handle Add College
if (isset($_POST['add_college'])) {
    $department_id = intval($_POST['department_id'] ?? 0);
    $name = trim($_POST['college_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $fees = trim($_POST['fees'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    if ($department_id && $name) {
        $stmt = $conn->prepare("INSERT INTO colleges (department_id, name, location, fees, rating) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $department_id, $name, $location, $fees, $rating);
        $stmt->execute();
        $stmt->close();
        echo "<script>window.location='course-management.php';</script>";
        exit;
    }
}

// Handle Edit College
if (isset($_POST['edit_college'])) {
    $college_id = intval($_POST['college_id']);
    $name = trim($_POST['college_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $fees = trim($_POST['fees'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    if ($name) {
        $stmt = $conn->prepare("UPDATE colleges SET name=?, location=?, fees=?, rating=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $location, $fees, $rating, $college_id);
        $stmt->execute();
        $stmt->close();
        echo "<script>window.location='course-management.php';</script>";
        exit;
    }
}

// Handle Delete Department
if (isset($_POST['delete_dept']) && intval($_POST['dept_id'])) {
    $stmt = $conn->prepare("DELETE FROM departments WHERE id=?");
    $stmt->bind_param("i", $_POST['dept_id']);
    $stmt->execute();
    $stmt->close();
    echo "<script>window.location='course-management.php';</script>";
    exit;
}

// Handle Delete College
if (isset($_POST['delete_college']) && intval($_POST['college_id'])) {
    $stmt = $conn->prepare("DELETE FROM colleges WHERE id=?");
    $stmt->bind_param("i", $_POST['college_id']);
    $stmt->execute();
    $stmt->close();
    echo "<script>window.location='course-management.php';</script>";
    exit;
}

// Fetch all departments
$departments = [];
$dept_result = $conn->query("SELECT * FROM departments ORDER BY category ASC, name ASC");
while ($row = $dept_result->fetch_assoc()) {
    $departments[] = $row;
}

// Fetch all colleges grouped by department
$colleges_by_dept = [];
$college_result = $conn->query("SELECT * FROM colleges ORDER BY name ASC");
while ($row = $college_result->fetch_assoc()) {
    $colleges_by_dept[$row['department_id']][] = $row;
}
?>

<main id="mainContent" class="main-content pt-5" style="margin-left:250px;">
    <div class="container py-5" id="mainContainer">
        <div class="course-mgmt-header"><i class="fa-solid fa-cogs"></i> Course Management</div>

        <!-- Search Box -->
        <div class="search-box">
            <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search departments or colleges..." onkeyup="filterDepartments()">
        </div>

        <!-- Add Department -->
        <div class="section-card">
            <div class="section-card-header"><i class="fa-solid fa-building-columns"></i> Add Department</div>
            <div class="section-card-body">
                <form method="post" class="row g-4 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label"><i class="fa-solid fa-tag"></i> Category</label>
                        <select name="category" class="form-select" required>
                            <option value="" disabled selected>Select Category</option>
                            <option value="be">B.E</option>
                            <option value="arts">Arts & Science</option>
                            <option value="medical">Medical</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label"><i class="fa-solid fa-pen"></i> Department Name</label>
                        <input type="text" name="dept_name" class="form-control" placeholder="E.g., Computer Science" required />
                    </div>
                    <div class="col-md-3">
                        <button type="submit" name="add_dept" class="btn-custom w-100"><i class="fa-solid fa-plus"></i> Add Department</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add College -->
        <div class="section-card">
            <div class="section-card-header"><i class="fa-solid fa-school"></i> Add College</div>
            <div class="section-card-body">
                <form method="post" class="row g-4 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label"><i class="fa-solid fa-building"></i> Department</label>
                        <select name="department_id" class="form-select" required>
                            <option value="" disabled selected>Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?> <span class="category-badge"><?= strtoupper($dept['category']) ?></span></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="fa-solid fa-school"></i> College Name</label>
                        <input type="text" name="college_name" class="form-control" placeholder="E.g., Jaya Engineering College" required />
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fa-solid fa-location-dot"></i> Location</label>
                        <input type="text" name="location" class="form-control" placeholder="E.g., Chennai" />
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fa-solid fa-indian-rupee-sign"></i> Fees</label>
                        <input type="text" name="fees" class="form-control" placeholder="E.g., 50,000" />
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fa-solid fa-star"></i> Rating</label>
                        <input type="text" name="rating" class="form-control" placeholder="E.g., 4.2" />
                    </div>
                    <div class="col-12 mt-3">
                        <button type="submit" name="add_college" class="btn-custom w-100"><i class="fa-solid fa-plus"></i> Add College</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Departments & Colleges List -->
        <div class="section-card">
            <div class="section-card-header"><i class="fa-solid fa-layer-group"></i> Departments & Colleges</div>
            <div class="section-card-body" id="departmentsContainer">
                <?php foreach ($departments as $dept): ?>
                    <div class="department-card" data-dept-name="<?= htmlspecialchars(strtolower($dept['name'])) ?>">
                        <div class="department-header">
                            <div class="department-title">
                                <i class="fa-solid fa-building"></i>
                                <?= htmlspecialchars($dept['name']) ?>
                                <span class="category-badge"><?= strtoupper($dept['category']) ?></span>
                            </div>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="toggleEditDept(<?= $dept['id'] ?>)"><i class="fa-solid fa-edit"></i> Edit</button>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="dept_id" value="<?= $dept['id'] ?>">
                                    <button type="submit" name="delete_dept" class="btn-delete" onclick="return confirm('Delete this department and all colleges?');"><i class="fa-solid fa-trash"></i> Delete</button>
                                </form>
                            </div>
                        </div>

                        <!-- Edit Department Form (Hidden by default) -->
                        <form method="post" id="editDeptForm_<?= $dept['id'] ?>" style="display:none; margin-bottom:20px;" class="row g-3">
                            <input type="hidden" name="dept_id" value="<?= $dept['id'] ?>">
                            <div class="col-md-4">
                                <select name="category" class="form-select" required>
                                    <option value="be" <?= $dept['category'] == 'be' ? 'selected' : '' ?>>B.E</option>
                                    <option value="arts" <?= $dept['category'] == 'arts' ? 'selected' : '' ?>>Arts & Science</option>
                                    <option value="medical" <?= $dept['category'] == 'medical' ? 'selected' : '' ?>>Medical</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="dept_name" class="form-control" value="<?= htmlspecialchars($dept['name']) ?>" required />
                            </div>
                            <div class="col-md-3">
                                <button type="submit" name="edit_dept" class="btn-custom w-100"><i class="fa-solid fa-save"></i> Save</button>
                            </div>
                        </form>

                        <?php if (!empty($colleges_by_dept[$dept['id']])): ?>
                            <div class="college-list-row">
                                <?php foreach ($colleges_by_dept[$dept['id']] as $college): ?>
                                    <div class="college-card" data-college-name="<?= htmlspecialchars(strtolower($college['name'])) ?>">
                                        <div>
                                            <div class="college-name"><i class="fa-solid fa-school"></i> <?= htmlspecialchars($college['name']) ?></div>
                                            <?php if ($college['location']): ?>
                                                <div class="college-info"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($college['location']) ?></div>
                                            <?php endif; ?>
                                            <?php if ($college['fees']): ?>
                                                <div class="college-info"><i class="fa-solid fa-indian-rupee-sign"></i> <?= htmlspecialchars($college['fees']) ?></div>
                                            <?php endif; ?>
                                            <?php if ($college['rating']): ?>
                                                <div class="college-rating"><i class="fa-solid fa-star"></i> <?= htmlspecialchars($college['rating']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="action-buttons">
                                            <button class="btn-edit" onclick="toggleEditCollege(<?= $college['id'] ?>)"><i class="fa-solid fa-edit"></i> Edit</button>
                                            <form method="post" style="display:inline;">
                                                <input type="hidden" name="college_id" value="<?= $college['id'] ?>">
                                                <button type="submit" name="delete_college" class="btn-delete" onclick="return confirm('Delete this college?');"><i class="fa-solid fa-trash"></i> Delete</button>
                                            </form>
                                        </div>

                                        <!-- Edit College Form -->
                                        <form method="post" id="editCollegeForm_<?= $college['id'] ?>" style="display:none; margin-top:15px; padding-top:15px; border-top:1px solid #eee;">
                                            <input type="hidden" name="college_id" value="<?= $college['id'] ?>">
                                            <input type="text" name="college_name" class="form-control mb-2" value="<?= htmlspecialchars($college['name']) ?>" placeholder="College Name" required />
                                            <input type="text" name="location" class="form-control mb-2" value="<?= htmlspecialchars($college['location']) ?>" placeholder="Location" />
                                            <input type="text" name="fees" class="form-control mb-2" value="<?= htmlspecialchars($college['fees']) ?>" placeholder="Fees" />
                                            <input type="text" name="rating" class="form-control mb-2" value="<?= htmlspecialchars($college['rating']) ?>" placeholder="Rating" />
                                            <button type="submit" name="edit_college" class="btn-custom btn-sm w-100"><i class="fa-solid fa-save"></i> Save</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-muted">No colleges added.</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
<footer id="footer"></footer>

<style>
    .main-content { transition:margin-left 0.2s; }
    /* Use theme variables for all backgrounds and colors */
    body, #mainContainer {
        background-color: var(--body-bg);
        color: var(--body-color);
        transition: background-color 0.3s, color 0.3s;
    }
    .course-mgmt-header {
        text-align: center;
        color: var(--body-color);
        font-size: 2.8em;
        margin: 20px 0 30px 0;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-shadow: 1px 2px 6px rgba(148, 172, 224, 0.4);
    }
    .container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
    .search-box {
        background: var(--card-bg);
        border-radius: 16px; padding: 16px 24px; box-shadow: 0 4px 16px rgba(0, 47, 153, 0.1);
        margin-bottom: 30px; text-align: center;
        color: var(--body-color);
    }
    .search-input {
        width: 80%; max-width: 600px; padding: 14px 20px; border: 2px solid var(--search-border);
        border-radius: 14px; font-size: 1.1em; box-shadow: inset 0 2px 6px rgba(0, 47, 153, 0.08);
        transition: all 0.3s ease;
        background: var(--search-bg);
        color: var(--body-color);
    }
    .search-input:focus {
        border-color: var(--primary); outline: none; box-shadow: 0 0 0 4px rgba(13,94,244,0.15);
    }
    .section-card {
        border-radius: 24px; box-shadow: 0 12px 36px rgba(0,47,153,0.12);
        margin-bottom: 36px; background: var(--card-bg); overflow: hidden; transition: all 0.3s ease;
        border: 1px solid var(--card-border);
        color: var(--body-color);
    }
    .section-card-header {
        background: var(--primary);
        color: #fff; font-size: 1.5em; font-weight: 700; padding: 28px 36px;
        border-top-left-radius: 24px; border-top-right-radius: 24px;
        display: flex; align-items: center; gap: 10px;
    }
    .section-card-header i { font-size: 1.4em; }
    .section-card-body { padding: 36px; background: var(--card-bg); color: var(--body-color);}
    .form-label { font-weight: 600; color: var(--primary); margin-bottom: 8px; font-size: 0.95em; }
    .form-control, .form-select {
        border-radius: 14px !important; border: 1.5px solid var(--search-border) !important;
        box-shadow: inset 0 2px 6px rgba(0,47,153,0.08); font-size: 1em; padding: 12px 16px;
        background: var(--search-bg); color: var(--body-color);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary) !important; box-shadow: 0 0 0 3px rgba(13,94,244,0.2) !important; outline: none;
    }
    .btn-custom {
        background: var(--primary); color: #fff; font-weight: 700; border-radius: 14px; padding: 12px 0;
        box-shadow: 0 4px 18px rgba(13,94,244,0.15); transition: all 0.3s ease; border: none; font-size: 1.1em;
    }
    .btn-custom:hover {
        background: #003bb3; transform: translateY(-2px);
    }
    .btn-edit, .btn-delete {
        padding: 6px 12px; border-radius: 8px; font-size: 0.9em; font-weight: 600; cursor: pointer; border: none; margin: 0 4px; transition: all 0.3s ease;
    }
    .btn-edit { background: var(--info); color: white; }
    .btn-edit:hover { background: #117a8b; transform: scale(1.05); }
    .btn-delete { background: var(--danger); color: white; }
    .btn-delete:hover { background: #c82333; transform: scale(1.05); }
    .department-card {
        background: var(--stat-card-bg); border-radius: 18px; margin-bottom: 32px; padding: 28px 24px;
        box-shadow: 0 4px 16px rgba(0,47,153,0.08); border: 1px solid var(--card-border); color: var(--body-color);
    }
    .department-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;
    }
    .department-title {
        color: var(--primary); font-size: 1.3em; font-weight: 700; display: flex; align-items: center; gap: 8px;
    }
    .category-badge {
        background: var(--primary); color: white; font-size: 0.85em; padding: 4px 10px; border-radius: 6px; font-weight: 600;
    }
    .college-list-row {
        display: flex; flex-wrap: wrap; gap: 16px; margin-top: 10px;
    }
    .college-card {
        background: var(--dropdown-bg); border-radius: 16px; box-shadow: 0 2px 12px rgba(0,47,153,0.08);
        padding: 22px 18px; min-height: 160px; display: flex; flex-direction: column; justify-content: space-between;
        border: 1px solid var(--dropdown-border); flex: 1; min-width: 250px; transition: all 0.3s ease;
        color: var(--body-color);
    }
    .college-card:hover {
        box-shadow: 0 12px 32px rgba(0,47,153,0.16); transform: translateY(-4px);
    }
    .college-name { font-size: 1.15em; color: var(--primary); font-weight: 700; display: flex; align-items: center; gap: 6px; }
    .college-info { font-size: 0.98em; color: var(--body-color); margin: 6px 0; display: flex; align-items: center; gap: 6px; }
    .college-rating { color: #ffc107; font-weight: 700; font-size: 1.1em; display: flex; align-items: center; gap: 5px; }
    .action-buttons { display: flex; justify-content: flex-end; margin-top: 10px; gap: 8px; }
    .text-muted { color: var(--secondary); font-style: italic; padding: 12px; text-align: center; }
    @media (max-width: 768px) {
        .search-input { width: 100%; }
        .department-header { flex-direction: column; align-items: stretch; }
        .college-list-row { flex-direction: column; }
    }
</style>
<script>
    // Toggle Edit Department Form
    function toggleEditDept(id) {
        const form = document.getElementById(`editDeptForm_${id}`);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    // Toggle Edit College Form
    function toggleEditCollege(id) {
        const form = document.getElementById(`editCollegeForm_${id}`);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    // Real-time Search
    function filterDepartments() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const departments = document.querySelectorAll('.department-card');
        let visibleCount = 0;

        departments.forEach(dept => {
            const deptName = dept.getAttribute('data-dept-name');
            const collegeCards = dept.querySelectorAll('.college-card');
            let collegeMatch = false;

            collegeCards.forEach(card => {
                const collegeName = card.getAttribute('data-college-name');
                if (collegeName.includes(input)) {
                    card.style.display = 'block';
                    collegeMatch = true;
                } else {
                    card.style.display = 'none';
                                }
            });

            if (deptName.includes(input) || collegeMatch) {
                dept.style.display = 'block';
                visibleCount++;
            } else {
                dept.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            document.getElementById('departmentsContainer').innerHTML = '<div class="text-muted">No matching departments or colleges found.</div>';
        }
    }
</script>