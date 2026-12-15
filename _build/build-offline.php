<?php
/**
 * Rewuu Feedback Forms — offline transport package builder.
 *
 * Mirrors the manifest and vehicle structure produced by MODX's
 * modPackageBuilder, without needing a MODX installation or database.
 *
 * Usage:
 *   php _build/build-offline.php
 */

require __DIR__ . '/build.config.php';

$root = dirname(__DIR__) . '/';
$pkgName = PKG_NAME_LOWER;
$version = PKG_VERSION;
$release = PKG_RELEASE;
$signature = $pkgName . '-' . $version . '-' . $release;

$docsDir = $root . 'core/components/rewuu/docs/';
$coreSource = $root . 'core/components/rewuu';
$snippetCode = file_get_contents($coreSource . '/snippets/rewuuFeedback.php');

/* Stable internal signatures, so repeated builds produce the same layout. */
$namespaceGuid = md5('rewuu.namespace.guid');
$namespaceSignature = md5('rewuu.namespace.signature');
$categoryGuid = md5('rewuu.category.guid');
$categorySignature = md5('rewuu.category.signature');
$snippetKey = md5('rewuuFeedback');

/* -------------------------------------------------------------------------
 * Namespace vehicle
 * ---------------------------------------------------------------------- */
$namespaceVehicle = [
    'unique_key' => 'name',
    'preserve_keys' => true,
    'update_object' => true,
    'resolve_files' => true,
    'resolve_php' => true,
    'namespace' => 'rewuu',
    'resolve' => null,
    'validate' => null,
    'vehicle_package' => 'transport',
    'vehicle_class' => 'xPDOObjectVehicle',
    'guid' => $namespaceGuid,
    'package' => 'modx',
    'class' => 'modNamespace',
    'signature' => $namespaceSignature,
    'native_key' => 'rewuu',
    'object' => json_encode([
        'name' => 'rewuu',
        'path' => '{core_path}components/rewuu/',
        'assets_path' => '',
    ]),
];

/* -------------------------------------------------------------------------
 * Snippet object (packaged as a related object of the category)
 * ---------------------------------------------------------------------- */
$snippetObject = [
    'id' => 0,
    'source' => 1,
    'property_preprocess' => 0,
    'name' => 'rewuuFeedback',
    'description' => 'Renders a link to a Rewuu feedback form.',
    'editor_type' => 0,
    'category' => 0,
    'cache_type' => 0,
    'locked' => 0,
    'properties' => '',
    'moduleguid' => '',
    'static' => 0,
    'static_file' => '',
    'content' => $snippetCode,
];

/* -------------------------------------------------------------------------
 * Category vehicle
 * ---------------------------------------------------------------------- */
$categoryVehicle = [
    'unique_key' => 'category',
    'preserve_keys' => false,
    'update_object' => true,
    'related_objects' => [
        'Snippets' => [
            $snippetKey => [
                'preserve_keys' => false,
                'update_object' => true,
                'unique_key' => 'name',
                'class' => 'modSnippet',
                'object' => json_encode($snippetObject),
            ],
        ],
    ],
    'related_object_attributes' => [
        'Snippets' => [
            'preserve_keys' => false,
            'update_object' => true,
            'unique_key' => 'name',
        ],
    ],
    'namespace' => 'rewuu',
    'validate' => null,
    'resolve' => [
        [
            'type' => 'file',
            'body' => json_encode([
                'source' => $signature . '/modCategory/' . $categorySignature . '/1/',
                'target' => "return MODX_CORE_PATH . 'components/';",
                'name' => 'rewuu',
            ]),
        ],
    ],
    'vehicle_package' => 'transport',
    'vehicle_class' => 'xPDOObjectVehicle',
    'guid' => $categoryGuid,
    'package' => 'modx',
    'class' => 'modCategory',
    'signature' => $categorySignature,
    'native_key' => 1,
    'object' => json_encode([
        'id' => 1,
        'parent' => 0,
        'category' => 'Rewuu',
        'rank' => 0,
    ]),
];

