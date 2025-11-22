<?php
/* ===========================
   SETTINGS
=========================== */
$targetDir = "uploads/";
if (!is_dir($targetDir)) mkdir($targetDir);

/* LANGUAGE SUPPORT */
$lang = isset($_POST["lang"]) ? $_POST["lang"] : "en";

$text = [
    "en" => [
        "results" => "Upload Results",
        "download" => "Download APK",
        "file_error" => "Error uploading file",
        "not_apk" => "Skipped — only APK allowed:",
        "size_error" => "Skipped — file must be 1MB–500MB:",
    ],
    "cn" => [
        "results" => "上传结果",
        "download" => "下载 APK",
        "file_error" => "上传文件时发生错误",
        "not_apk" => "已跳过 — 只能上传 APK 文件:",
        "size_error" => "已跳过 — 文件大小需为 1MB–500MB:",
    ]
];
$L = $text[$lang];

/* FILE DATA */
$files = $_FILES["files"];
$totalFiles = count($files["name"]);

/* HTML HEADER */
echo '
<html>
<head>
    <meta charset="UTF-8">
    <title>'.$L["results"].'</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .glass {
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white p-6">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-center mb-10 text-blue-400">'.$L["results"].'</h1>
';

/* PROCESS EACH FILE */
for ($i = 0; $i < $totalFiles; $i++) {

    $name = basename($files["name"][$i]);
    $size = $files["size"][$i];
    $tmp  = $files["tmp_name"][$i];

    /* EXT CHECK */
    if (pathinfo($name, PATHINFO_EXTENSION) !== "apk") {
        echo "<p class='text-red-400 mb-3'>❌ {$L["not_apk"]} $name</p>";
        continue;
    }

    /* SIZE CHECK */
    if ($size < 1000000 || $size > 500000000) {
        echo "<p class='text-red-400 mb-3'>❌ {$L["size_error"]} $name</p>";
        continue;
    }

    /* SECURE FILE NAME */
    $cleanName = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
    $filename = time() . "_" . $cleanName;

    $filePath = $targetDir . $filename;

    if (move_uploaded_file($tmp, $filePath)) {

        $downloadLink = "download.php?file=" . urlencode($filename);
        $qrLink = "https://api.qrserver.com/v1/create-qr-code/?size=230x230&data=https://".$_SERVER["HTTP_HOST"]."/$downloadLink";

        echo '
            <div class="glass p-6 mb-8 rounded-2xl shadow-xl">
                <h2 class="text-xl font-semibold mb-3 text-blue-300">'.$cleanName.'</h2>

                <a href="'.$downloadLink.'" 
                   class="bg-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition inline-block mb-5">
                   📥 '.$L["download"].'
                </a>

                <div class="mt-2">
                    <img src="'.$qrLink.'" class="mx-auto rounded-xl shadow-lg">
                </div>
            </div>
        ';
    } else {
        echo "<p class='text-red-400'>{$L["file_error"]}: $name</p>";
    }
}

echo "</div></body></html>";
?>
