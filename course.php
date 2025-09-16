<?php
include 'header.php';
include 'navbar.php';
include 'db.php';

// Helper function: Get departments and colleges by category
function get_departments_and_colleges($category) {
    global $conn;
    $departments = [];

    $sql = "SELECT 
                d.id AS dept_id, 
                d.name AS dept_name, 
                c.id AS college_id, 
                c.name AS college_name, 
                c.location, 
                c.fees, 
                c.rating
            FROM departments d
            LEFT JOIN colleges c ON d.id = c.department_id
            WHERE d.category = ?
            ORDER BY d.name ASC, c.name ASC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return $departments;
    }

    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $dept_id = $row['dept_id'];

        if (!isset($departments[$dept_id])) {
            $departments[$dept_id] = [
                'id' => $dept_id,
                'name' => htmlspecialchars($row['dept_name']),
                'colleges' => []
            ];
        }

        if (!is_null($row['college_id'])) {
            $departments[$dept_id]['colleges'][] = [
                'id' => $row['college_id'],
                'name' => htmlspecialchars($row['college_name']),
                'location' => htmlspecialchars($row['location'] ?? ''),
                'fees' => htmlspecialchars($row['fees'] ?? ''),
                'rating' => $row['rating'] ? number_format((float)$row['rating'], 1) : ''
            ];
        }
    }

    $stmt->close();
    return $departments;
}

$category = $_GET['category'] ?? '';
$departments = [];

if ($category && in_array($category, ['be', 'arts', 'medical'])) {
    $departments = get_departments_and_colleges($category);
} else {
    $category = '';
}
?>

<style>
/* Global Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #e0edff;
    color: #333;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.breadcumb-wrapper {
    height: 250px;
    background-image: url('assets/img/bg/course.jpg');
    background-size: cover;
    background-position: center;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-align: center;
}

.breadcumb-content h1 {
    font-size: 2.5em;
    margin-bottom: 10px;
    color: #002f99;
    text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
}

.breadcumb-menu {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    gap: 10px;
    justify-content: center;
}

.breadcumb-menu li a {
    color: white;
    text-decoration: none;
    font-weight: 500;
}

.breadcumb-menu li:last-child a {
    color: #002f99;
}

/* Main Container */
.course-container {
    background-color: #e0edff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-top: 30px;
    min-height: 500px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
}

.course-title {
    color: #002f99;
    font-size: 1.8em;
    font-weight: 600;
    margin: 0 0 20px 0;
    text-align: center;
}

/* Department Button */
.dept-btn {
    background: white;
    border: 1px solid #ccc;
    border-radius: 12px;
    padding: 12px 24px;
    cursor: pointer;
    font-weight: 600;
    color: #002f99;
    font-size: 1em;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin: 10px 0;
    width: fit-content;
}

