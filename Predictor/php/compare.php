
<?php
include 'db_connection.php';

$selectedColleges = isset($_GET['colleges']) ? explode(',', $_GET['colleges']) : [];

$collegeData = [];
foreach ($selectedColleges as $college) {
    $sql = "SELECT r.*, p.highest_package, p.lowest_package 
            FROM results r 
            LEFT JOIN clgpack p ON r.inst_name = p.Inst_Name 
            WHERE r.inst_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $college);
    $stmt->execute();
    $result = $stmt->get_result();
    $collegeData[$college] = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>College Comparison</title>
    <style>
       body {
    font-family: 'Arial', sans-serif;
    background: url('background.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}

.container {
    max-width: 1200px;
    margin: auto;
    background: rgba(255, 255, 255, 0.95);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    color: #444;
    font-size: 28px;
    border-bottom: 2px solid #00aaff;
    padding-bottom: 10px;
}

.comparison {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 20px;
}

.card {
    border: 1px solid #ccc;
    border-radius: 10px;
    width: 300px;
    margin: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.2s;
    background: linear-gradient(145deg, #e0f7fa, #80deea);
}

.card:hover {
    transform: scale(1.05);
}

.card-header {
    background-color: #00796b;
    color: whitesmoke;
    padding: 15px;
    font-weight: bold;
    text-align: center;
}

.card-body {
    padding: 15px;
}

.card-body p {
    margin: 10px 0;
    color: #555;
    font-size: 16px;
}

.card-body ul {
    list-style: none;
    padding: 0;
    margin: 10px 0;
}

.card-body ul li {
    background: #b2ebf2;
    margin: 5px 0;
    padding: 8px;
    border-radius: 5px;
    color: #00695c;
    font-size: 14px;
}

strong {
    color: #004d40;
}

    </style>
</head>
<body>
    <div>
        <h2>Comparison</h2>
    </div>
    <div class="container">
        <div class="comparison">
            <?php foreach ($collegeData as $college => $data) : ?>
                <div class="card">
                    <div class="card-header"><?php echo htmlspecialchars($college); ?></div>
                    <div class="card-body">
                        <p><strong>Place:</strong> <?php echo htmlspecialchars($data['Place']); ?></p>
                        <p><strong>Branches:</strong></p>
                        <ul>
                            <?php
                            $branches_query = "SELECT DISTINCT Branch_Name FROM results WHERE inst_name = ?";
                            $stmt = $conn->prepare($branches_query);
                            $stmt->bind_param("s", $college);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            while ($branch_row = $result->fetch_assoc()) {
                                echo "<li>" . htmlspecialchars($branch_row['Branch_Name']) . "</li>";
                            }
                            ?>
                        </ul>
                        <p><strong>Tuition Fee:</strong> <?php echo htmlspecialchars($data['Tuition_Fee']); ?></p>
                        <p><strong>Affiliated To:</strong> <?php echo htmlspecialchars($data['Affiliated_To']); ?></p>
                        <p><strong>Highest Package:</strong> <?php echo htmlspecialchars($data['highest_package']); ?></p>
                        <p><strong>Lowest Package:</strong> <?php echo htmlspecialchars($data['lowest_package']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
    </div>
</body>
</html>
