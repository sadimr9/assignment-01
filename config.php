<?php
$siteName = "Student Management System";
$author = "Sadi Chowdhury";
$dataFile = __DIR__ . "/data/students.json";

require_once __DIR__ . "/StudentManager.php";


$message = "";

if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'created':
            $message = "✅ Student record created successfully.";
            break;
        case 'id_exists':
            $message = "⚠️ This student ID already exists.";
            break;
        case 'updated':
            $message = "✅ Student record updated successfully.";
            break;
        case 'not_found':
            $message = "❌ Student record not found.";
            break;
        case 'invalid_data':
            $message = "⚠️ Invalid input data. Please check all fields.";
            break;
        case 'invalid_id':
            $message = "⚠️ Invalid student ID.";
            break;
        case 'error':
            $message = "🚫 Something went wrong. Please try again.";
            break;
        case 'deleted':
            $message = "🗑️ Student record deleted successfully.";
            break;
        case 'invalid_request':
            $message = "⚠️ Invalid request method.";
            break;
    }
}