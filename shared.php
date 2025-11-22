<?php
$lang = isset($_GET["lang"]) ? $_GET["lang"] : "en";

$text = [
    "en" => [
        "title" => "Shared Files",
        "download" => "Download",
        "no_files" => "No files uploaded yet.",
        "switch" => "Switch to Chinese"
    ],
    "cn" => [
        "title" => "共享文件",
        "download" => "下载",
        "no_files" => "暂时没有上传的文件。",
        "switch" => "切换到英文"
    ]
];

$L = $text[$lang];
?>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $L["title"] ?></title>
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

<div class="max-w-5xl mx-auto">
    
    <div class="flex justify-between mb-6">
        <h1 class="text-4xl font-bold text-blue-400"><?= $L["title"] ?></h1>

        <a class="text-blue-300 underline"
           href="?lang=<?= $lang == 'en' ? 'cn' : 'en' ?>">
            <?= $L["switch"] ?>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php
        $files = glob("uploads/*.apk");

        if (!$files) {
            echo "<p class='text-gray-300'>{$L["no_files"]}</p>";
        }

        foreach ($files as $file):
            $base = basename($file);
            $downloadLink = "download.php?file=" . urlencode($base);
            $qr = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=https://".$_SERVER["HTTP_HOST"]."/$downloadLink";
        ?>

        <div class="glass p-6 rounded-2xl shadow-xl">
            <h2 class="text-xl mb-3 text-blue-300"><?= $base ?></h2>

            <a href="<?= $downloadLink ?>"
               class="bg-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition inline-block mb-4">
                📥 <?= $L["download"] ?>
            </a>

            <img src="<?= $qr ?>" class="rounded-xl mx-auto shadow-lg">

        </div>

        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
