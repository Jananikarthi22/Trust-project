<?php
// scholarship.php

include 'header.php';
include 'navbar.php';
include 'sidemenu.php';
include 'db.php';

// Fetch scholarships
$scholars = $conn->query("SELECT * FROM scholarships ORDER BY open_date DESC");

// Helper for documents display
function format_documents($docs_json) {
    $docsArr = [];
    if ($docs_json) {
        $arr = json_decode($docs_json,true);
        if (is_array($arr)) foreach($arr as $doc) $docsArr[] = $doc['name'];
    }
    return $docsArr;
}
?>

<div class="breadcumb-wrapper" data-bg-src="assets/img/bg/scholarship.webp" data-overlay="title" data-opacity="1">
    <div class="breadcumb-shape" data-bg-src="assets/img/bg/breadcumb_shape_1_1.png"></div>
    <div class="container">
        <div class="breadcumb-content text-center">
            <h1 class="breadcumb-title">Scholarship</h1>
            <ul class="breadcumb-menu">
                <li><a href="about.php">About</a></li>
                <li>Scholarship</li>
            </ul>
        </div>
    </div>
</div>

<div class="container" style="max-width: 1200px; margin: 30px auto; padding: 0 20px;">
    <?php if ($scholars->num_rows > 0): ?>
        <?php while($sch = $scholars->fetch_assoc()): ?>
            <div class="card scholarship-card" id="card-<?=$sch['id']?>" style="background: rgb(241, 238, 238); border-radius: 10px; box-shadow: 0 15px 40px rgba(68, 195, 68, 0.15); padding: 20px; margin-bottom: 30px; animation: fadeInUp 1s ease;">
                <h3 style="color: #0b3d91; margin-bottom: 10px;"><?=$sch['title']?></h3>
                <p style="font-size:1.12em;"><?=$sch['short_summary']?></p>
                <div id="sch-details-<?=$sch['id']?>" class="sch-details" style="display:none; margin-top:16px;">
                    <?php if ($sch['description']): ?>
                        <div style="margin-bottom:10px;">
                            <b>Description:</b> <?=nl2br(htmlspecialchars($sch['description']))?>
                        </div>
                    <?php endif; ?>
                    <div style="margin-bottom:10px;">
                        <b>Eligibility:</b><br>
                        Academic Level: <span style="color:#0b3d91;"><?=$sch['academic_level']?></span><br>
                        <?php if ($sch['field_of_study']): ?>
                            Field of Study: <?=htmlspecialchars($sch['field_of_study'])?><br>
                        <?php endif; ?>
                        <?php if ($sch['min_gpa']): ?>
                            Minimum GPA: <?=$sch['min_gpa']?><br>
                        <?php endif; ?>
                        <?php if ($sch['residency']): ?>
                            Residency: <?=htmlspecialchars($sch['residency'])?><br>
                        <?php endif; ?>
                        Financial Need: <span class="badge bg-<?=($sch['financial_need']=="Yes"?"success":"secondary")?>"><?=$sch['financial_need']?></span>
                    </div>
                    <div style="margin-bottom:10px;">
                        <b>Timeline:</b><br>
                        Open Date: <?=date('d M Y',strtotime($sch['open_date']))?><br>
                        Deadline Date: <?=date('d M Y',strtotime($sch['deadline_date']))?>
                    </div>
                    <div style="margin-bottom:10px;">
                        <b>Application Requirements:</b><br>
                        Documents: <?=implode(', ', format_documents($sch['documents']))?><br>
                        <?php if ($sch['essay_prompt']): ?>
                            Essay Prompt: <span style="color:#0b3d91;"><?=htmlspecialchars($sch['essay_prompt'])?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-3">
                    <button class="btn btn-info btn-sm" onclick="toggleDetails(<?=$sch['id']?>)" id="btn-more-<?=$sch['id']?>" style="min-width:120px;">
                        Know More
                    </button>
                    <a href="apply-scholarship.php?id=<?=$sch['id']?>" class="btn btn-success btn-sm" style="min-width:160px;">
                        Apply for the Scholarship
                    </a>
                </div>
            </div>
        <?php endwhile;?>
    <?php else: ?>
        <div class="alert alert-warning mt-4">No scholarships available at the moment.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleDetails(id) {
    var details = document.getElementById('sch-details-' + id);
    var btn = document.getElementById('btn-more-' + id);
    if(details.style.display === 'none' || details.style.display === '') {
        document.querySelectorAll('.sch-details').forEach(function(el){el.style.display='none';});
        document.querySelectorAll('[id^="btn-more-"]').forEach(function(b){b.innerText='Know More';});
        details.style.display = 'block';
        btn.innerText = 'Hide Details';
    } else {
        details.style.display = 'none';
        btn.innerText = 'Know More';
    }
}
</script>
<?php
include 'footer.php';
?>