<?php
header('Content-Type: text/html; charset=UTF-8');
session_start();
include 'db_connection.php';

$loggedIn = isset($_SESSION['user_id']);

$place_query = "SELECT DISTINCT Place FROM results";
$place_result = $conn->query($place_query);
$places = [];
while ($place_row = $place_result->fetch_assoc()) {
    $places[] = $place_row['Place'];
}

$output = "";
$colleges = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rank = $_POST['rank'];
    $caste = $_POST['caste'];
    $gender = $_POST['gender'];
    $search = isset($_POST['search']) ? $_POST['search'] : '';
    $selected_place = isset($_POST['place']) ? $_POST['place'] : '';
    $branch = isset($_POST['branch']) ? $_POST['branch'] : '';

    $rank = htmlspecialchars($rank);
    $caste = htmlspecialchars($caste);
    $gender = htmlspecialchars($gender);
    $search = htmlspecialchars($search);
    $selected_place = htmlspecialchars($selected_place);
    $branch = htmlspecialchars($branch);

    $column = '';
    switch ($caste) {
        case 'OC':
            $column = $gender == 'male' ? 'OC_BOYS' : 'OC_GIRLS';
            break;
        case 'BC_A':
            $column = $gender == 'male' ? 'BC_A_BOYS' : 'BC_A_GIRLS';
            break;
        case 'BC_B':
            $column = $gender == 'male' ? 'BC_B_BOYS' : 'BC_B_GIRLS';
            break;
        case 'BC_C':
            $column = $gender == 'male' ? 'BC_C_BOYS' : 'BC_C_GIRLS';
            break;
        case 'BC_D':
            $column = $gender == 'male' ? 'BC_D_BOYS' : 'BC_D_GIRLS';
            break;
        case 'BC_E':
            $column = $gender == 'male' ? 'BC_E_BOYS' : 'BC_E_GIRLS';
            break;
        case 'SC':
            $column = $gender == 'male' ? 'SC_BOYS' : 'SC_GIRLS';
            break;
        case 'ST':
            $column = $gender == 'male' ? 'ST_BOYS' : 'ST_GIRLS';
            break;
        case 'EWS_GEN_OU':
            $column = $gender == 'male' ? 'EWS_GEN_OU' : 'EWS_GIRLS_OU';
            break;
        default:
            die("Invalid caste or gender selection.");
    }

    $sql = "SELECT results.*, clgpack.highest_package, clgpack.lowest_package 
            FROM results 
            LEFT JOIN clgpack ON results.inst_name = clgpack.inst_name 
            WHERE results.$column >= ?";
    $params = [$rank];
    $param_types = "i";

    if (!empty($selected_place)) {
        $sql .= " AND results.Place = ?";
        $params[] = $selected_place;
        $param_types .= "s";
    }

    if (!empty($search)) {
        $sql .= " AND results.inst_name LIKE ?";
        $search = "%$search%";
        $params[] = $search;
        $param_types .= "s";
    }

    if (!empty($branch)) {
        $sql .= " AND results.Branch_Name LIKE ?";
        $branch = "%$branch%";
        $params[] = $branch;
        $param_types .= "s";
    }

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("SQL error: " . $conn->error);
    }
    $stmt->bind_param($param_types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    $sn = 1;
    while ($row = $result->fetch_assoc()) {
        $output .= "<div class='college-result'>";
        $output .= "<input type='checkbox' class='compare-checkbox' data-college='" . htmlspecialchars($row['inst_name']) . "'>";
        $output .= "<div class='college-details' style='display: flex; justify-content: space-between;'>";
        $output .= "<div>"; 
        $output .= "<h3>" . htmlspecialchars($row['inst_name']) . "</h3>";
        $output .= "<p>Place: " . htmlspecialchars($row['Place']) . "</p>";
        $output .= "<p>Branch: " . htmlspecialchars($row['Branch_Name']) . "</p>";
        $output .= "<p>Tuition Fee: " . htmlspecialchars($row['Tuition_Fee']) . "</p>";
        $output .= "<p>Affiliated To: " . htmlspecialchars($row['Affiliated_To']) . "</p>";
        $output .= "<p>Highest Package: " . htmlspecialchars($row['highest_package']) . " LPA</p>";
        $output .= "<p>Lowest Package: " . htmlspecialchars($row['lowest_package']) . " LPA</p>";
        $output .= "</div>"; 
        $output .= "<div>"; 
        $output .= "<p>Institute Code: " . htmlspecialchars($row['inst_code']) . "</p>"; 
        $output .= "<a href='visit.php?college_name=" . urlencode($row['inst_name']) . "'>Visit</a>";
        $output .= "</div>";
        $output .= "</div>"; 
        $output .= "</div>"; 
        
        $colleges[] = [
            'sn' => $sn++,
            'inst_code' => htmlspecialchars($row['inst_code']),
            'inst_name' => htmlspecialchars($row['inst_name']),
            'tuition_fee' => htmlspecialchars($row['Tuition_Fee']),
            'branch' => htmlspecialchars($row['Branch_Name']),
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>College Predictor Results</title>
    <link rel="stylesheet" type="text/css" href="results.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        p{
            padding-left: 10px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .user-input-details, .search-container, .results-container {
            margin-bottom: 20px;
        }

        .user-input-details h2, .search-container h2 {
            font-size: 24px;
            color: #444;
            border-bottom: 2px solid #00aaff;
            padding-bottom: 5px;
        }

        .user-input-details p, .college-details p {
            font-size: 16px;
            color: #555;
        }

        #compareButton {
            background-color: #00aaff;
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 12px;
            transition-duration: 0.4s;
        }

        #compareButton:hover {
            background-color: #0077cc;
            color: white;
        }

        #pdfButton {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 12px;
            transition-duration: 0.4s;
        }

        #pdfButton:hover {
            background-color: #45a049;
        }

        .search-container input[type="text"], .search-container select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .search-container button {
            width: 100%;
            background-color: #00aaff;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #0077cc;
        }

        .college-result {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }

        .college-details h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .college-details {
            display: flex;
            justify-content: space-between;
        }

        .compare-checkbox {
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="user-input-details">
            <h2>User Input Details</h2>
            <p>Rank: <?php echo htmlspecialchars($rank); ?></p>
            <p>Caste: <?php echo htmlspecialchars($caste); ?></p>
            <p>Gender: <?php echo htmlspecialchars($gender); ?></p>
        </div>
        <div class="search-container">
            <h2>Search</h2>
            <form method="POST" action="" id="searchForm">
                <input type="hidden" name="rank" value="<?php echo htmlspecialchars($rank); ?>">
                <input type="hidden" name="caste" value="<?php echo htmlspecialchars($caste); ?>">
                <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>">
                
                <label for="search">Specific College:</label>
                <input type="text" id="search" name="search" placeholder="Enter college name">
                
                <label for="branch">Branch:</label>
                <input type="text" id="branch" name="branch" placeholder="Enter branch name">
                
                <label for="place">Select Area:</label>
                <select id="place" name="place">
                    <option value="">All</option>
                    <?php foreach ($places as $place) {
                        echo "<option value=\"" . htmlspecialchars($place) . "\">" . htmlspecialchars($place) . "</option>";
                    } ?>
                </select>
                
                <button type="submit">Search</button>
            </form>
        </div>
        <div class="results-container">
            <h2>Results</h2>
            <?php echo $output; ?>
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <button id="compareButton">Compare Colleges</button>
            <button id="pdfButton">Download PDF</button>
        </div>
    </div>

    <script>
        document.getElementById('pdfButton').addEventListener('click', function() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            doc.setFontSize(10); 

            doc.text("College List", 10, 10);

            const columns = ["S.No", "College Code", "College Name", "Fees", "Branch"];
            const colWidths = [10, 30, 70, 20, 50];
            let yPos = 20;

            columns.forEach((col, index) => {
                doc.text(col, 10 + colWidths.slice(0, index).reduce((a, b) => a + b, 0), yPos);
            });

            yPos += 10;

            <?php foreach ($colleges as $index => $college): ?>
            const row = [
                "<?php echo $index + 1; ?>",
                "<?php echo htmlspecialchars($college['inst_code']); ?>",
                "<?php echo htmlspecialchars($college['inst_name']); ?>",
                "<?php echo htmlspecialchars($college['tuition_fee']); ?>",
                "<?php echo htmlspecialchars($college['branch']); ?>"
            ];
            row.forEach((data, colIndex) => {
                doc.text(data, 10 + colWidths.slice(0, colIndex).reduce((a, b) => a + b, 0), yPos);
            });
            yPos += 10;
            <?php endforeach; ?>

            doc.save('college_list.pdf');
        });
    </script>
</body>
</html>
