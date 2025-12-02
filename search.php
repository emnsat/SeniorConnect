<?php
require "database.php";

if (!isset($_GET['q'])) {
    echo json_encode([]);
    exit;
}

$q = "%" . $_GET['q'] . "%";

$stmt = $conn->prepare("SELECT id, name FROM products WHERE name LIKE ?");
$stmt->bind_param("s", $q);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
