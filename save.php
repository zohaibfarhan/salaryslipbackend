
<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$conn = new mysqli("localhost", "root", "", "salarydb");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"DB connection failed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? '');
$doj = trim($data['doj'] ?? '');
$designation = trim($data['designation'] ?? '');
$email = trim($data['email'] ?? '');
$mainSalary = $data['mainSalary'] ?? null;

// Validation
if ($name === '' || $doj === '' || $designation === '' || $email === '' || !is_numeric($mainSalary)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"Invalid input"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO employees (name, doj, designation, email, mainSalary) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssd", $name, $doj, $designation, $email, $mainSalary);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success", "id"=>$stmt->insert_id, "message"=>"Employee saved successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error", "message"=>$stmt->error]);
}

$stmt->close();
$conn->close();