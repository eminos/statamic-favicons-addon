<?php

namespace Eminos\StatamicFavicons\Tags;

use Statamic\Tags\Tags;

class Favicons extends Tags
{
    protected static $handle = 'favicons';

    public function index(): string
    {
        $partialPath = config('statamic-favicons.partial');

        if (is_string($partialPath) && is_file($partialPath)) {
            return file_get_contents($partialPath) ?: '';
        }

        $dataPath = config('statamic-favicons.data');

        if (is_string($dataPath) && is_file($dataPath)) {
            $data = json_decode(file_get_contents($dataPath) ?: '', true);
            $markup = $data['markup'] ?? null;

            if (is_array($markup)) {
                return implode("\n", array_filter($markup, 'is_string'))."\n";
            }
        }

        if (config('app.debug') && config('statamic-favicons.debug_missing_comment')) {
            return '<!-- statamic-favicons: run `npx statamic-favicons generate` -->';
        }

        return '';
    }
}
