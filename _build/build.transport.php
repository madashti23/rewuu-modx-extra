<?php
/**
 * Rewuu Feedback Forms — MODX package builder.
 *
 * Usage:
 *   MODX_BASE_PATH=/path/to/modx/ php _build/build.transport.php
 *
 * Requires a working MODX installation (core/model/modx/modx.class.php).
 * For a no-MODX build, use _build/build-offline.php.
 */

$mtime = microtime();
$mtime = explode(' ', $mtime);
$mtime = $mtime[1] + $mtime[0];
$tstart = $mtime;
set_time_limit(0);

$root = dirname(__DIR__) . '/';
$sources = [
    'root' => $root,
    'build' => $root . '_build/',
    'source_core' => $root . 'core/components/rewuu',
    'docs' => $root . 'core/components/rewuu/docs/',
];

require_once __DIR__ . '/build.config.php';
require_once MODX_CORE_PATH . 'model/modx/modx.class.php';

/** @var modX $modx */
$modx = new modX();
$modx->initialize('mgr');
$modx->setLogLevel(modX::LOG_LEVEL_INFO);
$modx->setLogTarget(XPDO_CLI_MODE ? 'ECHO' : 'HTML');

/** @var \MODX\Revolution\Transport\modPackageBuilder $builder */
$builder = new \MODX\Revolution\Transport\modPackageBuilder($modx);
$builder->createPackage(PKG_NAME_LOWER, PKG_VERSION, PKG_RELEASE);
$builder->registerNamespace(PKG_NAME_LOWER, false, true, '{core_path}components/' . PKG_NAME_LOWER . '/');

$modx->log(modX::LOG_LEVEL_INFO, 'Created transport package and namespace.');

/* -------------------------------------------------------------------------
 * Category + snippet
 * ---------------------------------------------------------------------- */
$category = $modx->newObject('modCategory');
$category->set('id', 1);
$category->set('category', PKG_CATEGORY);

$snippet = $modx->newObject('modSnippet');
$snippet->fromArray([
    'id' => 0,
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
    'source' => 1,
    'snippet' => file_get_contents($sources['source_core'] . '/snippets/rewuuFeedback.php'),
], '', true, true);

$category->addMany([$snippet]);

$vehicle = $builder->createVehicle($category, [
    xPDOTransport::UNIQUE_KEY => 'category',
    xPDOTransport::PRESERVE_KEYS => false,
    xPDOTransport::UPDATE_OBJECT => true,
    xPDOTransport::RELATED_OBJECTS => true,
    xPDOTransport::RELATED_OBJECT_ATTRIBUTES => [
        'Snippets' => [
            xPDOTransport::PRESERVE_KEYS => false,
            xPDOTransport::UPDATE_OBJECT => true,
            xPDOTransport::UNIQUE_KEY => 'name',
        ],
    ],
]);

/* Copy the component files on install / upgrade. */
$vehicle->resolve('file', [
    'source' => $sources['source_core'],
    'target' => "return MODX_CORE_PATH . 'components/';",
]);

$builder->putVehicle($vehicle);

$builder->setPackageAttributes([
    'changelog' => file_get_contents($sources['docs'] . 'changelog.txt'),
    'license' => file_get_contents($sources['docs'] . 'license.txt'),
    'readme' => file_get_contents($sources['docs'] . 'readme.txt'),
]);

$modx->log(modX::LOG_LEVEL_INFO, 'Packing transport package...');
$builder->pack();

$tend = microtime();
$tend = explode(' ', $tend);
$tend = $tend[1] + $tend[0];
$modx->log(modX::LOG_LEVEL_INFO, sprintf('Build completed in %.4f s.', $tend - $tstart));
