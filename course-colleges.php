<?php
include 'db.php';
header('Content-Type: application/json');
$dept_id = intval($_GET['dept_id'] ?? 0);
$colleges = [];
if ($dept_id) {
    $stmt = $conn->prepare("SELECT * FROM colleges WHERE department_id=? ORDER BY name");
    $stmt->bind_param("i", $dept_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()) $colleges[] = $row;
    $stmt->close();
}
echo json_encode($colleges);
?>