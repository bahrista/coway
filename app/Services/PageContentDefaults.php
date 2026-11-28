<?php

namespace App\Services;

class PageContentDefaults
{
    /**
     * @return array<string, mixed>
     */
    public static function home(): array
    {
        return [
            'title_id' => 'Coway Indonesia — Mitra Anda untuk Hidup Sehat',
            'title_en' => 'Coway Indonesia — Your Partner for Healthy Living',
            'meta_description_id' => 'Solusi Water Purifier & Air Purifier Korea tersertifikasi Halal dengan layanan CODY Heart Service setiap 2 bulan.',
            'meta_description_en' => 'Halal-certified Korean Water Purifiers & Air Purifiers backed by CODY Heart Service every 2 months.',
            'sections' => [
                'id' => [
                    'hero_headline' => 'Mitra Anda untuk Hidup Sehat',
                    'hero_subheadline' => 'Hidup Lebih Baik Bersama Coway',
                    'hero_tagline' => 'Udara Bersih • Air Murni • Hidup Lebih Baik',

                    'prob_eyebrow' => 'Tantangan Hunian Modern',
                    'prob_headline' => 'Sudah Yakin Rumah Anda Benar-Benar Sehat?',
                    'prob_desc' => 'Di balik kenyamanan hunian modern, kualitas air dan udara yang luput dari perhatian diam-diam memengaruhi kesehatan serta rutinitas keluarga Anda setiap hari.',
                    'prob_1_title' => 'Air Jernih Belum Tentu Murni',
                    'prob_1_desc' => 'Air yang tampak bersih masih berisiko membawa residu mikro, bau klorin, hingga paparan mikroplastik dari proses penyimpanan kemasan.',
                    'prob_2_title' => 'Polusi Tersembunyi di Dalam Ruangan',
                    'prob_2_desc' => 'Ruangan tertutup ber-AC kerap memerangkap debu halus (PM2.5), alergen, dan bau tak sedap yang mengganggu kualitas napas serta tidur keluarga.',
                    'prob_3_title' => 'Rutinitas Dapur Kurang Efisien',
                    'prob_3_desc' => 'Memasak air panas, mendinginkan di kulkas, hingga menumpuk stok galon menyita waktu berharga sekaligus mengurangi estetika ruang dapur Anda.',

                    'sol_eyebrow' => 'Solusi Cerdas Coway',
                    'sol_headline' => 'Standar Baru Hunian Sehat dalam Satu Ekosistem',
                    'sol_desc' => 'Coway menghadirkan teknologi filtrasi Korea terdepan dan layanan perawatan rutin untuk menjawab setiap tantangan air, udara, serta kepraktisan di rumah Anda.',
                    'sol_1_tag' => 'Solusi 01 • Air Murni',
                    'sol_1_title' => 'Air Murni Siap Minum & Tersertifikasi Halal',
                    'sol_1_desc' => 'Sistem filtrasi berlapis Reverse Osmosis & Nanotrap menyaring residu mikro, bau klorin, hingga logam berat. Pionir Halal Water Purifier dari Korea yang aman dikonsumsi setiap hari termasuk untuk kebutuhan anak dan bayi.',
                    'sol_1_chip_1' => 'Filtrasi RO & Nanotrap',
                    'sol_1_chip_2' => 'Sertifikasi Halal MUI',
                    'sol_1_chip_3' => 'Aman untuk Anak & Bayi',
                    'sol_hl_tag' => 'Keunggulan Eksklusif',
                    'sol_hl_title' => 'Dirawat Rutin oleh CODY, Tanpa Repot',
                    'sol_hl_desc' => 'Nikmati layanan Heart Service setiap 2 bulan untuk sanitasi menyeluruh dan pergantian filter berkala—mesin selalu higienis seperti baru.',
                    'sol_hl_stat1_val' => 'Setiap 2 Bulan',
                    'sol_hl_stat1_lbl' => 'Heart Service CODY',
                    'sol_hl_stat2_val' => '1st Halal',
                    'sol_hl_stat2_lbl' => 'Water Purifier Korea',
                    'sol_2_tag' => 'Solusi 02 • Udara Bersih',
                    'sol_2_title' => 'Udara Segar Terpantau Real-Time',
                    'sol_2_desc' => 'Sistem multi-filtrasi HEPA menangkap debu halus (PM2.5), alergen, bulu hewan, dan bau masakan di ruang ber-AC—lengkap dengan sensor indikator warna otomatis serta mode tidur senyap.',
                    'sol_2_chip_1' => 'Multi-Filtrasi HEPA',
                    'sol_2_chip_2' => 'Sensor PM2.5 Real-Time',
                    'sol_2_chip_3' => 'Mode Tidur Senyap',
                    'sol_3_tag' => 'Solusi 03 • Hidup Praktis',
                    'sol_3_title' => 'Satu Sentuhan Estetik & Bebas Repot',
                    'sol_3_desc' => 'Desain ramping minimalis khas Korea yang menyatu dengan interior modern—menyajikan air panas, dingin, dan suhu ruang secara instan tanpa tumpukan galon yang memenuhi dapur.',
                    'sol_3_chip_1' => 'Panas • Dingin • Normal',
                    'sol_3_chip_2' => 'Desain Slim Korea',
                    'sol_3_chip_3' => 'Bebas Angkat Galon',

                    'prod_eyebrow' => 'Katalog Produk',
                    'prod_headline' => 'Produk Unggulan Coway',
                    'prod_desc' => 'Pilih kategori produk untuk menemukan solusi air murni, udara bersih, dan gaya hidup sehat terbaik bagi keluarga Anda.',

                    'cta_eyebrow' => 'Konsultasi Resmi & Promo Terbaru',
                    'cta_headline' => 'Dapatkan Promo & Konsultasi Gratis',
                    'cta_desc' => 'Bingung memilih unit Water Purifier atau Air Purifier yang paling pas untuk kebutuhan keluarga? Isi nama dan nomor WhatsApp Anda untuk info cicilan, promo combo, dan jadwal pemasangan.',
                    'cta_benefit_1' => 'Bebas DP & Cicilan 0%*',
                    'cta_benefit_2' => 'Gratis Pengiriman & Instalasi',
                    'cta_benefit_3' => 'CODY Heart Service Tiap 2 Bulan',
                    'cta_benefit_4' => 'Dibantu Health Planner Resmi',
                    'cta_form_title' => 'Mulai Konsultasi via WhatsApp',
                    'cta_form_subtitle' => 'Cukup isi Nama dan No. WhatsApp Anda — respon cepat tanpa kewajiban membeli.',

                    'faq_eyebrow' => 'Informasi & Panduan',
                    'faq_headline' => 'Pertanyaan yang Sering Diajukan',
                    'faq_desc' => 'Temukan jawaban cepat seputar sistem cicilan, layanan rutin CODY Heart Service, pengiriman gratis, sertifikasi Halal, hingga promo bundling Coway Indonesia.',
                ],
                'en' => [
                    'hero_headline' => 'Your Partner for Healthy Living',
                    'hero_subheadline' => 'Live Well with Coway',
                    'hero_tagline' => 'Clean Air • Pure Water • Better Life',

                    'prob_eyebrow' => 'Modern Home Challenges',
                    'prob_headline' => 'Is Your Home Truly as Healthy as It Feels?',
                    'prob_desc' => 'Behind the comfort of a modern home, overlooked water and air quality quietly affect your family’s daily health and routine.',
                    'prob_1_title' => 'Clear Water Isn’t Always Pure',
                    'prob_1_desc' => 'Water that looks clean can still carry invisible residues, chlorine odor, and microplastics from bottled storage.',
                    'prob_2_title' => 'Hidden Indoor Air Pollution',
                    'prob_2_desc' => 'Closed, air-conditioned rooms easily trap fine dust (PM2.5), allergens, and odors that disrupt your family’s breathing and sleep quality.',
                    'prob_3_title' => 'Inefficient Daily Kitchen Routines',
                    'prob_3_desc' => 'Boiling water, chilling bottles in the fridge, and storing bulky jugs take up valuable time while cluttering your kitchen space.',

                    'sol_eyebrow' => 'The Coway Smart Solution',
                    'sol_headline' => 'A New Standard of Healthy Living in One Ecosystem',
                    'sol_desc' => 'Coway combines leading Korean filtration technology with scheduled care to solve every water, air, and convenience challenge at home.',
                    'sol_1_tag' => 'Solution 01 • Pure Water',
                    'sol_1_title' => 'Pure Drinking Water, Certified Halal',
                    'sol_1_desc' => 'Multi-stage Reverse Osmosis & Nanotrap filtration removes micro-residues, chlorine odor, and heavy metals. Korea’s pioneer Halal Water Purifier, safe for daily consumption including children and infants.',
                    'sol_1_chip_1' => 'RO & Nanotrap Filtration',
                    'sol_1_chip_2' => 'MUI Halal Certified',
                    'sol_1_chip_3' => 'Child & Infant Safe',
                    'sol_hl_tag' => 'Exclusive Advantage',
                    'sol_hl_title' => 'Maintained Regularly by CODY, Effortlessly',
                    'sol_hl_desc' => 'Enjoy Heart Service every 2 months for thorough sanitization and scheduled filter replacement—keeping your unit hygienic like new.',
                    'sol_hl_stat1_val' => 'Every 2 Months',
                    'sol_hl_stat1_lbl' => 'CODY Heart Service',
                    'sol_hl_stat2_val' => '1st Halal',
                    'sol_hl_stat2_lbl' => 'Korean Water Purifier',
                    'sol_2_tag' => 'Solution 02 • Clean Air',
                    'sol_2_title' => 'Fresh Air Monitored in Real Time',
                    'sol_2_desc' => 'HEPA multi-filtration captures fine dust (PM2.5), allergens, pet dander, and cooking odors in AC rooms—complete with automatic color quality sensors and silent sleep mode.',
                    'sol_2_chip_1' => 'HEPA Multi-Filtration',
                    'sol_2_chip_2' => 'Real-Time PM2.5 Sensor',
                    'sol_2_chip_3' => 'Silent Sleep Mode',
                    'sol_3_tag' => 'Solution 03 • Effortless Living',
                    'sol_3_title' => 'Aesthetic One-Touch & Effortless Living',
                    'sol_3_desc' => 'Slim, minimalist Korean design that elevates modern interiors—dispensing hot, cold, and ambient water instantly without bulky jugs cluttering your kitchen.',
                    'sol_3_chip_1' => 'Hot • Cold • Ambient',
                    'sol_3_chip_2' => 'Korean Slim Design',
                    'sol_3_chip_3' => 'Zero Heavy Lifting',

                    'prod_eyebrow' => 'Product Catalog',
                    'prod_headline' => 'Our Featured Products',
                    'prod_desc' => 'Select a category to discover the ideal pure water, clean air, and healthy living solutions for your family.',

                    'cta_eyebrow' => 'Official Consultation & Latest Promos',
                    'cta_headline' => 'Get Exclusive Promos & Free Consultation',
                    'cta_desc' => 'Not sure which Water Purifier or Air Purifier best fits your home? Enter your name and WhatsApp number for monthly installment details, combo deals, and installation scheduling.',
                    'cta_benefit_1' => 'Zero DP & 0% Installment*',
                    'cta_benefit_2' => 'Free Delivery & Installation',
                    'cta_benefit_3' => 'CODY Heart Service Every 2 Months',
                    'cta_benefit_4' => 'Assisted by Official Health Planner',
                    'cta_form_title' => 'Start WhatsApp Consultation',
                    'cta_form_subtitle' => 'Just enter your Name and WhatsApp Number — fast response with zero obligation.',

                    'faq_eyebrow' => 'Guide & Information',
                    'faq_headline' => 'Frequently Asked Questions',
                    'faq_desc' => 'Find quick answers about monthly installments, CODY Heart Service, free installation, Halal certification, and Coway Indonesia bundle promos.',
                ],
                'faqs' => [
                    [
                        'q_id' => 'Bagaimana sistem pembelian dan cicilan produk Coway?',
                        'a_id' => 'Coway menyediakan pilihan paket layanan 3, 5, hingga 7 tahun dengan cicilan bulanan ringan (cicilan 0% melalui kartu kredit atau auto-debit, promo bebas DP sesuai periode berjalan), serta opsi pembelian tunai (cash). Seluruh transaksi pembayaran resmi diproses langsung melalui kanal PT Coway International Indonesia — tidak ada proses checkout di situs ini.',
                        'q_en' => 'How do Coway purchase plans and monthly installments work?',
                        'a_en' => 'Coway offers flexible 3-, 5-, and 7-year service packages with affordable monthly installments (0% credit card installments or auto-debit, plus seasonal zero-DP promos), as well as outright cash purchases. All official payments are processed directly through PT Coway International Indonesia channels — there is no direct checkout on this website.',
                    ],
                    [
                        'q_id' => 'Apa itu layanan Heart Service dan CODY Coway?',
                        'a_id' => 'Heart Service adalah layanan perawatan berkala yang dilakukan oleh CODY (Coway Lady) terlatih setiap 2 bulan sekali. Layanan ini mencakup sanitasi menyeluruh, pembersihan tangki dan saluran air/udara, pemeriksaan performa mesin, serta penggantian filter terjadwal yang sudah termasuk selama masa paket aktif.',
                        'q_en' => 'What is Coway Heart Service and who are CODY technicians?',
                        'a_en' => 'Heart Service is scheduled maintenance performed every 2 months by trained CODY (Coway Lady) specialists. It includes thorough sanitization, tank and interior cleaning, unit inspection, and scheduled filter replacements — all included throughout your active service package period.',
                    ],
                    [
                        'q_id' => 'Apakah biaya pengiriman dan pemasangan (instalasi) gratis?',
                        'a_id' => 'Ya, pengiriman unit dan pemasangan resmi oleh Coway Technician tersedia secara gratis di wilayah cakupan layanan Coway Indonesia, termasuk Jabodetabek, Bandung, Surabaya, Medan, Semarang, Bali, serta berbagai kota besar lainnya.',
                        'q_en' => 'Are delivery and installation free of charge?',
                        'a_en' => 'Yes, delivery and official installation by certified Coway Technicians are free across Coway Indonesia service coverage areas, including Greater Jakarta (Jabodetabek), Bandung, Surabaya, Medan, Semarang, Bali, and other major cities.',
                    ],
                    [
                        'q_id' => 'Apakah Water Purifier Coway tersertifikasi Halal dan aman untuk bayi?',
                        'a_id' => 'Benar. Coway adalah pionir 1st Halal Water Purifier dari Korea yang telah tersertifikasi Halal oleh MUI/BPJPH. Dengan sistem filtrasi berlapis Reverse Osmosis (RO) maupun Nanotrap, air hasil saringan siap langsung diminum dan aman untuk konsumsi keluarga sehari-hari, termasuk anak-anak dan pembuatan susu bayi.',
                        'q_en' => 'Are Coway Water Purifiers Halal certified and safe for infants?',
                        'a_en' => 'Yes. Coway is Korea’s 1st Halal Water Purifier brand, officially certified Halal by MUI/BPJPH. Powered by multi-stage Reverse Osmosis (RO) or Nanotrap filtration, the purified water is ready to drink straight from the tap and safe for daily family use, including children and infant formula.',
                    ],
                    [
                        'q_id' => 'Bagaimana ketentuan garansi dan perbaikan jika terjadi kendala unit?',
                        'a_id' => 'Selama masa paket layanan aktif, unit Coway Anda mendapatkan perlindungan garansi resmi, layanan servis teknisi, serta perlindungan suku cadang sesuai syarat dan ketentuan PT Coway International Indonesia sehingga Anda dapat menggunakan produk dengan tenang tanpa biaya perawatan tak terduga.',
                        'q_en' => 'How do warranty coverage and repairs work if an issue occurs?',
                        'a_en' => 'Throughout your active service package period, your Coway unit is covered by official warranty, technician service visits, and spare part protection in accordance with PT Coway International Indonesia terms—giving you complete peace of mind.',
                    ],
                    [
                        'q_id' => 'Apakah tersedia promo paket bundling (WOW Combo / Air Combo / Triple Combo)?',
                        'a_id' => 'Ya! Coway secara rutin menghadirkan paket bundling hemat seperti WOW Combo, Air Combo, hingga Triple Combo yang menggabungkan Water Purifier dan Air Purifier dengan potongan cicilan bulanan menarik. Hubungi Health Planner kami via WhatsApp untuk mendapatkan katalog promo resmi bulan ini.',
                        'q_en' => 'Are bundling promos available (WOW Combo / Air Combo / Triple Combo)?',
                        'a_en' => 'Yes! Coway regularly offers savings bundles such as WOW Combo, Air Combo, and Triple Combo combining Water Purifier and Air Purifier units at lower monthly installments. Contact our Health Planner via WhatsApp for this month’s official promo booklet.',
                    ],
                    [
                        'q_id' => 'Bagaimana alur pemesanan dan berapa lama proses instalasi?',
                        'a_id' => 'Prosesnya sangat praktis dalam 4 langkah: (1) Konsultasi gratis via WhatsApp untuk menentukan produk dan promo terbaik, (2) Pengisian & verifikasi data bersama Health Planner Resmi, (3) Konfirmasi pendaftaran melalui sistem resmi Coway Indonesia, dan (4) Penjadwalan pengiriman serta instalasi cepat di rumah Anda oleh Coway Technician.',
                        'q_en' => 'What is the ordering process and how long does installation take?',
                        'a_en' => 'Ordering takes just 4 simple steps: (1) Free WhatsApp consultation to select the ideal unit and promo, (2) Data submission and verification with an Official Health Planner, (3) Registration confirmation through Coway Indonesia’s official system, and (4) Fast home delivery and installation by a Coway Technician.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function mitra(): array
    {
        return [
            'title_id' => 'Program Mitra & Health Planner Coway Indonesia',
            'title_en' => 'Coway Indonesia Partner & Health Planner Program',
            'meta_description_id' => 'Bergabung menjadi Mitra Health Planner Resmi Coway Indonesia. Dapatkan penghasilan fleksibel, komisi menarik, dan pelatihan resmi tanpa modal stok barang.',
            'meta_description_en' => 'Join as an Official Coway Indonesia Health Planner Partner. Enjoy flexible income, attractive commissions, and official training with zero inventory required.',
            'sections' => [
                'id' => [
                    'hero_eyebrow' => 'Peluang Karier & Kemitraan Resmi',
                    'hero_headline' => 'Jadilah Mitra Health Planner Coway Indonesia',
                    'hero_subheadline' => 'Bangun penghasilan fleksibel sambil menyebarkan gaya hidup sehat bersama brand Water & Air Purifier nomor 1 dari Korea.',
                    'hero_tagline' => 'Tanpa Modal Stok • Pelatihan Resmi • Komisi Kompetitif',

                    'about_eyebrow' => 'Mengapa Bergabung?',
                    'about_headline' => 'Keunggulan Menjadi Health Planner Coway',
                    'about_desc' => 'Coway memberikan ekosistem dukungan lengkap mulai dari pelatihan produk, materi promosi digital, hingga sistem komisi transparan yang dapat dijalankan secara penuh maupun paruh waktu.',

                    'benefit_1_title' => 'Komisi & Bonus Kompetitif',
                    'benefit_1_desc' => 'Dapatkan komisi penjualan kompetitif, insentif bulanan, hingga reward perjalanan resmi untuk pencapaian target.',
                    'benefit_2_title' => 'Tanpa Modal Stok Barang',
                    'benefit_2_desc' => 'Tidak perlu menyetok unit atau mengurus pengiriman. Seluruh instalasi dan perawatan ditangani langsung oleh teknisi dan CODY Coway.',
                    'benefit_3_title' => 'Pelatihan & Pendampingan Resmi',
                    'benefit_3_desc' => 'Akses pelatihan berkala mengenai pengetahuan produk, strategi konsultasi, hingga pemasaran digital secara gratis.',
                    'benefit_4_title' => 'Waktu Fleksibel & Jenjang Karier',
                    'benefit_4_desc' => 'Cocok bagi profesional, ibu rumah tangga, maupun pebisnis dengan jalur karier jelas hingga tingkat Health Manager.',

                    'steps_eyebrow' => 'Cara Bergabung',
                    'steps_headline' => '3 Langkah Mudah Menjadi Mitra Resmi',
                    'step_1_title' => 'Hubungi Tim Kami via WhatsApp',
                    'step_1_desc' => 'Isi formulir singkat di bawah ini untuk mendapatkan informasi program dan jadwal sesi perkenalan.',
                    'step_2_title' => 'Registrasi & Orientasi Produk',
                    'step_2_desc' => 'Lengkapi data diri (KTP & rekening) serta ikuti sesi training dasar Health Planner resmi Coway Indonesia.',
                    'step_3_title' => 'Mulai Edukasi & Raih Komisi',
                    'step_3_desc' => 'Dapatkan ID Health Planner resmi Anda dan mulai bantu keluarga Indonesia mendapatkan air murni serta udara bersih.',

                    'cta_eyebrow' => 'Daftar Sekarang',
                    'cta_headline' => 'Siap Memulai Perjalanan Bersama Coway?',
                    'cta_desc' => 'Masukkan nama dan nomor WhatsApp Anda untuk mendapatkan panduan pendaftaran Mitra Health Planner resmi serta jadwal sesi info terbaru.',
                    'cta_btn' => 'Daftar Mitra via WhatsApp',
                ],
                'en' => [
                    'hero_eyebrow' => 'Official Career & Partnership Opportunity',
                    'hero_headline' => 'Become a Coway Indonesia Health Planner Partner',
                    'hero_subheadline' => 'Build flexible income while promoting healthy living with Korea’s #1 Water & Air Purifier brand.',
                    'hero_tagline' => 'Zero Inventory • Official Training • Competitive Commission',

                    'about_eyebrow' => 'Why Join Us?',
                    'about_headline' => 'Benefits of Becoming a Coway Health Planner',
                    'about_desc' => 'Coway provides a complete support ecosystem from product training and digital marketing kits to a transparent commission structure you can run full-time or part-time.',

                    'benefit_1_title' => 'Competitive Commissions & Bonuses',
                    'benefit_1_desc' => 'Earn attractive sales commissions, monthly performance incentives, and official reward trips.',
                    'benefit_2_title' => 'Zero Inventory Required',
                    'benefit_2_desc' => 'No need to stock units or handle logistics. Delivery, installation, and maintenance are handled directly by Coway Technicians and CODY.',
                    'benefit_3_title' => 'Official Training & Mentorship',
                    'benefit_3_desc' => 'Free access to structured product knowledge, consultation techniques, and digital marketing workshops.',
                    'benefit_4_title' => 'Flexible Schedule & Career Path',
                    'benefit_4_desc' => 'Ideal for professionals, homemakers, and entrepreneurs with a clear career progression up to Health Manager.',

                    'steps_eyebrow' => 'How to Join',
                    'steps_headline' => '3 Simple Steps to Become an Official Partner',
                    'step_1_title' => 'Connect via WhatsApp',
                    'step_1_desc' => 'Fill out the quick form below to receive partnership details and upcoming info session schedules.',
                    'step_2_title' => 'Registration & Product Orientation',
                    'step_2_desc' => 'Complete your official registration documents and join Coway Indonesia’s introductory Health Planner training.',
                    'step_3_title' => 'Educate Families & Earn',
                    'step_3_desc' => 'Receive your Official Health Planner ID and start helping families enjoy pure water and clean air.',

                    'cta_eyebrow' => 'Apply Today',
                    'cta_headline' => 'Ready to Start Your Journey with Coway?',
                    'cta_desc' => 'Enter your name and WhatsApp number to receive the official Health Planner registration guide and upcoming onboarding schedule.',
                    'cta_btn' => 'Apply via WhatsApp',
                ],
            ],
        ];
    }
}
