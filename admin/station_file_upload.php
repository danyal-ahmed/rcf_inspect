<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$targetDir = "station_files/";
$uploadStatus = 1;

// Create uploads directory if it doesn't exist
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

// Define allowed MIME types
$allowedMimeTypes = [
    'application/msword', // .doc
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
    'application/vnd.ms-excel', // .xls
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
    'application/vnd.ms-powerpoint', // .ppt
    'application/vnd.openxmlformats-officedocument.presentationml.presentation', // .pptx
    'application/pdf', // .pdf
    'image/jpeg', // .jpg, .jpeg
    'image/png', // .png
    'image/gif', // .gif
    'image/bmp', // .bmp
    'image/webp', // .webp
    'image/tiff', // .tiff
    'application/vnd.google-apps.document', // Google Docs
    'application/vnd.google-apps.spreadsheet', // Google Sheets
    'application/vnd.google-apps.presentation', // Google Slides
];

// Check for upload errors
if (empty($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded.']);
    exit;
}

// Check for upload errors
if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'File upload error.']);
    exit;
}

$fileName = $_FILES['file']['name'];
$fileTmpPath = $_FILES['file']['tmp_name'];
$fileSize = $_FILES['file']['size'];
$fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
//$fileMimeType = mime_content_type($fileTmpPath); // Get the MIME type of the uploaded file

$file_name_explode = explode('^^',$_FILES['file']['name']);
$file_title = $file_name_explode[0];



// Validate file size
if ($fileSize > 5 * 1024 * 1024) { // 5 MB
    echo json_encode(['status' => 'error', 'message' => 'File size exceeds 5 MB.']);
    exit;
}


/*
// Validate MIME type
if (!in_array($fileMimeType, $allowedMimeTypes)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid file type.']);
    exit;
}
*/


$targetFilePath = $targetDir . basename($fileName);

// Move uploaded file to target directory
if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
    // Store the uploaded file name in the session
    $_SESSION['uploaded_files'][] = $fileName;
    $_SESSION['uploaded_files_details'][$fileName]['file_title'] = $file_title;  
    
    $converted_file_size = converted_file_size($fileSize);

    $_SESSION['uploaded_files_details'][$fileName]['size'] = $converted_file_size;
    $_SESSION['uploaded_files_details'][$fileName]['type'] = $fileExtension;
    //$_SESSION['uploaded_files_details'][$fileName]['type'] = 'Excel';

    
    

    echo json_encode(['status' => 'success', 'message' => 'File uploaded successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to upload file']);
}


function converted_file_size($fileSize) {

    // Convert bytes to megabytes
    $fileSizeMB = $fileSize / 1048576;  

    // Check if file size is less than 1 MB
    if ($fileSizeMB < 1) {
        // Convert to kilobytes
        $fileSizeKB = $fileSize / 1024; // 1024 bytes in a KB
        $fileSizeKB = round($fileSizeKB);
        return $fileSizeKB . " KB";
    } else {
        // Round to one decimal place
        $fileSizeMB = round($fileSizeMB, 1);
        return $fileSizeMB . " MB";
    }
}
?>