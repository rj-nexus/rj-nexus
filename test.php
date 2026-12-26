<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== RJ Commands ===\n";
$found = 0;
foreach ($kernel->all() as $name => $cmd) {
    if (str_starts_with($name, 'rj:')) {
        echo "  $name\n";
        $found++;
    }
}
echo "Total: $found\n";

echo "\n=== Reflection check ===\n";
$classes = [
    'App\\Console\\Commands\\CheckUpdates',
    'App\\Console\\Commands\\ExportDefaultContent',
    'App\\Console\\Commands\\ExportThemeDemoCommand',
    'App\\Console\\Commands\\ExtractTranslationsCommand',
    'App\\Console\\Commands\\GenerateAiContext',
    'App\\Console\\Commands\\RjExportDemoCommand',
    'App\\Console\\Commands\\RunAutoBackupCommand',
    'App\\Console\\Commands\\TestRoutesCommand',
];

foreach ($classes as $cls) {
    echo "\n$cls\n";
    if (!class_exists($cls)) {
        echo "  [ERROR] class not found\n";
        continue;
    }
    $r = new ReflectionClass($cls);
    echo "  abstract: " . ($r->isAbstract() ? 'yes' : 'no') . "\n";
    try {
        $obj = $r->newInstance();
        echo "  name: " . $obj->getName() . "\n";
        echo "  desc: " . $obj->getDescription() . "\n";
    } catch (Throwable $e) {
        echo "  [ERROR] " . $e->getMessage() . "\n";
    }
}