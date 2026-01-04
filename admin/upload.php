<?php
// upload.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $uploadDir = 'station_files/'; // Directory to store uploaded files
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
  }

  foreach ($_FILES['files']['tmp_name'] as $key => $tmpName) {
    $fileName = basename($_FILES['files']['name'][$key]);
    $filePath = $uploadDir . $fileName;


    if (move_uploaded_file($tmpName, $filePath)) {
      // Save file metadata to the database
      // Example: Insert into `files` table
      /*
      $stmt = $pdo->prepare("INSERT INTO files (station_id, file_name, file_path) VALUES (?, ?, ?)");
      $stmt->execute([$stationId, $fileName, $filePath]);
      */
    }
  }

  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>