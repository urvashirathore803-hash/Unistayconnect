<?php
include("db.php");

if (isset($_GET['area'])) {
    $area = mysqli_real_escape_string($conn, $_GET['area']);

    $sql = "SELECT * FROM pg_list WHERE area LIKE '%$area%'";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PG Suggestions</title>
</head>
<body>

<h2>PGs Available in <?php echo htmlspecialchars($area); ?></h2>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border:1px solid #000; margin:10px; padding:10px;'>";
        echo "<h3>" . $row['pg_name'] . "</h3>";
        echo "Location: " . $row['location'] . "<br>";
        echo "Area: " . $row['area'] . "<br>";
        echo "Price: ₹" . $row['price'] . "<br>";
        echo "Amenities: " . $row['amenities'] . "<br>";
        echo "</div>";
    }

} else {
    echo "<p>No PGs found in this area. Try another location.</p>";
}
?>

</body>
</html>
