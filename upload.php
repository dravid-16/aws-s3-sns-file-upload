<?php

require 'vendor/autoload.php';

use Aws\S3\S3Client;
use Aws\Sns\SnsClient;

$bucket = 'balaji-file-upload-2026';

if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
    die("Please select a file.");
}

$file = $_FILES['file'];

try {

    $s3 = new S3Client([
        'version' => 'latest',
        'region'  => 'us-east-1'
    ]);

    $s3->putObject([
        'Bucket'     => $bucket,
        'Key'        => $file['name'],
        'SourceFile' => $file['tmp_name']
    ]);

    $sns = new SnsClient([
        'version' => 'latest',
        'region'  => 'us-east-1'
    ]);

    $sns->publish([
        'TopicArn' => 'arn:aws:sns:us-east-1:833822972649:File_Upload_Notification',
        'Message'  => 'New file uploaded: ' . $file['name'],
        'Subject'  => 'S3 File Upload Notification'
    ]);

    echo "<h2>File uploaded successfully!</h2>";

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();

}
?>
