<?php

namespace App\Support;

/** Plain-text structure only. Views must escape every text field. */
final class ArticleBody
{
    public static function blocks(string $body): array
    {
        $blocks = [];
        $paragraph = [];
        $heading = 0;
        $flush = static function () use (&$blocks, &$paragraph): void {
            if ($paragraph !== []) {
                $blocks[] = ['type' => 'paragraph', 'text' => implode("\n", $paragraph)];
                $paragraph = [];
            }
        };
        foreach (preg_split('/\R/u', $body) ?: [] as $line) {
            if (preg_match('/^#{2,3}\s+(.+)$/u', $line, $match)) {
                $flush();
                $blocks[] = ['type' => 'heading', 'text' => $match[1], 'id' => 'article-section-'.++$heading];
            } elseif (trim($line) === '') {
                $flush();
            } else {
                $paragraph[] = $line;
            }
        }
        $flush();
        return $blocks;
    }
}
