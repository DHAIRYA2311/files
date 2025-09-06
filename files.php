<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Get rendered HTML directly from Python
$html = $_POST['html_content'] ?? '';
$mode = $_POST['mode'] ?? 'daily';

if (empty($html)) {
    http_response_code(400);
    echo "Error: No HTML content received.";
    exit;
}

// Setup Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Return PDF back to Python
header('Content-Type: application/pdf');
header("Content-Disposition: inline; filename=timetable_{$mode}.pdf");
echo $dompdf->output();
exit;
