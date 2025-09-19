<?php
require '../../vendor/autoload.php';

use setasign\Fpdi\Fpdi;

if (isset($_GET['img'])) {
    $imgPath = urldecode($_GET['img']);

    // Define custom square page size (210mm x 210mm)
    $customPageWidth = 210;
    $customPageHeight = 210;

    // Create a new PDF instance with the custom page size
    $pdf = new Fpdi();
    $pdf->AddPage('P', array($customPageWidth, $customPageHeight));

    // Calculate image dimensions to fit within the square page
    list($imageWidth, $imageHeight) = getimagesize($imgPath);
    $aspectRatio = $imageWidth / $imageHeight;
    if ($aspectRatio > 1) {
        // Landscape image, set width to page width
        $imageWidth = $customPageWidth;
        $imageHeight = $imageWidth / $aspectRatio;
    } else {
        // Portrait image, set height to page height
        $imageHeight = $customPageHeight;
        $imageWidth = $imageHeight * $aspectRatio;
    }

    // Calculate image position to center it on the page
    $x = ($customPageWidth - $imageWidth) / 2;
    $y = ($customPageHeight - $imageHeight) / 2;

    // Add the image to the PDF
    $pdf->Image($imgPath, $x, $y, $imageWidth);

    // Output the PDF as a download
  // Output the PDF as a download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="certificate.pdf"');
$pdf->Output();

} else {
    echo 'Image path not provided.';
}

?>
