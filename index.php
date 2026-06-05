//Attempting a pull requesst


<?php

require_once __DIR__ . '/vendor/autoload.php';

use Foondamate\PrivatePHPPackageProofOfConcept\ConvertMD2HTML;

$converter = new ConvertMD2HTML();

$markdown = <<<MD
# Hi

## Hi

| Name | Age | City |
| --- | --- | --- |
| John | 25 | Lagos |
| Jane | 30 | Cape Town |
MD;

$html = $converter->convertToMarkdown($markdown);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ConvertMD2HTML Demo</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f4f4f4; }
        pre { background: #f8f8f8; padding: 16px; overflow-x: auto; }
    </style>
</head>
<body>
    <?= $html ?>

    <h2>Raw HTML</h2>
    <pre><?= htmlspecialchars($html) ?></pre>
</body>
</html>