/* -------------------------------------------------------------------------
 * Manifest
 * ---------------------------------------------------------------------- */
$manifest = [
    'manifest-version' => '1.1',
    'manifest-attributes' => [
        'changelog' => file_get_contents($docsDir . 'changelog.txt'),
        'license' => file_get_contents($docsDir . 'license.txt'),
        'readme' => file_get_contents($docsDir . 'readme.txt'),
    ],
    'manifest-vehicles' => [
        [
            'vehicle_package' => 'transport',
            'vehicle_class' => 'xPDOObjectVehicle',
            'class' => 'modNamespace',
            'guid' => $namespaceGuid,
            'native_key' => 'rewuu',
            'filename' => 'modNamespace/' . $namespaceSignature . '.vehicle',
            'namespace' => 'rewuu',
        ],
        [
            'vehicle_package' => 'transport',
            'vehicle_class' => 'xPDOObjectVehicle',
            'class' => 'modCategory',
            'guid' => $categoryGuid,
            'native_key' => 1,
            'filename' => 'modCategory/' . $categorySignature . '.vehicle',
            'namespace' => 'rewuu',
        ],
    ],
];

/* -------------------------------------------------------------------------
 * Assemble the package directory
 * ---------------------------------------------------------------------- */
$workDir = sys_get_temp_dir() . '/' . $signature . '-' . bin2hex(random_bytes(4));
$pkgDir = $workDir . '/' . $signature;
$catVehicleDir = $pkgDir . '/modCategory';
$catDir = $catVehicleDir . '/' . $categorySignature;

function ensureDir(string $path): void
{
    if (!is_dir($path) && !mkdir($path, 0777, true) && !is_dir($path)) {
        throw new RuntimeException('Unable to create directory: ' . $path);
    }
}

function copyTree(string $source, string $target): void
{
    ensureDir($target);
    $items = scandir($source);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $from = $source . '/' . $item;
        $to = $target . '/' . $item;
        if (is_dir($from)) {
            copyTree($from, $to);
        } else {
            copy($from, $to);
        }
    }
}

ensureDir($pkgDir . '/modNamespace');
ensureDir($catVehicleDir);
ensureDir($catDir . '/1');
ensureDir($root . 'dist');

file_put_contents(
    $pkgDir . '/manifest.php',
    "<?php return " . var_export($manifest, true) . ";\n"
);
file_put_contents(
    $pkgDir . '/modNamespace/' . $namespaceSignature . '.vehicle',
    "<?php return " . var_export($namespaceVehicle, true) . ";\n"
);
file_put_contents(
    $catVehicleDir . '/' . $categorySignature . '.vehicle',
    "<?php return " . var_export($categoryVehicle, true) . ";\n"
);

/* Copy core component files (snippet source + docs) into the file resolver source. */
copyTree($coreSource, $catDir . '/1/rewuu');

/* -------------------------------------------------------------------------
 * Zip it
 * ---------------------------------------------------------------------- */
$zipPath = $root . 'dist/' . $signature . '.transport.zip';
if (file_exists($zipPath)) {
    unlink($zipPath);
}

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    throw new RuntimeException('Unable to create zip: ' . $zipPath);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($workDir, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);
foreach ($iterator as $file) {
    $absolute = $file->getPathname();
    $relative = substr($absolute, strlen($workDir) + 1);
    if ($file->isDir()) {
        $zip->addEmptyDir($relative);
    } else {
        $zip->addFile($absolute, $relative);
    }
}
$zip->close();

/* Clean up the temp tree. */
$cleanup = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($workDir, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::CHILD_FIRST
);
foreach ($cleanup as $file) {
    $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
}
rmdir($workDir);

echo "Built {$zipPath}\n";
echo "Signature: {$signature}\n";
