<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $compareColleges = json_decode($_POST['compareColleges']);

    $placeholders = implode(',', array_fill(0, count($compareColleges), '?'));
    $stmt = $conn->prepare("SELECT * FROM results WHERE inst_name IN ($placeholders)");
    $stmt->bind_param(str_repeat('s', count($compareColleges)), ...$compareColleges);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = "<table border='1'><tr><th>College</th><th>Branch</th><th>Tuition Fee</th><th>Affiliated To</th><th>Institute Code</th><th>Link</th><th>Image</th></tr>";
    while ($row = $result->fetch_assoc()) {
        $output .= "<tr>";
        $output .= "<td>" . htmlspecialchars($row['inst_name']) . "</td>";
        $output .= "<td>" . htmlspecialchars($row['Branch_Name']) . "</td>";
        $output .= "<td>" . htmlspecialchars($row['Tuition_Fee']) . "</td>";
        $output .= "<td>" . htmlspecialchars($row['Affiliated_To']) . "</td>";
        $output .= "<td>" . htmlspecialchars($row['inst_code']) . "</td>";
        $output .= "<td><a href='" . htmlspecialchars($row['visit_link']) . "' target='_blank'>Visit College</a></td>";
        $output .= "<td><img src='" . htmlspecialchars($row['college_image']) . "' alt='College Image' width='100'></td>";
        $output .= "</tr>";
    }
    $output .= "</table>";
    echo $output;
}
?>
