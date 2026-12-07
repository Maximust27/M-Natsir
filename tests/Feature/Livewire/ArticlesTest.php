<?php

use App\Livewire\Articles;
use Livewire\Livewire;

it('renders the articles archive', function () {
    $this->get(route('articles'))
        ->assertOk()
        ->assertSee('ARTIKEL & ANALISIS')
        ->assertSee('Tulisan dan ringkasan opini M. Natsir Kongah tentang pencucian uang, kejahatan kerah putih, dan kejahatan keuangan, dengan rujukan sumber asli.')
        ->assertSeeLivewire(Articles::class);
});

it('filters articles by category', function () {
    Livewire::test(Articles::class)
        ->call('selectCategory', 'pml')
        ->assertSet('activeCategory', 'pml')
        ->assertSee('Ketika Kejahatan Memiliki Manajer Investasi')
        ->assertDontSee('Ketika Judi Online Bertemu Kripto');
});

it('includes older verified media columns by M Natsir Kongah', function () {
    Livewire::test(Articles::class)
        ->set('search', 'watergate')
        ->assertSee('Campaign funding: Lesson from Watergate')
        ->assertDontSee('Ketika Judi Online Bertemu Kripto');
});

it('includes bibliographically verified media writing when the original page is unavailable', function () {
    Livewire::test(Articles::class)
        ->set('search', 'penegakan hukum pencucian uang')
        ->assertSee('Penegakan Hukum Pencucian Uang')
        ->assertSee('Jejak bibliografi');
});

it('searches across article titles and summaries', function () {
    Livewire::test(Articles::class)
        ->set('search', 'judi online')
        ->assertSee('Ketika Judi Online Bertemu Kripto')
        ->assertDontSee('Batas Negara atas Harta');
});

it('ignores unknown article categories', function () {
    Livewire::test(Articles::class)
        ->call('selectCategory', 'unknown')
        ->assertSet('activeCategory', 'all');
});

it('paginates the article archive within valid bounds', function () {
    Livewire::test(Articles::class)
        ->assertSet('page', 1)
        ->call('goToPage', 99)
        ->assertSet('page', 4)
        ->call('nextPage')
        ->assertSet('page', 4)
        ->call('previousPage')
        ->assertSet('page', 3)
        ->call('goToPage', 0)
        ->assertSet('page', 1);
});

it('resets pagination when search or category changes', function () {
    Livewire::test(Articles::class)
        ->call('nextPage')
        ->assertSet('page', 2)
        ->set('search', 'judi online')
        ->assertSet('page', 1)
        ->call('nextPage')
        ->assertSet('page', 1)
        ->set('search', '')
        ->call('nextPage')
        ->assertSet('page', 2)
        ->call('selectCategory', 'pml')
        ->assertSet('page', 1);
});

it('includes the new original columns and labels the older Kompas archive', function () {
    Livewire::test(Articles::class)
        ->set('search', 'Korupsi Proyek Pemerintah')
        ->assertSee('Korupsi Proyek Pemerintah: Sebelum Uang Negara Dicuri')
        ->assertSee('3 Desember 2026');
    Livewire::test(Articles::class)
        ->set('search', 'Jaringan Berganti Nama')
        ->assertSee('Kejahatan Pencucian Uang: Ketika Perusahaan Ditutup, Jaringan Berganti Nama')
        ->assertSee('15 Oktober 2026')
        ->assertSee('Huione Group');
    Livewire::test(Articles::class)
        ->set('search', 'OJK dan Organisasi Kejahatan')
        ->assertSee('Buka Arsip Publikasi');
});
