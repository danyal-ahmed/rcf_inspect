<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['fileName'])) {
        $fileName = $_POST['fileName'];

        if (isset($_SESSION['uploaded_files'])) {
            $uploadedFiles = $_SESSION['uploaded_files'];

            if (($key = array_search($fileName, $uploadedFiles)) !== false) {
                unset($uploadedFiles[$key]);
                $_SESSION['uploaded_files'] = array_values($uploadedFiles);
            }
        }

        $filePath = 'station_files/' . $fileName;
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        echo json_encode(['status' => 'success', 'message' => 'File deleted']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'File name not provided']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>