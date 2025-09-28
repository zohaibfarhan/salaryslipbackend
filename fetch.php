<?php
header("Access-Control-Allow-Origin: *"); // ✅ Allow all origins
header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); // ✅ Allow methods
header("Access-Control-Allow-Headers: Content-Type"); // ✅ Allow headers

// Handle OPTIONS request (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$conn = new mysqli("localhost", "root", "", "salarydb");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}

$sql = "SELECT id, name, doj, designation, email, mainSalary FROM employees ORDER BY id DESC";
$result = $conn->query($sql);

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);
$conn->close();