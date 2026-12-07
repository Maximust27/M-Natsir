<?php

use App\Livewire\Home;
use Livewire\Livewire;

it('renders the home page with verified featured writings', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('M. NATSIR KONGAH')
        ->assertSee('Featured Writings')
        ->assertSee('Korupsi Proyek Pemerintah: Sebelum Uang Negara Dicuri')
        ->assertSee('Kejahatan Pencucian Uang: Ketika Perusahaan Ditutup, Jaringan Berganti Nama')
        ->assertSee('Kejahatan Kini Tak Lagi Memiliki Kotak')
        ->assertSee('Campaign funding: Lesson from Watergate')
        ->assertDontSee('Menelusuri Aliran Dana Gelap')
        ->assertDontSee('Crypto/AI')
        ->assertDontSee('Penyidikan')
        ->assertSeeLivewire(Home::class);
});

it('links featured home content to real publication sources', function () {
    Livewire::test(Home::class)
        ->assertSee('https://majalaheditor.com/insight/korupsi-proyek-pemerintah-sebelum-uang-negara-dicuri/', false)
        ->assertSee('https://majalaheditor.com/insight/kejahatan-pencucian-uang-ketika-perusahaan-ditutup-jaringan-berganti-nama/', false)
        ->assertSee('https://majalaheditor.com/insight/kejahatan-kini-tak-lagi-memiliki-kotak/', false)
        ->assertSee('https://www.thejakartapost.com/news/2009/07/27/campaign-funding-lesson-watergate', false);
});