.dept-btn:hover {
    background: #f0f7ff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* College List Container */
.college-list-container {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 400px;
    margin: 20px auto;
    text-align: center;
}

.college-header {
    background-color: #002f99;
    color: white;
    padding: 12px 20px;
    border-radius: 12px 12px 0 0;
    font-size: 1.1em;
    font-weight: 600;
    margin-bottom: 15px;
}

/* College Cards */
.college-card {
    background: #f8f9fa;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 12px 16px;
    margin: 10px 0;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: left;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.college-card:hover {
    background: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-color: #002f99;
}

.college-name {
    font-size: 1.1em;
    color: #002f99;
    margin: 0;
    font-weight: 600;
}

/* College Details Card */
.college-detail-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    margin: 20px auto;
    width: 100%;
    max-width: 400px;
    text-align: center;
    display: none;
}

.college-detail-header {
    background-color: #002f99;
    color: white;
    padding: 12px 20px;
    border-radius: 12px 12px 0 0;
    font-size: 1.1em;
    font-weight: 600;
    margin-bottom: 15px;
}

.college-detail-body {
    padding: 15px;
    text-align: left;
}

.detail-row {
    margin: 10px 0;
    font-size: 0.95em;
    color: #555;
}

.detail-label {
    font-weight: 600;
    color: #002f99;
    display: inline-block;
    width: 80px;
}

.detail-value {
    margin-left: 10px;
}

/* Back Button */
.back-button {
    background-color: #002f99;
    color: white;
    border: none;
    padding: 15px 25px;
    border-radius: 10px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    width: 200px;
    margin-top: 20px;
    text-decoration: none;
    transition: background 0.3s;
}

.back-button:hover {
    background-color: #001e70;
}

/* Responsive */
@media (max-width: 768px) {
    .course-container {
        padding: 15px;
        margin: 0;
    }
    .college-list-container, .college-detail-card {
        max-width: 100%;
        width: 100%;
    }
}
</style>

<!-- Breadcrumb -->
<div class="breadcumb-wrapper">
    <div class="breadcumb-content">
        <h1>Departments and Colleges in <?= strtoupper($category) ?></h1>
        <ul class="breadcumb-menu">
            <li><a href="index.php">Home</a></li>
            <li>Courses</li>
        </ul>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <?php if (!$category): ?>
        <!-- Step 1: Show Categories -->
        <div id="coursesSection" style="text-align: center; margin: 40px 0;">
            <h1 style="color: #002f99; font-size: 2.5em;">Choose a Category</h1>
            <a href="?category=be" class="btn btn-block" style="background-color: #002f99; color: white; font-weight: bold; font-size: 1.4em; border: none; border-radius: 20px; padding: 20px; width: 80%; max-width: 700px; margin: 15px auto; display: block;">
                B.E (Bachelor of Engineering)
            </a>
            <a href="?category=arts" class="btn btn-block" style="background-color: #002f99; color: white; font-weight: bold; font-size: 1.4em; border: none; border-radius: 20px; padding: 20px; width: 80%; max-width: 700px; margin: 15px auto; display: block;">
                Arts & Science
            </a>
            <a href="?category=medical" class="btn btn-block" style="background-color: #002f99; color: white; font-weight: bold; font-size: 1.4em; border: none; border-radius: 20px; padding: 20px; width: 80%; max-width: 700px; margin: 15px auto; display: block;">
                Medical
            </a>
        </div>
    <?php else: ?>
        <!-- Step 2: Show Departments -->
        <div class="course-container">
            <h1 class="course-title">Departments and Colleges in <?= strtoupper($category) ?></h1>

            <?php if (!empty($departments)): ?>
                <!-- Department Buttons -->
                <div class="departments-grid" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;">
                    <?php foreach ($departments as $dept): ?>
                        <button class="dept-btn" onclick="showColleges(this)" data-dept-name="<?= $dept['name'] ?>" data-colleges='<?= json_encode($dept['colleges']) ?>'>
                            <?= $dept['name'] ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- College List Container -->
                <div id="collegeListContainer" class="college-list-container" style="display:none;">
                    <div class="college-header" id="collegeHeader"></div>
                    <div id="collegeList"></div>
                </div>

                <!-- College Detail Card -->
                <div id="collegeDetailCard" class="college-detail-card" style="display:none;">
                    <div class="college-detail-header" id="detailHeader"></div>
                    <div class="college-detail-body" id="detailBody"></div>
                </div>

                <!-- Back Button -->
                <a href="course.php" class="back-button">← Back to Categories</a>
            <?php else: ?>
                <div class="text-center text-muted" style="padding:20px;">
                    <em>No departments found in this category.</em>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<script>
// ✅ Show Colleges when Department is clicked
function showColleges(button) {
    const deptName = button.getAttribute('data-dept-name');
    const colleges = JSON.parse(button.getAttribute('data-colleges'));

    // Hide detail card
    document.getElementById('collegeDetailCard').style.display = 'none';

    // Show college list
    const container = document.getElementById('collegeListContainer');
    container.style.display = 'block';

    const header = document.getElementById('collegeHeader');
    header.textContent = deptName;

    const list = document.getElementById('collegeList');
    list.innerHTML = '';

    colleges.forEach(college => {
        const card = document.createElement('div');
        card.className = 'college-card';
        card.innerHTML = `<h4 class="college-name">${college.name}</h4>`;
        card.onclick = () => showCollegeDetails(college);
        list.appendChild(card);
    });
}

// ✅ Show College Details when College is clicked
function showCollegeDetails(college) {
    const detailCard = document.getElementById('collegeDetailCard');
    detailCard.style.display = 'block';

    const header = document.getElementById('detailHeader');
    header.textContent = college.name;

    const body = document.getElementById('detailBody');
    body.innerHTML = `
        <div class="detail-row">
            <span class="detail-label">Location:</span>
            <span class="detail-value">${college.location || 'Not specified'}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Fees:</span>
            <span class="detail-value">Rs ${college.fees || 'N/A'}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Rating:</span>
            <span class="detail-value"><i class="fas fa-star"></i> ${college.rating || 'N/A'}</span>
        </div>
    `;
}

// ✅ Handle back navigation
document.querySelector('.back-button').addEventListener('click', function() {
    document.getElementById('collegeListContainer').style.display = 'none';
    document.getElementById('collegeDetailCard').style.display = 'none';
});
</script>