<?php

use App\Livewire\Library;
use Livewire\Livewire;

it('renders the research library', function () {
    $this->get(route('library'))
        ->assertOk()
        ->assertSee('LIBRARY & REFERENSI')
        ->assertSee('Karya M. Natsir Kongah, kontribusi institusional, dan referensi riset TPPU, anti pencucian uang, serta intelijen keuangan.')
        ->assertSeeLivewire(Library::class);
});

it('surfaces authored and coauthored works by M Natsir Kongah', function () {
    Livewire::test(Library::class)
        ->set('collection', 'natsir')
        ->assertSee('YAYASAN, SOEKARNO DAN PENCUCIAN UANG')
        ->assertSee('Membongkar Mafia dengan UU Pencucian Uang')
        ->assertSee('Menggunakan Undang Undang Anti Pencucian Uang untuk Mengatasi Kejahatan')
        ->assertDontSee('The FATF Recommendations');
});

it('keeps institutional contributions separate from authored works', function () {
    Livewire::test(Library::class)
        ->set('collection', 'institutional')
        ->assertSee('Rezim Anti Pencucian Uang dan Pencegahan Pendanaan Terorisme (MA01.01.D)')
        ->assertDontSee('Laporan Semester I PPATK 2020')
        ->assertDontSee('Laporan Survei Kepuasan Masyarakat Layanan Wawancara Media Semester I Tahun 2024')
        ->assertDontSee('YAYASAN, SOEKARNO DAN PENCUCIAN UANG')
        ->assertDontSee('The FATF Recommendations');
});

it('keeps external research references as a separate collection', function () {
    Livewire::test(Library::class)
        ->set('collection', 'reference')
        ->assertSee('The FATF Recommendations')
        ->assertSee('Asset Recovery Handbook')
        ->assertDontSee('Membongkar Mafia dengan UU Pencucian Uang');
});

it('filters resources by document type', function () {
    Livewire::test(Library::class)
        ->set('resourceType', 'risk-assessment')
        ->assertSee('Penilaian Risiko Indonesia Terhadap Tindak Pidana Pencucian Uang Tahun 2021')
        ->assertDontSee('Asset Recovery Handbook');
});

it('filters resources by institution', function () {
    Livewire::test(Library::class)
        ->set('institution', 'ppatk')
        ->assertSee('Penilaian Risiko Sektoral Tindak Pidana Siber Tahun 2024')
        ->assertSee('Rezim Anti Pencucian Uang dan Pencegahan Pendanaan Terorisme (MA01.01.D)')
        ->assertDontSee('The FATF Recommendations');
});

it('searches library metadata and summaries', function () {
    Livewire::test(Library::class)
        ->set('search', 'beneficial ownership')
        ->assertSee('Guidance on Beneficial Ownership of Legal Persons')
        ->assertSee('Concealment of Beneficial Ownership')
        ->assertDontSee('Asset Recovery Handbook');
});

it('combines topic and institution filters', function () {
    Livewire::test(Library::class)
        ->set('topic', 'digital-finance')
        ->set('institution', 'fatf')
        ->assertSee('Virtual Assets and VASPs: Targeted Update 2025')
        ->assertSee('Regulatory Challenges from DeFi')
        ->assertDontSee('Penilaian Risiko Sektoral Teknologi Finansial Tahun 2023');
});

it('identifies the archived PPATK training module as a joint institutional contribution', function () {
    Livewire::test(Library::class)
        ->set('collection', 'institutional')
        ->assertSee('Rezim Anti Pencucian Uang dan Pencegahan Pendanaan Terorisme (MA01.01.D)')
        ->assertSee('Penyusun bersama')
        ->assertSee('Diana Soraya Noor');
});

it('keeps case documentation separate from the author portfolio', function () {
    Livewire::test(Library::class)
        ->set('collection', 'reference')
        ->set('search', 'NatWest')
        ->assertSee('NatWest fined')
        ->assertSee('Fowler Oldfield')
        ->assertSee('Bukan karya beliau.');
    Livewire::test(Library::class)
        ->set('collection', 'reference')
        ->set('search', 'Huione Group')
        ->assertSee('FinCEN / U.S. Treasury')
        ->assertSee('15 Oktober 2026');
    Livewire::test(Library::class)
        ->set('collection', 'natsir')
        ->assertDontSee('NatWest fined')
        ->assertDontSee('Imposition of Special Measure regarding Huione Group');
});

it('keeps all four library statistic labels within responsive grid cells', function () {
    $html = $this->get(route('library'))->assertOk()->getContent();

    expect($html)
        ->toContain('lg:grid-cols-[minmax(0,1fr)_34rem]')
        ->toContain('grid-cols-2 divide-x divide-y divide-line border border-line bg-paper sm:grid-cols-4')
        ->toContain('wrap-anywhere font-medium uppercase text-slate-500">Institusional</span>');

    expect(substr_count($html, 'min-w-0 px-2 py-4 text-center'))->toBe(4)
        ->and(substr_count($html, 'type-meta mt-1 block wrap-anywhere font-medium uppercase text-slate-500'))->toBe(4);
});
