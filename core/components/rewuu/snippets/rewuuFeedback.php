<?php
/**
 * Rewuu Feedback snippet for MODX Revolution.
 *
 * Renders a call-to-action link to a Rewuu feedback form.
 *
 * Usage:
 *   [[rewuuFeedback? &form=`delivery`]]
 *   [[rewuuFeedback? &form=`https://rewuu.com/f/delivery` &label=`Tell us what you think` &style=`link`]]
 *
 * @var modX $modx
 * @var array $scriptProperties
 */

$form = isset($form) ? trim((string) $form) : '';
$label = isset($label) && trim((string) $label) !== ''
    ? trim((string) $label)
    : 'Share your feedback';
$style = isset($style) ? strtolower(trim((string) $style)) : 'button';
$extraClass = isset($class) ? trim((string) $class) : '';

if ($form === '') {
    return '<!-- rewuuFeedback: missing &form value -->';
}

// Accept either a short form code or a full Rewuu form URL.
if (preg_match('~^https?://(?:www\.)?rewuu\.com/f/([A-Za-z0-9_-]+)/?$~i', $form, $matches)) {
    $code = $matches[1];
} elseif (preg_match('~^[A-Za-z0-9_-]+$~', $form)) {
    $code = $form;
} else {
    return '<!-- rewuuFeedback: invalid &form value -->';
}

$url = 'https://rewuu.com/f/' . rawurlencode($code);
$labelHtml = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
$classAttr = 'rewuu-feedback';
$classAttr .= $style === 'link' ? ' rewuu-feedback--link' : ' rewuu-feedback--button';
if ($extraClass !== '') {
    $classAttr .= ' ' . htmlspecialchars($extraClass, ENT_QUOTES, 'UTF-8');
}

if ($style === 'link') {
    return '<a class="' . $classAttr . '" href="' . $url . '" target="_blank" rel="noopener noreferrer" data-rewuu-form="' . $code . '">' . $labelHtml . '</a>';
}

return '<a class="' . $classAttr . '" href="' . $url . '" target="_blank" rel="noopener noreferrer" data-rewuu-form="' . $code . '"'
    . ' style="display:inline-block;padding:0.75em 1.25em;border-radius:999px;background:#0b0b0c;color:#ffffff;text-decoration:none;font-weight:600;line-height:1.2;">'
    . $labelHtml . '</a>';
