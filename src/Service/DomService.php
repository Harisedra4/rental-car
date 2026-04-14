<?php

namespace App\Service;

use DOMDocument;

class DomService
{
    public static function getTextContent(string $html): string
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html); // @ pour éviter les warnings

        $tagsToRemove = ['head', 'style', 'script'];
        foreach ($tagsToRemove as $tag) {
            $elements = $dom->getElementsByTagName($tag);
            for ($i = $elements->length - 1; $i >= 0; $i--) {
                $elements->item($i)->parentNode->removeChild($elements->item($i));
            }
        }
        $text = $dom->textContent;

        $lines = explode("\n", $text);
        $cleanedLines = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '') {
                $cleanedLines[] = $line;
            }
        }

        return implode("\n", $cleanedLines);
    }
}