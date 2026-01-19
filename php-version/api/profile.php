<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$db = Database::getInstance();
$conn = $db->getConnection();
$student_id = getSession('student_id');

// Get student data with subjects
$stmt = $conn->prepare("
    SELECT s.*, 
           GROUP_CONCAT(CONCAT_WS('|', ss.subject_name, ss.subject_code, ss.credits) SEPARATOR '^') as subjects_json
    FROM students s
    LEFT JOIN student_subjects ss ON s.id = ss.student_id
    WHERE s.id = ?
    GROUP BY s.id
");

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit();
}

$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Student not found']);
    $stmt->close();
    exit();
}

$student = $result->fetch_assoc();
$stmt->close();

// Parse subjects
$subjects = [];
if (!empty($student['subjects_json'])) {
    $subjectStrings = explode('^', $student['subjects_json']);
    foreach ($subjectStrings as $subjectString) {
        $parts = explode('|', $subjectString);
        if (count($parts) === 3) {
            $subjects[] = [
                'name' => $parts[0],
                'code' => $parts[1],
                'credits' => (int)$parts[2]
            ];
        }
    }
}
unset($student['subjects_json']);

// Format response
$response = [
    'success' => true,
    'data' => [
        'id' => $student['id'],
        'registrationNumber' => $student['registration_number'],
        'name' => $student['name'],
        'fatherName' => $student['father_name'],
        'motherName' => $student['mother_name'],
        'dateOfBirth' => $student['date_of_birth'],
        'gender' => $student['gender'],
        'category' => $student['category'],
        'bloodGroup' => $student['blood_group'],
        'email' => getSession('email', 'N/A'),
        'phone' => $student['phone'],
        'address' => $student['address'],
        'programme' => $student['programme'],
        'department' => $student['department'],
        'semester' => $student['semester'],
        'batch' => $student['batch'],
        'enrollmentYear' => (int)$student['enrollment_year'],
        'rollNumber' => $student['roll_number'],
        'cgpa' => (float)$student['cgpa'],
        'attendance' => $student['attendance'],
        'subjects' => $subjects
    ]
];

echo json_encode($response);
