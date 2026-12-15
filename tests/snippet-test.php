<?php
/**
 * Standalone checks for the rewuuFeedback snippet.
 * Usage: php tests/snippet-test.php
 */

$snippetFile = dirname(__DIR__) . '/core/components/rewuu/snippets/rewuuFeedback.php';
$failures = 0;

function renderSnippet(string $file, array $scriptProperties): string
{
    // MODX extracts each snippet property into the local scope before including the snippet.
    extract($scriptProperties, EXTR_SKIP);
    $result = include $file;
    return is_string($result) ? $result : '';
}

function check(string $name, bool $condition, string $detail = ''): void
{
    global $failures;
    if ($condition) {
        echo "PASS  {$name}\n";
    } else {
        $failures++;
        echo "FAIL  {$name}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
    }
}

$out = renderSnippet($snippetFile, ['form' => 'delivery']);
check('short code builds the form URL', str_contains($out, 'href="https://rewuu.com/f/delivery"'), $out);
check('default label is present', str_contains($out, 'Share your feedback'), $out);
check('opens in a new tab with noopener', str_contains($out, 'target="_blank"') && str_contains($out, 'rel="noopener noreferrer"'), $out);

$out = renderSnippet($snippetFile, ['form' => 'https://rewuu.com/f/k8m2x9p4']);
check('full Rewuu URL is accepted', str_contains($out, 'href="https://rewuu.com/f/k8m2x9p4"'), $out);

$out = renderSnippet($snippetFile, ['form' => 'delivery', 'style' => 'link', 'label' => 'Tell us what you think', 'class' => 'my-cta']);
check('link style omits the button style', !str_contains($out, 'border-radius'), $out);
check('custom label is escaped and shown', str_contains($out, 'Tell us what you think'), $out);
check('custom class is applied', str_contains($out, 'rewuu-feedback--link') && str_contains($out, 'my-cta'), $out);

$out = renderSnippet($snippetFile, ['form' => 'delivery', 'label' => '<script>alert(1)</script>']);
check('label HTML is escaped', !str_contains($out, '<script>') && str_contains($out, '&lt;script&gt;'), $out);

$out = renderSnippet($snippetFile, ['form' => 'not a form']);
check('invalid form value is rejected', str_contains($out, 'invalid &form value'), $out);

$out = renderSnippet($snippetFile, []);
check('missing form value is reported', str_contains($out, 'missing &form value'), $out);

echo $failures === 0 ? "\nAll snippet tests passed.\n" : "\n{$failures} snippet test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
