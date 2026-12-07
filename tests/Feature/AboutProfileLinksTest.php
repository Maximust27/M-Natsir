<?php

function aboutPersonalProfilesHtml(string $html): string
{
    preg_match('~<div[^>]*aria-label="Profil profesional"[^>]*>(.*?)</div>~s', $html, $match);

    return $match[1] ?? '';
}

it('shows curated professional profiles without contact actions', function () {
    $html = $this->get(route('about'))->assertOk()->getContent();
    $profiles = aboutPersonalProfilesHtml($html);

    expect($profiles)
        ->toContain('LinkedIn')
        ->toContain('Kumparan')
        ->toContain('Academia.edu')
        ->toContain('Artikel Majalah Editor')
        ->toContain('Academia.edu (arsip lain)')
        ->toContain('https://ui.academia.edu/NatsirKongah')
        ->not->toContain('Profil PPATK / PPID')
        ->not->toContain('https://ppid.ppatk.go.id/?p=1222')
        ->toContain('Opini Kontan')
        ->toContain('https://insight.kontan.co.id/news/ketika-akta-menjadi-mesin-pencuci-uang')
        ->toContain('Opini Republika')
        ->toContain('https://analisis.republika.co.id/berita/tkkjqf393/bank-harus-mengenal-siapa-di-balik-uang')
        ->toContain('Seminar Universitas Janabadra')
        ->toContain('https://hukum.janabadra.ac.id/2024/seminar-nasional-relevansi-penuntutan-tindak-pidana-pencucian-uang-dengan-tindak-pidana-korupsi/')
        ->toContain('Kumpulan Berita ANTARA')
        ->toContain('https://www.antaranews.com/tag/natsir-kongah')
        ->toContain('Kolom detikNews')
        ->toContain('https://news.detik.com/kolom/d-8487238/ketika-judi-online-bertemu-kripto-ancaman-baru-pencucian-uang-digital')
        ->toContain('Opini The Jakarta Post')
        ->toContain('https://www.thejakartapost.com/news/2009/07/27/campaign-funding-lesson-watergate')
        ->toContain('Ulasan Opini Harian Kompas')
        ->toContain('https://www.youtube.com/watch?v=atBJgiil77Y')
        ->toContain('Artikel Terbaru Majalah Editor')
        ->toContain('https://majalaheditor.com/insight/korupsi-proyek-pemerintah-sebelum-uang-negara-dicuri/')
        ->not->toContain('WhatsApp')
        ->not->toContain('href=""');
});

it('links the existing cv download from about and home', function () {
    $url = route('cv.download');

    $this->get(route('about'))->assertOk()->assertSee('href="'.$url.'"', false)->assertSee('Download CV');
    $this->get(route('home'))->assertOk()->assertSee('href="'.$url.'"', false)->assertDontSee('Inquiries & Consultations');
});

it('adds the Academia author profile to Person sameAs without declaring an article as a social identity', function () {
    $sameAs = config('seo.person.same_as');

    expect($sameAs)
        ->toContain('https://independent.academia.edu/NatsirKongah')
        ->toContain('https://ui.academia.edu/NatsirKongah')
        ->not->toContain('https://ppid.ppatk.go.id/?p=1222')
        ->not->toContain('https://www.antaranews.com/tag/natsir-kongah')
        ->not->toContain('https://majalaheditor.com/insight/korupsi-proyek-pemerintah-sebelum-uang-negara-dicuri/')
        ->not->toContain('https://majalaheditor.com/nilai-bergerak-informasi-tertinggal/')
        ->not->toContain('https://ppid.ppatk.go.id/?p=15022')
        ->not->toContain('https://insight.kontan.co.id/news/ketika-akta-menjadi-mesin-pencuci-uang')
        ->not->toContain('https://analisis.republika.co.id/berita/tkkjqf393/bank-harus-mengenal-siapa-di-balik-uang')
        ->not->toContain('https://hukum.janabadra.ac.id/2024/seminar-nasional-relevansi-penuntutan-tindak-pidana-pencucian-uang-dengan-tindak-pidana-korupsi/');

    $about = $this->get(route('about'))->assertOk()->getContent();
    preg_match('~<script type="application/ld\\+json">(.*?)</script>~s', $about, $matches);
    $schema = json_decode($matches[1] ?? '', true, 512, JSON_THROW_ON_ERROR);
    $profile = collect($schema['@graph'])->firstWhere('@type', 'ProfilePage');

    expect($profile['mainEntity']['sameAs'])->toBe($sameAs);
});
