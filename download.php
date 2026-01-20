<?php
// 1. Basic Security Check
if (!isset($_GET['file'])) {
    header("Location: index.php");
    exit;
}

$file_name = basename($_GET['file']); 

// 2. Advanced Security Check (Prevent downloading unauthorized files like database credentials)
// We only allow files that end with '.php' AND do not contain directory traversal attempts ('..')
if (substr($file_name, -4) !== '.php' || strpos($file_name, '..') !== false) {
    die("Invalid file request.");
}

// Define the full path to the file (assuming lessons are in the root directory)
$file_path = __DIR__ . '/' . $file_name;

if (file_exists($file_path)) {
    // 3. Set HTTP Headers to Force Download
    
    // Clear any output buffer to ensure headers are sent cleanly
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    header('Content-Description: File Transfer');
    // Force the browser to treat the file as an attachment
    header('Content-Disposition: attachment; filename="' . $file_name . '"');
    // Specify the file type (using text/plain so the source code is downloaded)
    header('Content-Type: text/plain'); 
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    // Tell the browser the file size
    header('Content-Length: ' . filesize($file_path));
    

    // 4. Read the file and output its contents
    readfile($file_path);
    exit;
} else {
    // Handle File Not Found
    http_response_code(404);
    die("Error: Lesson file not found.");
}
?>