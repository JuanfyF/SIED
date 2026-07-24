<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';

if (!validateCSRFToken()) {
    die("Token CSRF invalido.");
}

$link = getDBConnection();

// Validar archivo
if (!isset($_POST['archive']) || empty($_POST['archive'])) {
    die("No se ha proporcionado un archivo.");
}

$filename = basename($_POST['archive']);
$ext = pathinfo($filename, PATHINFO_EXTENSION);
if (strtolower($ext) !== 'sql') {
    die("Solo se permiten archivos SQL.");
}

$filepath = __DIR__ . '/' . $filename;
if (!file_exists($filepath)) {
    die("Archivo no encontrado: " . htmlspecialchars($filename));
}

$tempLine = '';
$lines = file($filepath);
foreach ($lines as $line) {
    if (substr($line, 0, 2) == '--' || $line == '')
        continue;

    $tempLine .= $line;
    if (substr(trim($line), -1, 1) == ';')  {
        $stmt = $link->prepare($tempLine);
        if ($stmt) {
            $stmt->execute();
            $stmt->close();
        }
        $tempLine = '';
    }
}
echo "Tables imported successfully";
?>
