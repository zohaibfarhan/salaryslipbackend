<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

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

$employee_id = $data['employee_id'] ?? null;
$employee_name = $data['employee_name'] ?? '';
$month = $data['month'] ?? '';
$year = $data['year'] ?? '';
$main_salary = $data['main_salary'] ?? 0;
$basic_salary = $data['basic_salary'] ?? 0;
$house_rent = $data['house_rent'] ?? 0;
$utilities = $data['utilities'] ?? 0;
$gross_salary = $data['gross_salary'] ?? 0;
$provident_fund = $data['provident_fund'] ?? 0;
$leaves = $data['leaves'] ?? 0;
$income_tax = $data['income_tax'] ?? 0;
$total_deductions = $data['total_deductions'] ?? 0;
$medical_allowance = $data['medical_allowance'] ?? 0;
$bonus = $data['bonus'] ?? 0;
$total_additions = $data['total_additions'] ?? 0;
$net_salary = $data['net_salary'] ?? 0;

// Validation
if (!$employee_id || $employee_name === '' || $month === '' || $year === '') {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"Invalid input"]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO salary_slips 
    (employee_id, employee_name, month, year, main_salary, basic_salary, house_rent, utilities, gross_salary, provident_fund, leaves, income_tax, total_deductions, medical_allowance, bonus, total_additions, net_salary) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isssddddddddddddd",
    $employee_id, $employee_name, $month, $year,
    $main_salary, $basic_salary, $house_rent, $utilities,
    $gross_salary, $provident_fund, $leaves, $income_tax,
    $total_deductions, $medical_allowance, $bonus,
    $total_additions, $net_salary
);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success","message"=>"Salary slip saved successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>$stmt->error]);
}

$stmt->close();
$conn->close();