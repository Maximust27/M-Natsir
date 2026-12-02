# SEO dan GEO: perluasan jangkauan melalui halaman yang ada

## Keputusan arsitektur

- Pertahankan lima halaman publik utama dan tiga peta kajian, URL, navigasi, komponen UI, serta canonical/pagination.
- Beranda fokus pada pencucian uang dan kejahatan kerah putih; Tentang tetap fokus pada identitas pemilik; arsip, library, dan media mempertahankan fungsi masing-masing.
- Perluas pertanyaan pembaca pada peta kajian yang ada dengan definisi dan konteks pencegahan, tanpa membuat halaman untuk setiap variasi kata kunci.
- Topik dan rujukan konsep berada dalam TopicCatalog; Blade dan JSON-LD menggunakan data yang sama. Pisahkan rujukan konsep resmi dari publikasi M. Natsir Kongah. Jangan menyebut pengantar editorial sebagai karya asli beliau.
- Tidak ada migration, seeder, perubahan akun, foto, dependency, JavaScript, atau konfigurasi hosting baru. Jangan menggunakan meta keywords, hidden text, schema FAQ buatan, atau llms.txt sebagai trik ranking.

## Pemetaan intent

| Halaman yang ada | Intent umum |
| --- | --- |
| Home | Pencucian uang, kejahatan kerah putih, Financial Intelligence Hub |
| Tentang | Profil dan karya M. Natsir Kongah |
| Articles | Opini dan analisis kejahatan keuangan |
| Library | Regulasi TPPU dan referensi riset |
| Media | Wawancara, liputan, judi online, kejahatan keuangan |
| Anti Pencucian Uang | Pengertian money laundering, AML, TPPU, tahapan, pencegahan, pemulihan aset |
| Pencucian Uang Profesional | Professional money laundering, white-collar crime, perantara |
| Intelijen Keuangan | Financial intelligence, beneficial ownership, financial crime, risiko digital dan kripto |

Ini adalah pemetaan intent editorial berdasarkan relevansi, bukan hasil pengukuran volume pencarian.

## Crawler dan privasi

SEO_ALLOW_INDEXING=false tetap default untuk lokal dan staging. Production yang siap menggunakan SEO_ALLOW_INDEXING=true dan APP_URL=https://domain-final. Wildcard robots.txt yang sudah ada mengizinkan crawler publik termasuk Googlebot, Bingbot, OAI-SearchBot, dan PerplexityBot saat indexing aktif. Kebijakan training crawler tidak diubah: wildcard juga mengizinkan crawler tersebut saat indexing aktif. Pemilik situs dapat menentukan kebijakan terpisah untuk GPTBot dan token AI lain sebelum launch. Robots.txt bukan mekanisme otorisasi; admin tetap dilindungi middleware dan noindex.

Periksa WAF/CDN, autentikasi, respons HTTP, canonical, sitemap, serta pengaturan akses bot pada domain publik sebelum meminta indexing. Jangan menyalin konfigurasi audit production ke localhost/staging.

## Validasi

- php artisan test
- npm run build
- GitHub Actions: Verify Site Features dan Lighthouse & SEO Audit.
- Setelah domain publik aktif: Google Search Console (indexing, sitemap, Search dan laporan AI jika tersedia), Bing Webmaster Tools (AI Performance jika tersedia), PageSpeed Insights, serta pengujian pertanyaan umum dan nama pemilik. Catat tanggal, pertanyaan, mesin, URL yang dikutip, dan hasil; jangan menganggap sebuah hasil sebagai ranking permanen.
- Pemilik situs meninjau ketepatan pengantar editorial dan sumber sebelum publikasi. Jaga keterbaruan referensi hukum dan gunakan versi resmi yang berlaku.

## Dokumentasi resmi acuan (ditinjau 2 Desember 2026)

- Google, [AI features and your website](https://developers.google.com/search/docs/appearance/ai-features)
- Google, [Optimizing for generative AI features](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide)
- Google, [SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide)
- Google, [Guidance on generative AI content](https://developers.google.com/search/docs/fundamentals/using-gen-ai-content/)
- Bing, [Webmaster Guidelines](https://www.bing.com/webmasters/help/bing-webmaster-guidelines-30fba23a)
- OpenAI, [Overview of crawlers](https://developers.openai.com/api/docs/bots)
- Perplexity, [Crawler guidance](https://docs.perplexity.ai/guides/bots)
- Schema.org, [WebPage](https://schema.org/WebPage)

Dokumentasi ini mendukung praktik SEO yang bermanfaat bagi pengguna, akses crawler, dan metadata yang sesuai dengan konten terlihat; tidak menjanjikan indexing atau kutipan AI.
