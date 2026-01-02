<?php
class Html2Pdf {
    public function convert($html, $filename) {
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Create temporary files
        $tmpInput = tempnam(sys_get_temp_dir(), 'html_');
        file_put_contents($tmpInput, $html);
        
        // Path to wkhtmltopdf executable - update this path according to your installation
        $wkhtmltopdf = '"C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe"';
        
        // Command with options for better PDF output
        $command = $wkhtmltopdf . " --page-size A4 --margin-top 10 --margin-right 10 --margin-bottom 10 --margin-left 10 --encoding UTF-8 " . $tmpInput . " -";
        
        // Execute command and get PDF content
        $pdf = shell_exec($command);
        
        // Clean up temporary file
        unlink($tmpInput);
        
        // Output PDF content
        echo $pdf;
        exit;
    }
}
