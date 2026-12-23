<?php

namespace App\Services;

/**
 * Text and photos of the About pages. The homepage shows some of it too.
 */
class AboutContent extends PageContent
{
    public function __construct()
    {
        parent::__construct('about');
    }

    /**
     * @return list<array{name: string, description: string}>
     */
    public function affiliations(): array
    {
        return array_map(function (string $block): array {
            [$name, $description] = array_pad(preg_split('/\R/u', $block, 2), 2, '');

            return ['name' => trim($name), 'description' => trim($description)];
        }, $this->paragraphs('affiliations'));
    }
}
