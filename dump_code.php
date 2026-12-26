<?php
// dump_code.php - I-list lahat ng files/folders at contents
// I-open sa browser: http://localhost/tes_web/dump_code.php

$root = __DIR__; // current directory (tes_web)

// Files/folders na hindi isasama (para hindi masyadong malaki)
$skipDirs = ['.git', 'vendor', 'node_modules'];
$skipFiles = ['dump_code.php']; // wag isama ang sarili

function listAll($dir, $root, $skipDirs, $skipFiles, &$out) {
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;

        $path = $dir . DIRECTORY_SEPARATOR . $item;
        $rel  = str_replace($root . DIRECTORY_SEPARATOR, '', $path);

        if (is_dir($path)) {
            if (in_array($item, $skipDirs, true)) continue;
            $out[] = ['type' => 'dir',  'rel' => $rel, 'path' => $path];
            listAll($path, $root, $skipDirs, $skipFiles, $out);
        } else {
            if (in_array($item, $skipFiles, true)) continue;
            $out[] = ['type' => 'file', 'rel' => $rel, 'path' => $path];
        }
    }
}

$items = [];
listAll($root, $root, $skipDirs, $skipFiles, $items);

// Output bilang plain text para madaling i-copy-paste
header('Content-Type: text/plain; charset=utf-8');

echo "========================================\n";
echo "PROJECT DUMP: " . $root . "\n";
echo "Generated: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

// Directory tree
echo "### DIRECTORY TREE ###\n";
foreach ($items as $it) {
    $prefix = ($it['type'] === 'dir') ? '[DIR]  ' : '[FILE] ';
    echo $prefix . $it['rel'] . "\n";
}
echo "\n\n";

// Contents ng bawat file
echo "### FILE CONTENTS ###\n\n";
foreach ($items as $it) {
    if ($it['type'] !== 'file') continue;

    $size = filesize($it['path']);
    echo "========================================\n";
    echo "FILE: " . $it['rel'] . " (" . $size . " bytes)\n";
    echo "========================================\n";

    // Skip masyadong malaki (optional safety)
    if ($size > 2 * 1024 * 1024) { // > 2MB
        echo "[SKIPPED: file too large]\n\n";
        continue;
    }

    $content = @file_get_contents($it['path']);
    if ($content === false) {
        echo "[ERROR: cannot read file]\n\n";
        continue;
    }

    echo $content;
    if (substr($content, -1) !== "\n") echo "\n";
    echo "\n\n";
}