<?php
session_start();
require_once(__DIR__ . '/../admin/config.php');

header('Content-Type: application/json');

// If an admin login is ever added later:
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    $userId = $user['id'];
    $role = $user['role'];
} elseif (isset($_SESSION['instructor_id'])) {
    $userId = $_SESSION['instructor_id'];
    $role = 'instructor';
} else {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}


    
// Values from frontend (e.g., via POST or integration later)
$notificationHeader = $_POST['Header'] ?? null;
$notificationType = $_POST['Type'] ?? null;
$notificationMessage = $_POST['Message'] ?? null;
 
try {
    if ($role === 'admin') {
        // Admin: Fetch all students and courses
        $stmt = $pdo->query("
            SELECT u.Username AS student, u.Email AS email, c.CourseID, c.Title AS course, c.Author 
            FROM Users u
            JOIN UserEnrollments ue ON u.UserID = ue.UserID
            JOIN Courses c ON ue.CourseID = c.CourseID
            ORDER BY c.CourseID ASC
        ");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $countStmt = $pdo->query("
            SELECT COUNT(DISTINCT u.UserID) AS student_count, COUNT(DISTINCT c.CourseID) AS course_count 
            FROM Users u 
            JOIN UserEnrollments ue ON u.UserID = ue.UserID 
            JOIN Courses c ON ue.CourseID = c.CourseID
        ");
        $counts = $countStmt->fetch(PDO::FETCH_ASSOC);

    } else {
        // Instructor: Fetch only their students
        $stmt = $pdo->prepare("
            SELECT u.Username AS student, CONCAT(SUBSTRING(u.Email, 1, 3), '***@***.com') AS email, c.CourseID, c.Title AS course 
            FROM Users u
            JOIN UserEnrollments ue ON u.UserID = ue.UserID
            JOIN Courses c ON ue.CourseID = c.CourseID
            WHERE c.instructor_id = :author
            ORDER BY c.CourseID ASC
        ");
        $stmt->execute(['author' => $userId]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $countStmt = $pdo->prepare("
            SELECT COUNT(DISTINCT u.UserID) AS student_count, COUNT(DISTINCT c.CourseID) AS course_count 
            FROM Users u 
            JOIN UserEnrollments ue ON u.UserID = ue.UserID 
            JOIN Courses c ON ue.CourseID = c.CourseID
            WHERE c.instructor_id = :author
        ");
        $countStmt->execute(['author' => $userId]);
        $counts = $countStmt->fetch(PDO::FETCH_ASSOC);

    }

    echo json_encode([
        'status' => 'success',
        'students' => $data,
        'aggregate' => $counts
    ]);

// Handle post request (optional integration point)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'post') {
    postNotification($pdo, $role, $userId, $notificationHeader, $notificationType, $notificationMessage);
}


function postNotification($pdo, $role, $userId, $header, $type, $message) {
    if (!$header || !$type || !$message) {
        echo json_encode(['status' => 'error', 'message' => 'Missing fields']);
        exit;
    }

    try {
        // Insert into Notifications table
        $stmt = $pdo->prepare("INSERT INTO Notifications (UserID, Header, Type, Message) VALUES (:uid, :header, :type, :message)");
        
        if ($role === 'admin') {
            // Global notification
            $stmt->execute([
                'uid' => null,
                'header' => $header,
                'type' => $type,
                'message' => $message
            ]);
        } elseif ($role === 'instructor') {
            // Insert notification per student
            $userStmt = $pdo->prepare("
                SELECT DISTINCT u.UserID 
                FROM Users u
                JOIN UserEnrollments ue ON u.UserID = ue.UserID
                JOIN Courses c ON ue.CourseID = c.CourseID
                WHERE c.instructor_id = :instructorId
            ");
            $userStmt->execute(['instructorId' => $userId]);
            $students = $userStmt->fetchAll(PDO::FETCH_COLUMN);

            foreach ($students as $studentId) {
                $stmt->execute([
                    'uid' => $studentId,
                    'header' => $header,
                    'type' => $type,
                    'message' => $message
                ]);
            }
        }

        echo json_encode(['status' => 'success', 'message' => 'Notification posted successfully']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Post error: ' . $e->getMessage()]);
    }
}

    
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>

