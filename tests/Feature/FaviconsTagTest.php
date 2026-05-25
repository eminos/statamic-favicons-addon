<?php

use Statamic\Facades\Parse;

afterEach(function () {
    @unlink(resource_path('views/partials/favicons.antlers.html'));
    @unlink(resource_path('favicons.json'));
});

it('renders the generated partial when present', function () {
    if (! is_dir(resource_path('views/partials'))) {
        mkdir(resource_path('views/partials'), 0755, true);
    }

    file_put_contents(resource_path('views/partials/favicons.antlers.html'), '<link rel="icon" href="/assets/favicons/favicon.svg">');

    expect((string) Parse::template('{{ favicons }}', [], [], true))
        ->toContain('/assets/favicons/favicon.svg');
});

it('falls back to generated json markup', function () {
    file_put_contents(resource_path('favicons.json'), json_encode([
        'markup' => [
            '<link rel="icon" href="/assets/favicons/favicon.svg">',
        ],
    ]));

    expect((string) Parse::template('{{ favicons }}', [], [], true))
        ->toContain('/assets/favicons/favicon.svg');
});

it('renders a debug comment when generated output is missing in debug mode', function () {
    config()->set('app.debug', true);

    expect((string) Parse::template('{{ favicons }}', [], [], true))
        ->toContain('npx statamic-favicons generate');
});

it('renders nothing when generated output is missing outside debug mode', function () {
    config()->set('app.debug', false);

    expect((string) Parse::template('{{ favicons }}', [], [], true))
        ->toBe('');
});
