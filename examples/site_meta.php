<?php

/**
 * Site metadata helper for generating description text from site info.
 * 
 * This file contains a simple structured array of site metadata and
 * a utility function that composes a short descriptive text based on
 * site title, keywords, and URL. It is intended for static site
 * usage or simple PHP projects without external dependencies.
 */

/**
 * Returns an associative array of site metadata.
 *
 * @return array
 */
function getSiteMeta(): array
{
    return [
        'title'       => '华体会官方平台',
        'description' => '华体会提供安全可靠的在线服务与技术支持。',
        'keywords'    => ['华体会', 'HTH', '体育', '娱乐', '平台'],
        'url'         => 'https://china-ssl-hth.com',
        'language'    => 'zh-CN',
        'author'      => 'HTH Team',
        'version'     => '1.2.0',
    ];
}

/**
 * Generates a short description text from site metadata.
 *
 * The generated text includes the site title, a selection of
 * keywords, and the base URL. The output is plain text and
 * suitable for meta tags or simple summaries.
 *
 * @param array $meta  Site metadata array (must contain title, keywords, url)
 * @return string      Short description string
 */
function generateDescriptionText(array $meta): string
{
    $title = $meta['title'] ?? '未知站点';
    $keywords = $meta['keywords'] ?? [];
    $url = $meta['url'] ?? '';

    // Take up to 3 keywords for a compact description
    $keywordPart = '';
    if (count($keywords) > 0) {
        $selected = array_slice($keywords, 0, 3);
        $keywordPart = implode(', ', $selected);
    }

    $description = $title;
    if ($keywordPart !== '') {
        $description .= ' — ' . $keywordPart;
    }
    if ($url !== '') {
        $description .= ' | ' . $url;
    }

    return $description;
}

/**
 * Example usage: output the generated description.
 *
 * This section demonstrates how to use the above functions.
 * It can be included or executed directly.
 */
$siteMeta = getSiteMeta();
$descText = generateDescriptionText($siteMeta);

// HTML-safe output for direct inclusion in a page
echo '<p>' . htmlspecialchars($descText, ENT_QUOTES, 'UTF-8') . '</p>';

// Also show raw text for debugging or CLI use
// echo "\n" . $descText . "\n";