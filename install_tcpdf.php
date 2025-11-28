<?php
// Script to manually download and install TCPDF

echo "Installing TCPDF library...\n";

// Create vendor directory if it doesn't exist
if (!is_dir('vendor')) {
    mkdir('vendor', 0755, true);
    echo "Created vendor directory\n";
}

// Create TCPDF directory
if (!is_dir('vendor/tecnickcom')) {
    mkdir('vendor/tecnickcom', 0755, true);
    echo "Created vendor/tecnickcom directory\n";
}

if (!is_dir('vendor/tecnickcom/tcpdf')) {
    mkdir('vendor/tecnickcom/tcpdf', 0755, true);
    echo "Created vendor/tecnickcom/tcpdf directory\n";
}

// Download TCPDF from GitHub
$zipUrl = 'https://github.com/tecnickcom/TCPDF/archive/refs/tags/6.6.2.zip';
$zipFile = 'tcpdf.zip';

echo "Downloading TCPDF from $zipUrl...\n";
if (file_put_contents($zipFile, file_get_contents($zipUrl))) {
    echo "Download completed\n";
    
    // Extract the ZIP file
    $zip = new ZipArchive;
    if ($zip->open($zipFile) === TRUE) {
        echo "Extracting files...\n";
        $zip->extractTo('vendor/tecnickcom/');
        $zip->close();
        
        // Rename the extracted directory
        rename('vendor/tecnickcom/TCPDF-6.6.2', 'vendor/tecnickcom/tcpdf');
        echo "Extracted and renamed directory\n";
        
        // Create autoload file
        $autoloadContent = '<?php
require_once __DIR__ . "/tecnickcom/tcpdf/tcpdf.php";
';
        file_put_contents('vendor/autoload.php', $autoloadContent);
        echo "Created autoload file\n";
        
        // Delete the ZIP file
        unlink($zipFile);
        echo "Deleted ZIP file\n";
        
        echo "TCPDF installation completed successfully!\n";
    } else {
        echo "Failed to extract ZIP file\n";
    }
} else {
    echo "Failed to download TCPDF\n";
}
?> 