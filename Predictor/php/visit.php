<?php
include 'db_connection.php';

if (!isset($_GET['college_name'])) {
    die("College name not specified");
}

$college_name = $_GET['college_name'];

$college_query = "SELECT * FROM clgpack WHERE Inst_Name = ?";
$college_stmt = $conn->prepare($college_query);
$college_stmt->bind_param("s", $college_name);
$college_stmt->execute();
$college_result = $college_stmt->get_result();
$college = $college_result->fetch_assoc();

if (!$college) {
    die("College not found");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visit <?php echo htmlspecialchars($college['Inst_Name']); ?></title>
    <link rel="stylesheet" href="../css/vich.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header>
        <div class="header-content">
            <img src="<?php echo htmlspecialchars($college['logo']); ?>" alt="College Logo" class="college-logo">
            <h1><?php echo htmlspecialchars($college['Inst_Name']); ?></h1>
        </div>
    </header>
    <div class="container">
        <img src="<?php echo htmlspecialchars($college['image']); ?>" alt="College Photo">
        
        <div class="college-info">
            <div class="info-item">
                <strong>Place:</strong> <?php echo htmlspecialchars($college['Place']); ?>
            </div>
            
            <div class="info-item">
                <strong>Co-Education:</strong> <?php echo htmlspecialchars($college['Co_Education']); ?>
            </div>
            <div class="info-item">
                <strong>College Type:</strong> <?php echo htmlspecialchars($college['College_Type']); ?>
            </div>
            <div class="info-item">
                <strong>Year of Establishment:</strong> <?php echo htmlspecialchars($college['Year_of_Establishment']); ?>
            </div>
            <div class="info-item">
                <strong>Tuition Fee:</strong> <?php echo htmlspecialchars($college['Tuition_Fee']); ?>
            </div>
            <div class="info-item">
                <strong>Affiliated To:</strong> <?php echo htmlspecialchars($college['Affiliated_To']); ?>
            </div>
            <div class="info-item">
                <strong>NIRF Ranking:</strong> <?php echo htmlspecialchars($college['nirf_ranking']); ?>
            </div>
            <div class="info-item">
                <strong>Highest Package:</strong> <?php echo htmlspecialchars($college['highest_package']); ?> LPA
            </div>
            <div class="info-item">
                <strong>Lowest Package:</strong> <?php echo htmlspecialchars($college['lowest_package']); ?> LPA
            </div>
        </div>
        
        <h2>Hostels Nearby</h2>
        <ul>
        <?php
            $hostel_query = "SELECT * FROM clgpack WHERE Inst_Name = ?";
            $hostel_stmt = $conn->prepare($hostel_query);
            $hostel_stmt->bind_param("s", $college_name);
            $hostel_stmt->execute();
            $hostel_result = $hostel_stmt->get_result();
            while ($hostel = $hostel_result->fetch_assoc()) {
                echo "<li>" . htmlspecialchars($hostel['hostel_name']) . " - " . htmlspecialchars($hostel['type']) . "</li>";
            }
            ?>
        </ul>
    </div>
    <script>
        $(document).ready(function() {
            const userLocation = "user_location_latitude,user_location_longitude"; 
            const collegeLocation = "<?php echo $college['college_latitude']; ?>,<?php echo $college['college_longitude']; ?>";

            const apiKey = '5b3ce3597851110001cf624847a9b46061ff4ffcaee2250811da73b1';

            const url = `https://api.openrouteservice.org/v2/directions/driving-car?api_key=${apiKey}&start=${userLocation}&end=${collegeLocation}`;

            $.get(url, function(data) {
                const distance = data.routes[0].summary.distance / 1000; 
                $('#distance').text(distance.toFixed(2) + ' km');
            });
        });
    </script>
</body>
</html>
