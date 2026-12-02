<?php

namespace App\Support\Content;

/**
 * Editorial reading paths, not reproductions of articles hosted by other outlets.
 */
final class TopicCatalog
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'anti-pencucian-uang' => [
                'slug' => 'anti-pencucian-uang',
                'category' => 'aml',
                'heading' => 'Anti Pencucian Uang',
                'seoTitle' => 'Pencucian Uang (Money Laundering) & AML | M. Natsir Kongah',
                'description' => 'Pahami pengertian pencucian uang (money laundering), TPPU, pencegahan berbasis risiko dan pemulihan aset melalui kajian serta rujukan resmi.',
                'teaser' => 'Pengertian money laundering, tindak pidana pencucian uang (TPPU), pencegahan, dan pemulihan aset.',
                'libraryTopic' => 'aml-framework',
                'introduction' => [
                    'Pencucian uang (money laundering) adalah perbuatan yang menyembunyikan atau menyamarkan asal-usul harta hasil tindak pidana agar tampak sah. Anti pencucian uang (anti-money laundering atau AML) mencakup upaya pencegahan dan pemberantasannya. Di Indonesia, tindak pidana pencucian uang (TPPU) antara lain diatur dalam Undang-Undang Nomor 8 Tahun 2010; ketentuan terkini perlu diperiksa melalui sumber hukum resmi.',
                    'Peta bacaan ini menghubungkan tulisan M. Natsir Kongah tentang penundaan transaksi, pengawasan berbasis risiko, dan pemulihan aset dengan konteks penegakan hukum. Korupsi, penipuan, dan perjudian dapat menjadi tindak pidana asal; hubungan setiap kasus dengan TPPU tetap harus dibuktikan.',
                ],
                'readingFocus' => [
                    [
                        'title' => 'Apa saja tahapan pencucian uang?',
                        'description' => 'Placement, layering, dan integration merupakan tiga konsep yang digunakan dalam kajian pencucian uang: penempatan, pelapisan, dan pengintegrasian. Model ini membantu mengenali pola risiko, tetapi bukan daftar unsur yang otomatis membuktikan tindak pidana.',
                    ],
                    [
                        'title' => 'Bagaimana pencucian uang dicegah?',
                        'description' => 'Pencegahan mencakup pengenalan pengguna jasa, pelaporan transaksi yang diwajibkan, dan pengawasan berbasis risiko. Penundaan transaksi, penghentian sementara, dan pemblokiran perlu dibedakan berdasarkan dasar hukum, kewenangan, serta hak pihak terdampak.',
                    ],
                    [
                        'title' => 'Apa itu pemulihan aset?',
                        'description' => 'Pemulihan aset (asset recovery) mencakup penelusuran dan pengembalian hasil kejahatan kepada pihak yang berhak atau negara sesuai hukum. Prosesnya perlu memperhatikan pengawasan pengadilan dan perlindungan pihak ketiga yang beritikad baik.',
                    ],
                ],
                'conceptReferences' => [
                    [
                        'label' => 'UU Nomor 8 Tahun 2010 — JDIH DPR RI',
                        'url' => 'https://jdih.dpr.go.id/setjen/detail-dokumen/tipe/uu/id/232',
                    ],
                    [
                        'label' => 'Riset tipologi pencucian uang — PPATK',
                        'url' => 'https://www.ppatk.go.id/publikasi/read/160/riset-tipologi-tahun-2021-berdasarkan-putusan-pengadilan-pencucian-uang-tahun-2020.html',
                    ],
                    [
                        'label' => 'FATF Recommendations',
                        'url' => 'https://www.fatf-gafi.org/en/publications/Fatfrecommendations/Fatf-recommendations.html',
                    ],
                ],
            ],
            'pencucian-uang-profesional' => [
                'slug' => 'pencucian-uang-profesional',
                'category' => 'pml',
                'heading' => 'Pencucian Uang Profesional',
                'seoTitle' => 'Professional Money Laundering & Kejahatan Kerah Putih | M. Natsir Kongah',
                'description' => 'Pelajari pencucian uang profesional, kejahatan kerah putih (white-collar crime), peran perantara dan pengendalian aset melalui kajian dan sumber asli.',
                'teaser' => 'Memahami professional money laundering, kejahatan kerah putih, perantara, dan penyalahgunaan keahlian.',
                'libraryTopic' => 'pml',
                'introduction' => [
                    'Pencucian uang profesional (professional money laundering) merujuk pada jasa pencucian hasil kejahatan yang dilakukan oleh individu, organisasi, atau jaringan dengan imbalan. FATF membahas konsep ini dalam laporannya pada 2018. Kejahatan kerah putih (white-collar crime) merupakan istilah yang lebih luas, misalnya untuk penipuan finansial atau korupsi; pencucian uang dapat berkaitan dengan hasil tindak pidana tersebut.',
                    'Penyebutan profesi tertentu tidak berarti semua pelakunya terlibat kejahatan. Pertanyaan penting terletak pada bukti penyalahgunaan jasa, hubungan antarpihak, dan siapa yang memiliki kendali. Publikasi M. Natsir Kongah berikut mempertemukan kajian scam laundering, penyalahgunaan keahlian investasi, dan pencucian uang profesional.',
                ],
                'readingFocus' => [
                    [
                        'title' => 'Apa itu kejahatan kerah putih?',
                        'description' => 'Kejahatan kerah putih atau white-collar crime umumnya berkaitan dengan penyalahgunaan kepercayaan, jabatan, atau kegiatan profesional untuk keuntungan ilegal. Penipuan dan korupsi merupakan contoh yang perlu dibedakan dari pencucian hasil kejahatan tersebut.',
                    ],
                    [
                        'title' => 'Apa peran perantara profesional?',
                        'description' => 'Kajian professional money laundering menilai dugaan penyalahgunaan jasa, bukan menganggap setiap profesi sebagai pelaku. Peran perantara, pengarah, dan penerima manfaat perlu ditelaah melalui bukti serta hubungan kendali.',
                    ],
                    [
                        'title' => 'Apakah transaksi rumit membuktikan kejahatan?',
                        'description' => 'Kerumitan transaksi atau keberadaan banyak pihak bukan bukti tunggal tindak pidana. Telaah yang bertanggung jawab perlu memisahkan indikasi, dugaan, dan fakta yang telah diverifikasi.',
                    ],
                ],
                'conceptReferences' => [
                    [
                        'label' => 'Professional Money Laundering (2018) — FATF',
                        'url' => 'https://www.fatf-gafi.org/en/publications/methodsandtrends/documents/professional-money-laundering.html',
                    ],
                    [
                        'label' => 'White-collar crime — FBI',
                        'url' => 'https://www.fbi.gov/about/faqs/what-is-white-collar-crime-and-how-is-the-fbi-combating-it',
                    ],
                ],
            ],
            'intelijen-keuangan' => [
                'slug' => 'intelijen-keuangan',
                'category' => 'financial-intelligence',
                'heading' => 'Intelijen Keuangan',
                'seoTitle' => 'Intelijen Keuangan (Financial Intelligence) & Financial Crime | M. Natsir Kongah',
                'description' => 'Pahami financial intelligence, beneficial ownership, follow the money, pemulihan aset, dan risiko kejahatan finansial digital melalui sumber resmi dan publikasi.',
                'teaser' => 'Membaca aliran dana, pemilik manfaat, dan risiko kejahatan finansial digital melalui intelijen keuangan.',
                'libraryTopic' => 'beneficial-ownership',
                'introduction' => [
                    'Intelijen keuangan (financial intelligence) adalah pengolahan dan analisis informasi keuangan untuk memahami risiko serta dugaan kejahatan finansial (financial crime). Di Indonesia, PPATK menerima dan menganalisis laporan maupun informasi transaksi sesuai kewenangannya. Analisis membantu mengarahkan pemeriksaan, bukan menggantikan proses pembuktian hukum.',
                    'Ungkapan follow the money menekankan pentingnya menelusuri jejak dana. Dalam tulisan-tulisan M. Natsir Kongah, gagasan follow the value mengajak pembaca memperhatikan perubahan bentuk nilai, termasuk aset dan penguasaan ekonomi yang tidak selalu tampak sebagai saldo rekening. Kajian beneficial ownership melengkapi pertanyaan itu dengan melihat siapa yang benar-benar mengendalikan atau menikmati suatu struktur.',
                ],
                'readingFocus' => [
                    [
                        'title' => 'Follow the money dan follow the value',
                        'description' => 'Penelusuran dana perlu dipahami bersama konteks kepemilikan dan penguasaan aset. Analisis yang bertanggung jawab memeriksa sumber, hubungan antarpihak, serta batas kesimpulan sebelum menilai dugaan pelanggaran.',
                    ],
                    [
                        'title' => 'Apa itu beneficial ownership?',
                        'description' => 'Pemilik manfaat (beneficial owner) adalah orang yang pada akhirnya memiliki atau mengendalikan suatu badan atau pengaturan hukum. Nama pemilik formal belum tentu menunjukkan kendali sebenarnya, sehingga transparansi kepemilikan penting bagi pencegahan pencucian uang.',
                    ],
                    [
                        'title' => 'Bagaimana risiko kejahatan finansial digital?',
                        'description' => 'Penipuan digital, judi online, penyalahgunaan AI, dan penyalahgunaan aset kripto merupakan isu yang perlu dikaji secara proporsional. Teknologi atau transaksi yang tidak biasa bukan bukti kejahatan dengan sendirinya; validasi konteks dan bukti tetap penting.',
                    ],
                ],
                'conceptReferences' => [
                    [
                        'label' => 'Tugas dan fungsi PPATK',
                        'url' => 'https://ppid.ppatk.go.id/?page_id=779',
                    ],
                    [
                        'label' => 'Beneficial ownership guidance — FATF',
                        'url' => 'https://www.fatf-gafi.org/en/publications/Fatfrecommendations/Guidance-Beneficial-Ownership-Legal-Persons.html',
                    ],
                    [
                        'label' => 'Risiko aset virtual dan penyedia jasa — FATF',
                        'url' => 'https://www.fatf-gafi.org/en/publications/Methodsandtrends/quick-guide-on-assessing-ML-risks-of-VA-and-VASPs.html',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function forCategory(string $category): ?array
    {
        foreach (self::all() as $topic) {
            if ($topic['category'] === $category) {
                return $topic;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function articlesFor(string $slug): array
    {
        $topic = self::find($slug);

        if ($topic === null) {
            return [];
        }

        return array_values(array_filter(
            ArticleCatalog::all(),
            static fn (array $article): bool => $article['category'] === $topic['category'],
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function relatedTo(string $slug): array
    {
        return array_values(array_filter(
            self::all(),
            static fn (array $topic): bool => $topic['slug'] !== $slug,
        ));
    }
}
