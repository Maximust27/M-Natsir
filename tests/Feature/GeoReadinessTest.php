<?php

use App\Support\Content\TopicCatalog;

it('keeps the existing public pages and three topic URLs', function () {
    expect(config('seo.sitemap_routes'))->toBe(['home', 'about', 'articles', 'library', 'media'])
        ->and(array_keys(TopicCatalog::all()))->toBe([
            'anti-pencucian-uang',
            'pencucian-uang-profesional',
            'intelijen-keuangan',
        ]);
});

it('renders general-interest concepts in initial HTML with attributed sources', function (string $slug, array $terms) {
    $topic = TopicCatalog::find($slug);
    $response = $this->get(route('topics.show', ['slug' => $slug]))
        ->assertOk()
        ->assertSee('peta bacaan editorial, bukan tulisan asli M. Natsir Kongah')
        ->assertSee('Rujukan konsep:');

    foreach ($terms as $term) {
        $response->assertSee($term);
    }

    foreach ($topic['conceptReferences'] as $reference) {
        expect($reference['url'])->toStartWith('https://');
        $response->assertSee($reference['label'])
            ->assertSee('href="'.e($reference['url']).'"', false);
    }

    preg_match('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $response->getContent(), $match);
    $schema = json_decode($match[1] ?? '', true, 512, JSON_THROW_ON_ERROR);
    $page = collect($schema['@graph'])->firstWhere('@type', 'WebPage');

    expect($page['about'])->toBe(['@type' => 'Thing', 'name' => $topic['heading']])
        ->and(array_column($page['citation'], 'url'))->toBe(array_column($topic['conceptReferences'], 'url'))
        ->and(array_column($page['citation'], 'name'))->toBe(array_column($topic['conceptReferences'], 'label'))
        ->and(array_column($schema['@graph'], '@type'))->not->toContain('Article');
})->with([
    'AML' => ['anti-pencucian-uang', ['money laundering', 'TPPU', 'Placement, layering, dan integration', 'pemulihan aset']],
    'PML' => ['pencucian-uang-profesional', ['professional money laundering', 'white-collar crime', 'kejahatan kerah putih']],
    'financial intelligence' => ['intelijen-keuangan', ['financial intelligence', 'beneficial ownership', 'judi online', 'aset kripto']],
]);

it('keeps public search crawling opt-in without separate bot exceptions', function () {
    config()->set('seo.allow_indexing', false);

    expect($this->get(route('robots'))->assertOk()->getContent())
        ->toBe("User-agent: *\nDisallow: /\n");

    config()->set('seo.allow_indexing', true);

    expect($this->get(route('robots'))->assertOk()->getContent())
        ->toBe("User-agent: *\nAllow: /\nSitemap: ".route('sitemap')."\n");
});
