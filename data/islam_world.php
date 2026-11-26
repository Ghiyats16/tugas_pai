<?php
declare(strict_types=1);

/**
 * Dataset Perkembangan Islam di Seluruh Dunia
 * Mencakup 6 benua berpenghuni dengan masing-masing 3 negara representatif (total 18 negara).
 * Setiap negara memuat koordinat geografis untuk titik 3D Globe serta narasi
 * masuknya Islam, masa perkembangan, hingga kondisi sekarang.
 */

function getWorldIslamData(): array
{
    return [
        'asia' => [
            'id' => 'asia',
            'name' => 'Asia',
            'subtitle' => 'Tempat Kelahiran Islam & Populasi Muslim Terbesar Dunia',
            'color' => '#eab308',
            'accent' => 'rgba(234, 179, 8, 0.22)',
            'center' => ['lat' => 24.0, 'lng' => 78.0],
            'description' => 'Asia merupakan benua tempat lahirnya agama Islam di Jazirah Arab pada abad ke-7 Masehi sekaligus rumah bagi lebih dari 60% populasi Muslim dunia saat ini, menyebar melalui jalur perdagangan darat (Jalur Sutra) dan jalur maritim Nusantara.',
            'countries' => [
                [
                    'id' => 'arab-saudi',
                    'name' => 'Arab Saudi',
                    'continent' => 'asia',
                    'continent_name' => 'Asia',
                    'capital' => 'Riyadh (Pusat Spiritual: Makkah & Madinah)',
                    'lat' => 21.4225,
                    'lng' => 39.8262,
                    'flag' => '🇸🇦',
                    'entry_era' => 'Abad ke-7 M (610 M)',
                    'entry_year' => 610,
                    'muslim_pop' => '± 31,5 Juta',
                    'muslim_pct' => '93%',
                    'tagline' => 'Titik Nol Wahyu dan Pusat Kiblat Umat Islam Sedunia',
                    'summary' => 'Arab Saudi adalah tempat kelahiran Islam melalui wahyu pertama kepada Nabi Muhammad SAW di Gua Hira, Makkah pada 610 M, dan menjadi pusat peradaban Islam global hingga masa modern sebagai Penjaga Dua Tanah Suci.',
                    'phases' => [
                        'masuk' => 'Islam lahir di Makkah pada tahun 610 M ketika Nabi Muhammad SAW menerima wahyu pertama Surah Al-Alaq ayat 1–5. Setelah periode dakwah di Makkah, Nabi hijrah ke Madinah pada 622 M (awal penanggalan Hijriah) dan mendirikan masyarakat Islam pertama berlandaskan Piagam Madinah. Pada 630 M (Fathu Makkah), Jazirah Arab bersatu di bawah naungan Islam.',
                        'perkembangan' => 'Sepeninggal Nabi Muhammad SAW, pemerintahan dilanjutkan oleh Khulafaur Rasyidin (632–661 M) yang menjadikan Madinah sebagai pusat kekhalifahan sebelum berpindah ke Damaskus (Umayyah) dan Baghdad (Abbasiyah). Hijaz (Makkah dan Madinah) tetap menjadi pusat spiritual, keilmuan hadis-fiqih, dan tujuan ibadah haji bagi umat Islam dari seluruh penjuru dunia, termasuk pada era Kesultanan Utsmaniyah.',
                        'sekarang' => 'Sejak berdirinya Kerajaan Arab Saudi modern pada tahun 1932 oleh Raja Abdulaziz bin Saud, negara ini mengemban peran sebagai Khadimul Haramain (Pelayan Dua Tanah Suci). Masjidil Haram di Makkah dan Masjid Nabawi di Madinah terus mengalami perluasan berteknologi modern untuk melayani jutaan jamaah haji dan umrah setiap tahunnya, diiringi modernisasi pendidikan, ekonomi Visi 2030, dan dialog antarperadaban.'
                    ],
                    'figures' => ['Nabi Muhammad SAW', 'Khulafaur Rasyidin', 'Imam Malik bin Anas'],
                    'landmarks' => ['Masjidil Haram (Makkah)', 'Masjid Nabawi (Madinah)', 'Masjid Quba'],
                    'timeline' => [
                        ['year' => '610 M', 'event' => 'Wahyu pertama diterima Nabi Muhammad SAW di Gua Hira, Makkah.'],
                        ['year' => '622 M', 'event' => 'Hijrah ke Madinah dan lahirnya Piagam Madinah.'],
                        ['year' => '630 M', 'event' => 'Fathu Makkah, penyebaran Islam ke seluruh Jazirah Arab.'],
                        ['year' => '1932–Kini', 'event' => 'Berdirinya Kerajaan Arab Saudi & modernisasi pelayanan Dua Tanah Suci.']
                    ]
                ],
                [
                    'id' => 'indonesia',
                    'name' => 'Indonesia',
                    'continent' => 'asia',
                    'continent_name' => 'Asia',
                    'capital' => 'Jakarta',
                    'lat' => -6.2088,
                    'lng' => 106.8456,
                    'flag' => '🇮🇩',
                    'entry_era' => 'Abad ke-7 hingga ke-13 M',
                    'entry_year' => 1267,
                    'muslim_pop' => '± 244 Juta',
                    'muslim_pct' => '87%',
                    'tagline' => 'Negara dengan Populasi Muslim Terbesar di Dunia',
                    'summary' => 'Islam masuk ke Nusantara secara damai melalui jalur perdagangan maritim, pernikahan, pendidikan pesantren, dan akulturasi budaya yang dipelopori para ulama dan Walisongo hingga membentuk wajah Islam moderat terbesar di dunia.',
                    'phases' => [
                        'masuk' => 'Para sejarawan mencatat kontak awal pedagang Muslim Arab, Persia, dan Gujarat dengan pelabuhan Nusantara sudah berlangsung sejak abad ke-7–8 M (era Sriwijaya), dibuktikan pula oleh temuan makam Fatimah binti Maimun di Gresik (1082 M) dan berdirinya Kesultanan Samudra Pasai di Aceh pada abad ke-13 M sebagai kerajaan Islam pertama yang kuat di Nusantara.',
                        'perkembangan' => 'Pada abad ke-15 dan ke-16, dakwah Islam berkembang pesat di Pulau Jawa melalui peran strategis Walisongo yang memadukan ajaran tauhid dengan kearifan lokal seperti wayang, gamelan, dan arsitektur masjid. Kerajaan-kerajaan Islam seperti Demak, Aceh Darussalam, Mataram Islam, Banten, Gowa-Tallo, hingga Ternate-Tidore menjadi pusat perdagangan, tasawuf, dan karya sastra Melayu-Jawi.',
                        'sekarang' => 'Indonesia menjadi negara berpenduduk Muslim terbesar di dunia dengan lebih dari 240 juta jiwa. Kehidupan Islam diwarnai oleh ribuan pesantren, universitas Islam negeri/swasta, serta organisasi kemasyarakatan besar seperti Nahdlatul Ulama (NU) dan Muhammadiyah yang berperan aktif dalam pendidikan, kesehatan, filantropi, serta mempromosikan Islam Wasathiyah (moderat) di kancah internasional.'
                    ],
                    'figures' => ['Walisongo (Sunan Kalijaga, Sunan Ampel)', 'Hamzah Fansuri', 'KH. Ahmad Dahlan & KH. Hasyim Asy\'ari'],
                    'landmarks' => ['Masjid Istiqlal (Jakarta)', 'Masjid Raya Baiturrahman (Aceh)', 'Masjid Agung Demak'],
                    'timeline' => [
                        ['year' => '1082 M', 'event' => 'Prasasti makam Islam Fatimah binti Maimun di Leran, Gresik.'],
                        ['year' => '1267 M', 'event' => 'Kesultanan Samudra Pasai berdiri di pesisir utara Sumatra.'],
                        ['year' => 'Abad 15–16 M', 'event' => 'Masa dakwah Walisongo dan berdirinya Kesultanan Demak.'],
                        ['year' => '1945–Kini', 'event' => 'Kontribusi umat Islam dalam kemerdekaan hingga era Islam moderat modern.']
                    ]
                ],
                [
                    'id' => 'tiongkok',
                    'name' => 'Tiongkok',
                    'continent' => 'asia',
                    'continent_name' => 'Asia',
                    'capital' => 'Beijing',
                    'lat' => 34.2658,
                    'lng' => 108.9541,
                    'flag' => '🇨🇳',
                    'entry_era' => 'Abad ke-7 M (651 M)',
                    'entry_year' => 651,
                    'muslim_pop' => '± 25–30 Juta',
                    'muslim_pct' => '± 2%',
                    'tagline' => 'Jejak Jalur Sutra Sejak Dinasti Tang hingga Arsitektur Masjid Pagoda',
                    'summary' => 'Islam tiba di Tiongkok sejak era Khulafaur Rasyidin melalui Jalur Sutra dan pelabuhan Canton pada masa Dinasti Tang, melahirkan akulturasi budaya Islam-Tionghoa yang unik dan tokoh besar seperti Laksamana Cheng Ho.',
                    'phases' => [
                        'masuk' => 'Catatan resmi Dinasti Tang mencatat kedatangan utusan Khalifah Utsman bin Affan pada tahun 651 M yang dipimpin Sa\'ad bin Abi Waqqas ke Chang\'an (kini Xi\'an) dan Guangzhou. Kaisar Gaozong menerima utusan tersebut dengan baik dan mengizinkan pembangunan masjid awal seperti Masjid Huaisheng di Guangzhou.',
                        'perkembangan' => 'Pada masa Dinasti Tang, Song, hingga Yuan dan Ming, komunitas pedagang Muslim Arab dan Persia menetap, menikah dengan penduduk lokal, dan membentuk etnis Hui. Puncaknya terlihat pada era Dinasti Ming ketika tokoh Muslim seperti Laksamana Zheng He (Cheng Ho) memimpin ekspedisi maritim dunia dan cendekiawan Han Kitab menerjemahkan pemikiran Islam ke dalam bahasa serta filsafat Tionghoa klasik.',
                        'sekarang' => 'Saat ini terdapat puluhan juta umat Muslim di Tiongkok, terutama dari etnis Hui, Uyghur, Kazakh, dan lainnya, dengan ribuan masjid yang tersebar dari Xi\'an hingga Beijing dan Yunnan. Masjid Raya Xi\'an dan Masjid Niujie tetap berdiri sebagai warisan arsitektur Islam bergaya Tionghoa yang dilestarikan sekaligus pusat ibadah dan budaya.'
                    ],
                    'figures' => ['Sa\'ad bin Abi Waqqas (tradisi historis)', 'Laksamana Zheng He (Cheng Ho)', 'Liu Zhi (Cendekiawan Han Kitab)'],
                    'landmarks' => ['Masjid Raya Xi\'an', 'Masjid Niujie (Beijing)', 'Masjid Huaisheng (Guangzhou)'],
                    'timeline' => [
                        ['year' => '651 M', 'event' => 'Utusan Khalifah Utsman bin Affan tiba di istana Dinasti Tang.'],
                        ['year' => '742 M', 'event' => 'Pembangunan awal Masjid Raya Xi\'an dengan arsitektur khas Tionghoa.'],
                        ['year' => '1405–1433 M', 'event' => 'Ekspedisi maritim Laksamana Muslim Zheng He hingga ke Nusantara & Afrika.'],
                        ['year' => 'Abad 21', 'event' => 'Pelestarian masjid bersejarah dan kehidupan komunitas Muslim Hui di berbagai provinsi.']
                    ]
                ]
            ]
        ],

        'afrika' => [
            'id' => 'afrika',
            'name' => 'Afrika',
            'subtitle' => 'Benua Hijrah Pertama & Pusat Keilmuan Islam Klasik',
            'color' => '#10b981',
            'accent' => 'rgba(16, 185, 129, 0.22)',
            'center' => ['lat' => 6.5, 'lng' => 20.0],
            'description' => 'Afrika memiliki ikatan sejarah paling awal dengan Islam sejak peristiwa hijrah pertama ke Habasyah (Ethiopia) pada 615 M. Dari Lembah Nil dan Maghrib hingga Afrika Sub-Sahara, Islam berkembang menjadi kekuatan intelektual dan sosial yang besar.',
            'countries' => [
                [
                    'id' => 'mesir',
                    'name' => 'Mesir',
                    'continent' => 'afrika',
                    'continent_name' => 'Afrika',
                    'capital' => 'Kairo',
                    'lat' => 30.0444,
                    'lng' => 31.2357,
                    'flag' => '🇪🇬',
                    'entry_era' => 'Abad ke-7 M (641 M)',
                    'entry_year' => 641,
                    'muslim_pop' => '± 95 Juta',
                    'muslim_pct' => '90%',
                    'tagline' => 'Negeri Seribu Menara & Rumah Universitas Al-Azhar',
                    'summary' => 'Mesir menjadi salah satu pusat peradaban Islam terpenting sejak abad ke-7 M, melahirkan kota Fustat-Kairo dan Universitas Al-Azhar yang menjadi kiblat keilmuan Islam dunia selama lebih dari seribu tahun.',
                    'phases' => [
                        'masuk' => 'Islam masuk ke Mesir pada masa Khalifah Umar bin Khattab melalui ekspedisi yang dipimpin oleh Amr bin Ash pada tahun 639–641 M. Ia mendirikan kota Fustat serta membangun Masjid Amr bin Ash pada 641–642 M sebagai masjid pertama di Benua Afrika dengan pendekatan toleransi terhadap penduduk lokal.',
                        'perkembangan' => 'Di bawah Dinasti Fatimiyah (969 M), Kairo didirikan dan Masjid sekaligus Universitas Al-Azhar dibangun pada 970 M. Pada era Dinasti Ayyubiyah (Salahuddin Al-Ayyubi) dan Mamluk, Mesir menjadi benteng pertahanan dunia Islam serta pusat seni arsitektur, tafsir, fiqih, dan kedokteran yang melahirkan ulama besar seperti Imam As-Suyuthi dan Ibnu Hajar Al-Asqalani.',
                        'sekarang' => 'Mesir modern berpenduduk mayoritas Muslim Sunni dengan Kairo dijuluki sebagai "Kota Seribu Menara". Universitas Al-Azhar Kairo menjadi rujukan utama keilmuan Islam moderat bagi mahasiswa dari lebih 100 negara, termasuk ribuan pelajar asal Indonesia, sambil menjaga tradisi keilmuan dan warisan arsitektur bersejarah.'
                    ],
                    'figures' => ['Amr bin Ash', 'Salahuddin Al-Ayyubi', 'Imam Jalaluddin As-Suyuthi'],
                    'landmarks' => ['Masjid & Universitas Al-Azhar', 'Masjid Amr bin Ash', 'Masjid Muhammad Ali'],
                    'timeline' => [
                        ['year' => '641 M', 'event' => 'Islam masuk melalui Amr bin Ash dan berdirinya Masjid pertama di Afrika.'],
                        ['year' => '970 M', 'event' => 'Pendirian Masjid Al-Azhar di Kairo yang kelak menjadi universitas tertua.'],
                        ['year' => '1171 M', 'event' => 'Salahuddin Al-Ayyubi mendirikan Dinasti Ayyubiyah di Mesir.'],
                        ['year' => 'Abad 20–Kini', 'event' => 'Al-Azhar menjadi pusat studi Islam global bagi mahasiswa mancanegara.']
                    ]
                ],
                [
                    'id' => 'maroko',
                    'name' => 'Maroko',
                    'continent' => 'afrika',
                    'continent_name' => 'Afrika',
                    'capital' => 'Rabat (Kota Bersejarah: Fez & Marrakesh)',
                    'lat' => 34.0331,
                    'lng' => -5.0003,
                    'flag' => '🇲🇦',
                    'entry_era' => 'Abad ke-7 M (682 M)',
                    'entry_year' => 682,
                    'muslim_pop' => '± 37 Juta',
                    'muslim_pct' => '99%',
                    'tagline' => 'Gerbang Maghrib & Universitas Tertua di Dunia Al-Qarawiyyin',
                    'summary' => 'Maroko memeluk Islam sejak akhir abad ke-7 M dan berkembang menjadi pusat dinasti-dinasti besar Afrika Utara serta jembatan peradaban Islam menuju Andalusia di Eropa.',
                    'phases' => [
                        'masuk' => 'Islam mulai menjangkau wilayah Maghrib Al-Aqsha (Maroko) melalui ekspedisi Uqbah bin Nafi\' sekitar tahun 682 M, dan semakin mengakar ketika Musa bin Nushair mempererat dakwah kepada suku Amazigh (Berber). Dari wilayah ini pula panglima Tariq bin Ziyad menyeberangi Selat Gibraltar ke Andalusia pada 711 M.',
                        'perkembangan' => 'Pada 789 M, Dinasti Idrisiyah mendirikan kota Fez. Di kota inilah Fatimah Al-Fihri mendirikan Masjid dan Universitas Al-Qarawiyyin (859 M) yang diakui UNESCO sebagai lembaga pendidikan tinggi tertua yang terus beroperasi di dunia. Kejayaan berlanjut pada era Dinasti Murabithun, Muwahhidun, dan Mariniyah yang memadukan seni Islam Maghrib dan Andalusia.',
                        'sekarang' => 'Maroko modern merupakan negara berdaulat yang menjadikan Islam (Mazhab Maliki dan tradisi tasawuf moderat) sebagai identitas budaya dan konstitusionalnya. Masjid Hassan II di Casablanca yang menjulang di tepi Samudra Atlantik serta pelestarian kota tua Fez menunjukkan perpaduan harmoni tradisi Islam klasik dan arsitektur modern.'
                    ],
                    'figures' => ['Uqbah bin Nafi\'', 'Fatimah Al-Fihri', 'Ibnu Battutah (Penjelajah Muslim dari Tangier)'],
                    'landmarks' => ['Universitas Al-Qarawiyyin (Fez)', 'Masjid Hassan II (Casablanca)', 'Masjid Koutoubia (Marrakesh)'],
                    'timeline' => [
                        ['year' => '682 M', 'event' => 'Ekspedisi Uqbah bin Nafi\' memperkenalkan Islam ke wilayah Maghrib.'],
                        ['year' => '859 M', 'event' => 'Fatimah Al-Fihri mendirikan Masjid & Universitas Al-Qarawiyyin di Fez.'],
                        ['year' => '1325 M', 'event' => 'Ibnu Battutah memulai perjalanan legendarisnya dari Tangier ke seluruh dunia Islam.'],
                        ['year' => '1993–Kini', 'event' => 'Peresmian Masjid Hassan II & peran Maroko dalam diplomasi Islam moderat.']
                    ]
                ],
                [
                    'id' => 'afrika-selatan',
                    'name' => 'Afrika Selatan',
                    'continent' => 'afrika',
                    'continent_name' => 'Afrika',
                    'capital' => 'Pretoria / Cape Town (Pusat Sejarah Islam)',
                    'lat' => -33.9249,
                    'lng' => 18.4241,
                    'flag' => '🇿🇦',
                    'entry_era' => 'Abad ke-17 M (1658–1694 M)',
                    'entry_year' => 1694,
                    'muslim_pop' => '± 1,1 Juta',
                    'muslim_pct' => '± 2%',
                    'tagline' => 'Jejak Ulama Nusantara Syekh Yusuf Al-Makassari di Ujung Selatan Afrika',
                    'summary' => 'Sejarah masuknya Islam di Afrika Selatan memiliki hubungan erat dengan Nusantara, berawal dari pengasingan ulama pejuang asal Makassar dan Jawa pada abad ke-17 oleh VOC di kawasan Cape Town.',
                    'phases' => [
                        'masuk' => 'Islam pertama kali berakar di Cape Town pada pertengahan hingga akhir abad ke-17 melalui kaum Muslim yang dibawa VOC sebagai tawanan politik dan pekerja dari Nusantara (termasuk komunitas Mardyckers). Titik penting terjadi pada tahun 1694 ketika ulama besar asal Sulawesi, Syekh Yusuf Al-Makassari, diasingkan ke Zandvliet (kini Macassar, Cape Town) dan membina komunitas Muslim pertama secara terorganisir.',
                        'perkembangan' => 'Pada akhir abad ke-18, Imam Abdullah Kadi Abdus Salam (Tuan Guru) yang berasal dari Tidore mendirikan masjid pertama di Afrika Selatan, Masjid Auwal (1794), di kawasan Bo-Kaap serta mendirikan madrasah dan menulis mushaf Al-Qur\'an dari hafalan. Pada abad ke-19, gelombang Muslim dari India turut memperkaya komunitas Islam di Natal dan Johannesburg.',
                        'sekarang' => 'Umat Islam di Afrika Selatan saat ini dikenal aktif dalam bidang pendidikan, amal kemanusiaan, hak asasi manusia, dan dialog lintas agama. Kawasan Bo-Kaap dengan rumah berwarna-warni serta Makam Syekh Yusuf di Macassar menjadi simbol kuat persaudaraan sejarah antara Afrika Selatan dan Indonesia.'
                    ],
                    'figures' => ['Syekh Yusuf Al-Makassari', 'Imam Abdullah bin Qadi Abdussalam (Tuan Guru)', 'Imam Abdullah Haron'],
                    'landmarks' => ['Masjid Auwal (Bo-Kaap, Cape Town)', 'Kramat Syekh Yusuf (Macassar)', 'Masjid Juma (Durban)'],
                    'timeline' => [
                        ['year' => '1694 M', 'event' => 'Syekh Yusuf Al-Makassari tiba di Cape Town dan membina komunitas Muslim awal.'],
                        ['year' => '1794 M', 'event' => 'Tuan Guru mendirikan Masjid Auwal sebagai masjid pertama di Afrika Selatan.'],
                        ['year' => 'Abad 19 M', 'event' => 'Kedatangan komunitas Muslim India yang memperluas dakwah ke Durban & Transvaal.'],
                        ['year' => '1994–Kini', 'event' => 'Pengakuan penuh komunitas Muslim dalam demokrasi pasca-Apartheid.']
                    ]
                ]
            ]
        ],

        'eropa' => [
            'id' => 'eropa',
            'name' => 'Eropa',
            'subtitle' => 'Dari Kegemilangan Al-Andalus hingga Dinamika Masyarakat Multikultural',
            'color' => '#38bdf8',
            'accent' => 'rgba(56, 189, 248, 0.22)',
            'center' => ['lat' => 47.0, 'lng' => 10.0],
            'description' => 'Sejarah Islam di Eropa membentang dari peradaban ilmiah Al-Andalus di Semenanjung Iberia abad ke-8, warisan Utsmaniyah di Balkan, hingga pertumbuhan komunitas Muslim modern di kota-kota besar Eropa Barat.',
            'countries' => [
                [
                    'id' => 'spanyol',
                    'name' => 'Spanyol',
                    'continent' => 'eropa',
                    'continent_name' => 'Eropa',
                    'capital' => 'Madrid (Pusat Sejarah: Córdoba & Granada)',
                    'lat' => 37.8882,
                    'lng' => -4.7794,
                    'flag' => '🇪🇸',
                    'entry_era' => 'Abad ke-8 M (711 M)',
                    'entry_year' => 711,
                    'muslim_pop' => '± 2,4 Juta',
                    'muslim_pct' => '5%',
                    'tagline' => 'Cahaya Ilmu Pengetahuan Al-Andalus yang Menerangi Renaisans Eropa',
                    'summary' => 'Islam hadir di Spanyol selama hampir delapan abad (711–1492 M) dengan nama Al-Andalus, menjadikannya mercusuar ilmu pengetahuan, filsafat, kedokteran, arsitektur, dan koeksistensi budaya di Eropa Abad Pertengahan.',
                    'phases' => [
                        'masuk' => 'Islam masuk ke Semenanjung Iberia pada tahun 711 M di bawah komando Tariq bin Ziyad atas perintah Gubernur Musa bin Nushair. Dalam beberapa tahun, sebagian besar wilayah Iberia beralih menjadi Al-Andalus di bawah kekuasaan Kekhalifahan Umayyah dan kemudian berdiri sebagai Keamiran serta Kekhalifahan Córdoba pada abad ke-8 hingga ke-10 M.',
                        'perkembangan' => 'Di bawah Abdurrahman III dan Al-Hakam II, Córdoba menjadi kota termaju di Eropa dengan ratusan perpustakaan, penerangan jalan, serta pusat terjemahan karya ilmiah. Al-Andalus melahirkan ilmuwan besar seperti Ibnu Rusyd (Averroes), Ibnu Hazm, Az-Zahrawi (bapak bedah modern), dan Abbas bin Firnas, dengan peninggalan arsitektur agung seperti Masjid Agung Córdoba dan Istana Alhambra di Granada hingga berakhirnya pemerintahan Nasrid pada 1492.',
                        'sekarang' => 'Setelah berabad-abad terhenti pasca-1492, Islam kembali tumbuh di Spanyol modern melalui pengakuan kebebasan beragama sejak dekade 1970-an dan Perjanjian Kerja Sama Negara dengan Komisi Islam Spanyol tahun 1992. Kini lebih dari 2 juta Muslim menetap di Spanyol dengan masjid ikonik seperti Masjid Agung Granada dan Pusat Kebudayaan Islam Madrid.'
                    ],
                    'figures' => ['Tariq bin Ziyad', 'Abdurrahman III', 'Ibnu Rusyd & Az-Zahrawi'],
                    'landmarks' => ['Mezquita-Catedral Córdoba', 'Istana Alhambra (Granada)', 'Masjid Agung Granada'],
                    'timeline' => [
                        ['year' => '711 M', 'event' => 'Tariq bin Ziyad mendarat di Gibraltar dan membuka era Al-Andalus.'],
                        ['year' => '929 M', 'event' => 'Berdirinya Kekhalifahan Córdoba sebagai pusat ilmu dan seni Eropa.'],
                        ['year' => '1492 M', 'event' => 'Runtuhnya Kerajaan Nasrid di Granada menandai akhir kekuasaan Islam di Iberia.'],
                        ['year' => '1992–Kini', 'event' => 'Pengakuan hukum Islam di Spanyol modern & berdirinya Masjid Agung Granada (2003).']
                    ]
                ],
                [
                    'id' => 'bosnia-herzegovina',
                    'name' => 'Bosnia dan Herzegovina',
                    'continent' => 'eropa',
                    'continent_name' => 'Eropa',
                    'capital' => 'Sarajevo',
                    'lat' => 43.8563,
                    'lng' => 18.4131,
                    'flag' => '🇧🇦',
                    'entry_era' => 'Abad ke-15 M (1463 M)',
                    'entry_year' => 1463,
                    'muslim_pop' => '± 1,7 Juta',
                    'muslim_pct' => '51%',
                    'tagline' => 'Benteng Islam Pribumi Eropa di Jantung Semenanjung Balkan',
                    'summary' => 'Bosnia dan Herzegovina merupakan salah satu negara di Eropa dengan populasi Muslim pribumi (etnis Bosniak) sebagai mayoritas, berakar sejak era Kesultanan Utsmaniyah pada abad ke-15 hingga masa modern.',
                    'phases' => [
                        'masuk' => 'Kontak awal terjadi pada abad ke-14–15, dan Islam mengakar kuat setelah Kesultanan Utsmaniyah di bawah Sultan Mehmed II memasuki Kerajaan Bosnia pada tahun 1463. Penduduk lokal Bosnia memeluk Islam secara bertahap dan sukarela sehingga melahirkan identitas Muslim Eropa khas Balkan.',
                        'perkembangan' => 'Selama empat abad pemerintahan Utsmaniyah, kota Sarajevo, Mostar, dan Travnik berkembang pesat dengan berdirinya masjid, madrasah, perpustakaan, dan jembatan batu bersejarah seperti Masjid Gazi Husrev-beg (1531) dan Stari Most di Mostar. Ulama Bosnia turut berkarya dalam sastra dan keilmuan Islam dalam bahasa Turki, Arab, Persia, dan Bosnia.',
                        'sekarang' => 'Meskipun sempat menghadapi tekanan era Austro-Hungaria, Yugoslavia, dan tragedi perang Bosnia (1992–1995), umat Islam Bosnia bangkit menjaga warisan keislaman mereka secara damai dan moderat. Sarajevo dijuluki "Yerusalem Eropa" karena berdampingannya masjid, gereja, dan sinagoga, dengan Fakultas Studi Islam Sarajevo menjadi pusat kajian Islam Eropa yang disegani.'
                    ],
                    'figures' => ['Gazi Husrev-beg', 'Mehmed Spaho', 'Alija Izetbegović'],
                    'landmarks' => ['Masjid Gazi Husrev-beg (Sarajevo)', 'Jembatan Stari Most (Mostar)', 'Masjid Kaisar (Careva Džamija)'],
                    'timeline' => [
                        ['year' => '1463 M', 'event' => 'Kesultanan Utsmaniyah memasuki Bosnia dan memulai penyebaran Islam secara luas.'],
                        ['year' => '1531 M', 'event' => 'Pembangunan Masjid Gazi Husrev-beg sebagai pusat keilmuan di Sarajevo.'],
                        ['year' => '1992–1995 M', 'event' => 'Perjuangan mempertahankan kedaulatan Bosnia dan kelestarian komunitas Muslim.'],
                        ['year' => 'Abad 21', 'event' => 'Kebangkitan pendidikan Islam moderat dan dialog antaragama di Balkan.']
                    ]
                ],
                [
                    'id' => 'inggris',
                    'name' => 'Inggris (Britania Raya)',
                    'continent' => 'eropa',
                    'continent_name' => 'Eropa',
                    'capital' => 'London',
                    'lat' => 51.5072,
                    'lng' => -0.1276,
                    'flag' => '🇬🇧',
                    'entry_era' => 'Abad ke-19 M (1889 M Masjid Pertama)',
                    'entry_year' => 1889,
                    'muslim_pop' => '± 3,9 Juta',
                    'muslim_pct' => '6,5%',
                    'tagline' => 'Jejak Pelaut Muslim & Transformasi Komunitas Akademis Eropa Barat',
                    'summary' => 'Islam di Inggris berkembang dari kontak intelektual era Ratu Elizabeth, kedatangan pelaut Muslim abad ke-19 dan berdirinya masjid pertama di Liverpool dan Woking, hingga menjadi komunitas dinamis yang berpengaruh di Eropa Barat.',
                    'phases' => [
                        'masuk' => 'Meskipun pertukaran diplomatik sudah terjadi sejak abad ke-16 (hubungan Ratu Elizabeth I dan Kesultanan Maroko/Utsmaniyah), komunitas Muslim menetap baru terbentuk pada abad ke-19 melalui para pelaut (lascar) asal Yaman, India, dan Melayu di pelabuhan Cardiff, Liverpool, dan London. Pada tahun 1889, pengacara Inggris mualaf Abdullah Quilliam mendirikan Masjid Liverpool, disusul berdirinya Masjid Shah Jahan di Woking.',
                        'perkembangan' => 'Pasca Perang Dunia II (dekade 1950–1970-an), kebutuhan tenaga kerja mendorong migrasi besar masyarakat Muslim dari kawasan Persemakmuran seperti Pakistan, Bangladesh, India, dan Afrika Timur. Mereka membangun jaringan masjid, sekolah Islam, dan organisasi masyarakat sipil di kota-kota industri seperti London, Birmingham, dan Bradford.',
                        'sekarang' => 'Kini terdapat hampir 4 juta Muslim di Inggris Raya yang berperan aktif di bidang akademik, kedokteran, media, hukum, hingga pemerintahan (termasuk Wali Kota London dan anggota parlemen). Inggris juga menjadi salah satu pusat keuangan syariah terbesar di dunia Barat serta lokasi Masjid Pusat London (Regent\'s Park) dan Cambridge Central Mosque yang ramah lingkungan.'
                    ],
                    'figures' => ['Abdullah Quilliam', 'Marmaduke Pickthall (Penerjemah Al-Qur\'an)', 'Syed Ameer Ali'],
                    'landmarks' => ['Cambridge Central Mosque', 'London Central Mosque (Regent\'s Park)', 'Masjid Shah Jahan (Woking)'],
                    'timeline' => [
                        ['year' => '1889 M', 'event' => 'Abdullah Quilliam merintis komunitas Muslim dan masjid awal di Liverpool.'],
                        ['year' => '1889 M', 'event' => 'Pembangunan Masjid Shah Jahan di Woking sebagai masjid berarsitektur khusus pertama.'],
                        ['year' => '1950–1970 M', 'event' => 'Gelombang imigrasi Muslim Persemakmuran memperkuat jaringan masjid dan dakwah.'],
                        ['year' => '2019–Kini', 'event' => 'Peresmian Cambridge Central Mosque (masjid ramah lingkungan pertama di Eropa).']
                    ]
                ]
            ]
        ],

        'amerika-utara' => [
            'id' => 'amerika-utara',
            'name' => 'Amerika Utara',
            'subtitle' => 'Dari Jejak Afrika Awal hingga Komunitas Muslim Multietnis Modern',
            'color' => '#a78bfa',
            'accent' => 'rgba(167, 139, 250, 0.22)',
            'center' => ['lat' => 39.0, 'lng' => -98.0],
            'description' => 'Sejarah Islam di Amerika Utara berakar sejak abad ke-16 hingga ke-18 melalui kaum Muslim Afrika yang dibawa ke Benua Amerika, lalu diperkuat gelombang imigrasi abad ke-19–20 dan menjadi komunitas yang beragam secara etnis maupun intelektual.',
            'countries' => [
                [
                    'id' => 'amerika-serikat',
                    'name' => 'Amerika Serikat',
                    'continent' => 'amerika-utara',
                    'continent_name' => 'Amerika Utara',
                    'capital' => 'Washington, D.C.',
                    'lat' => 38.9072,
                    'lng' => -77.0369,
                    'flag' => '🇺🇸',
                    'entry_era' => 'Abad ke-18 M (Sekitar 1730-an)',
                    'entry_year' => 1730,
                    'muslim_pop' => '± 4,5 Juta',
                    'muslim_pct' => '1,3%',
                    'tagline' => 'Dari Tokoh Budak Berpendidikan hingga Jaringan Masjid Nusantara & Global',
                    'summary' => 'Sejarah Islam di Amerika Serikat bermula dari ribuan Muslim Afrika Barat berpendidikan yang mempertahankan iman di masa perbudakan, berlanjut pada imigrasi awal abad ke-20, kebangkitan Muslim Afrika-Amerika, hingga era multikultural.',
                    'phases' => [
                        'masuk' => 'Sekitar 15–20% orang Afrika yang dibawa ke Amerika Serikat pada abad ke-17 hingga ke-19 adalah Muslim terpelajar yang menguasai bahasa Arab dan hafal Al-Qur\'an, seperti Ayuba Suleiman Diallo (1731) dan Omar ibn Said yang menulis otobiografinya dalam aksara Arab pada tahun 1831 di North Carolina.',
                        'perkembangan' => 'Pada akhir abad ke-19 hingga awal abad ke-20, gelombang imigran Muslim asal Suriah, Lebanon, Albania, dan Bosnia mulai mendirikan masjid awal, termasuk "Mother Mosque of America" di Cedar Rapids, Iowa (1934). Pada pertengahan abad ke-20, Islam juga tumbuh pesat di kalangan warga Afrika-Amerika melalui perjuangan kesetaraan rasial yang dipelopori tokoh seperti Malcolm X (El-Hajj Malik El-Shabazz) dan Imam Warith Deen Mohammed.',
                        'sekarang' => 'Saat ini jutaan Muslim Amerika Serikat berasal dari latar belakang yang sangat beragam (Afrika-Amerika, Asia Selatan, Arab, Asia Tenggara termasuk diaspora Indonesia) dengan lebih dari 2.700 masjid dan pusat Islam. Mereka aktif dalam bidang teknologi, kedokteran, akademisi, seni, dan layanan sosial termasuk organisasi seperti ISNA dan masjid komunitas seperti Islamic Center of America di Dearborn.'
                    ],
                    'figures' => ['Omar ibn Said', 'Malcolm X (El-Hajj Malik El-Shabazz)', 'Imam Warith Deen Mohammed'],
                    'landmarks' => ['Mother Mosque of America (Iowa)', 'Islamic Center of Washington', 'Islamic Center of America (Dearborn)'],
                    'timeline' => [
                        ['year' => '1731–1831 M', 'event' => 'Tokoh Muslim Afrika seperti Ayuba Diallo dan Omar ibn Said mempertahankan Islam di Amerika.'],
                        ['year' => '1934 M', 'event' => 'Pembangunan Mother Mosque of America di Cedar Rapids, Iowa.'],
                        ['year' => '1964–1975 M', 'event' => 'Transformasi gerakan Islam arus utama Afrika-Amerika oleh Malcolm X & W.D. Mohammed.'],
                        ['year' => 'Abad 21', 'event' => 'Komunitas Muslim berkembang di seluruh 50 negara bagian dengan ribuan masjid dan sekolah.']
                    ]
                ],
                [
                    'id' => 'kanada',
                    'name' => 'Kanada',
                    'continent' => 'amerika-utara',
                    'continent_name' => 'Amerika Utara',
                    'capital' => 'Ottawa',
                    'lat' => 53.5461,
                    'lng' => -113.4938,
                    'flag' => '🇨🇦',
                    'entry_era' => 'Abad ke-19 M (1851–1871 M)',
                    'entry_year' => 1871,
                    'muslim_pop' => '± 1,8 Juta',
                    'muslim_pct' => '4,9%',
                    'tagline' => 'Rumah Masjid Pertama di Amerika Utara Bagian Utara Sejak 1938',
                    'summary' => 'Islam di Kanada berawal dari keluarga perintis Muslim di pertengahan abad ke-19 dan terus berkembang menjadi salah satu komunitas agama dengan pertumbuhan tercepat dalam masyarakat multikultural Kanada.',
                    'phases' => [
                        'masuk' => 'Sensus Kanada tahun 1871 mencatat keluarga Muslim pertama yang menetap, yakni pasangan James dan Agnes Love yang masuk Islam di Skotlandia sebelum bermigrasi ke Ontario pada 1851. Pada awal 1900-an, gelombang pedagang asal Suriah dan Lebanon bermukim di provinsi Alberta dan Saskatchewan.',
                        'perkembangan' => 'Tonggak sejarah paling penting adalah berdirinya Masjid Al-Rashid di Edmonton, Alberta pada tahun 1938 berkat kegigihan Hilwie Hamdon dan komunitas Muslim setempat yang mengumpulkan dana lintas agama. Kebijakan imigrasi Kanada yang terbuka sejak dekade 1960-an membawa kaum profesional Muslim dari Asia Selatan, Timur Tengah, dan Afrika Utara ke Toronto, Montreal, dan Vancouver.',
                        'sekarang' => 'Populasi Muslim Kanada telah melampaui 1,7 juta jiwa dan berperan aktif dalam kehidupan sipil, riset universitas, bisnis, serta lembaga amal nasional. Masjid Al-Rashid kini dilestarikan sebagai situs bersejarah di Fort Edmonton Park, sementara masjid-masjid modern berperan sebagai pusat layanan sosial dan dialog antariman.'
                    ],
                    'figures' => ['Hilwie Hamdon (Perintis Masjid Al-Rashid)', 'Ali & Peter Jihad', 'Dr. Ingrid Mattson'],
                    'landmarks' => ['Masjid Al-Rashid (Edmonton)', 'Islamic Foundation of Toronto', 'Centre Culturel Islamique de Québec'],
                    'timeline' => [
                        ['year' => '1871 M', 'event' => 'Sensus resmi Kanada pertama kali mencatat warga Muslim menetap di Ontario.'],
                        ['year' => '1938 M', 'event' => 'Peresmian Masjid Al-Rashid di Edmonton sebagai masjid pertama di Kanada.'],
                        ['year' => '1967–1990 M', 'event' => 'Pertumbuhan pesat komunitas Muslim di kota-kota besar pasca-reformasi imigrasi.'],
                        ['year' => 'Abad 21', 'event' => 'Islam menjadi agama dengan pertumbuhan tercepat kedua dalam masyarakat multikultural Kanada.']
                    ]
                ],
                [
                    'id' => 'meksiko',
                    'name' => 'Meksiko',
                    'continent' => 'amerika-utara',
                    'continent_name' => 'Amerika Utara',
                    'capital' => 'Mexico City',
                    'lat' => 19.4326,
                    'lng' => -99.1332,
                    'flag' => '🇲🇽',
                    'entry_era' => 'Abad ke-16 (Jejak Morisco) & Abad ke-20',
                    'entry_year' => 1989,
                    'muslim_pop' => '± 8–15 Ribu',
                    'muslim_pct' => '< 0,1%',
                    'tagline' => 'Jejak Arsitektur Mudéjar hingga Komunitas Muslim Chiapas Modern',
                    'summary' => 'Meski jumlahnya masih minoritas kecil, jejak Islam di Meksiko terekam sejak kedatangan keturunan Morisco pada era kolonial, imigran Arab abad ke-20, hingga tumbuhnya komunitas Muslim lokal di Chiapas dan Mexico City.',
                    'phases' => [
                        'masuk' => 'Jejak awal Islam di Meksiko berawal pada abad ke-16 ketika sebagian kaum Morisco (Muslim Spanyol yang dipaksa berpindah agama) dan pengrajin berlatar budaya Andalusia ikut menyeberang ke Dunia Baru, meninggalkan pengaruh seni Mudéjar pada arsitektur gereja, air mancur, dan keramik Talavera di Puebla.',
                        'perkembangan' => 'Pertumbuhan komunitas Muslim yang terbuka baru dimulai pada awal hingga akhir abad ke-20 melalui kedatangan imigran asal Lebanon, Suriah, dan Mesir serta berdirinya masjid pertama di Meksiko, Masjid Suraya, di Torreón pada tahun 1989. Pada pertengahan 1990-an, sejumlah warga asli Tzotzil Maya di San Cristóbal de las Casas, Chiapas memeluk Islam secara terbuka.',
                        'sekarang' => 'Komunitas Muslim Meksiko berkembang secara damai melalui pusat studi Islam di Mexico City, Guadalajara, Monterrey, dan Chiapas. Terjemahan Al-Qur\'an ke dalam bahasa Spanyol dan bahasa lokal Tzotzil serta kegiatan pengenalan budaya Islam semakin aktif menjembatani pemahaman di tengah mayoritas masyarakat Katolik Meksiko.'
                    ],
                    'figures' => ['Hassan Zain Chamut', 'Omar Weston (Centro Islámico de México)', 'Komunitas Muslim Tzotzil Chiapas'],
                    'landmarks' => ['Masjid Suraya (Torreón)', 'Centro Educativo de la Comunidad Musulmana (Mexico City)', 'Masjid Al-Kausar (Chiapas)'],
                    'timeline' => [
                        ['year' => 'Abad 16 M', 'event' => 'Pengaruh seni Mudéjar dari Andalusia mewarnai arsitektur awal Meksiko.'],
                        ['year' => '1989 M', 'event' => 'Berdirinya Masjid Suraya di Torreón sebagai masjid pertama di Meksiko.'],
                        ['year' => '1995 M', 'event' => 'Tumbuhnya komunitas Muslim pribumi Tzotzil di wilayah Chiapas.'],
                        ['year' => 'Abad 21', 'event' => 'Penerjemahan literatur Islam ke bahasa Spanyol & perkembangan pusat dakwah di kota besar.']
                    ]
                ]
            ]
        ],

        'amerika-selatan' => [
            'id' => 'amerika-selatan',
            'name' => 'Amerika Selatan',
            'subtitle' => 'Jejak Perjuangan Budak Malê, Imigran Arab, hingga Diaspora Jawa',
            'color' => '#fb7185',
            'accent' => 'rgba(251, 113, 133, 0.22)',
            'center' => ['lat' => -14.0, 'lng' => -58.0],
            'description' => 'Islam di Amerika Selatan memiliki sejarah unik yang memadukan perjuangan Muslim Afrika di Brasil abad ke-19, gelombang imigran Suriah-Lebanon di Argentina dan Brasil, serta kehadiran komunitas Muslim Jawa di Suriname.',
            'countries' => [
                [
                    'id' => 'brasil',
                    'name' => 'Brasil',
                    'continent' => 'amerika-selatan',
                    'continent_name' => 'Amerika Selatan',
                    'capital' => 'Brasília (Pusat Muslim: São Paulo & Salvador)',
                    'lat' => -23.5505,
                    'lng' => -46.6333,
                    'flag' => '🇧🇷',
                    'entry_era' => 'Abad ke-16 hingga ke-19 (Pemberontakan Malê 1835)',
                    'entry_year' => 1835,
                    'muslim_pop' => '± 1–1,5 Juta (estimasi komunitas & simpatisan)',
                    'muslim_pct' => '± 0,5%',
                    'tagline' => 'Kisah Heroik Muslim Malê di Bahia hingga Pusat Islam Terbesar Amerika Latin',
                    'summary' => 'Brasil menyimpan catatan sejarah Islam paling dramatis di Amerika Selatan melalui komunitas budak Muslim terpelajar (kaum Malê) di Salvador da Bahia abad ke-19 serta imigran Arab yang membangun masjid tertua di kawasan ini.',
                    'phases' => [
                        'masuk' => 'Kaum Muslim pertama tiba di Brasil sejak abad ke-16 hingga awal ke-19 sebagai orang-orang Afrika Barat yang diperbudak (suku Yoruba, Hausa, dan Fulani). Di Bahia, mereka dikenal sebagai kaum "Malê" yang tetap melek huruf Arab, menghafal Al-Qur\'an, dan memimpin Pemberontakan Malê pada tahun 1835 menuntut kebebasan beribadah.',
                        'perkembangan' => 'Pada akhir abad ke-19 dan awal abad ke-20, ribuan imigran asal Suriah dan Lebanon berdatangan ke São Paulo, Curitiba, dan Foz do Iguaçu. Mereka mendirikan Mesquita Brasil di São Paulo pada tahun 1929 (selesai konstruksi penuh pada 1950-an) yang diakui sebagai masjid tertua di Amerika Selatan.',
                        'sekarang' => 'Komunitas Muslim Brasil kini terpusat di São Paulo, Foz do Iguaçu (kawasan perbatasan tiga negara dengan Masjid Omar Ibn Al-Khattab yang megah), dan Rio de Janeiro. Selain keturunan Arab, semakin banyak warga asli Brasil yang memeluk Islam melalui keterbukaan budaya dan dialog publik.'
                    ],
                    'figures' => ['Pemimpin Pemberontakan Malê (Pacifico Licutan & Luís Sanin)', 'Syeikh Ahmad Saleh Mahairi'],
                    'landmarks' => ['Mesquita Brasil (São Paulo)', 'Masjid Omar Ibn Al-Khattab (Foz do Iguaçu)', 'Masjid Mesquita da Luz (Rio de Janeiro)'],
                    'timeline' => [
                        ['year' => '1835 M', 'event' => 'Pemberontakan Malê di Salvador da Bahia oleh budak Muslim Afrika terpelajar.'],
                        ['year' => '1929 M', 'event' => 'Pendirian Masyarakat Muslim São Paulo & rintisan Mesquita Brasil.'],
                        ['year' => '1983 M', 'event' => 'Pembangunan Masjid Omar Ibn Al-Khattab di Foz do Iguaçu.'],
                        ['year' => 'Abad 21', 'event' => 'Pertumbuhan masjid dan Muslim lokal berbahasa Portugis di seluruh Brasil.']
                    ]
                ],
                [
                    'id' => 'argentina',
                    'name' => 'Argentina',
                    'continent' => 'amerika-selatan',
                    'continent_name' => 'Amerika Selatan',
                    'capital' => 'Buenos Aires',
                    'lat' => -34.6037,
                    'lng' => -58.3816,
                    'flag' => '🇦🇷',
                    'entry_era' => 'Akhir Abad ke-19 M',
                    'entry_year' => 1890,
                    'muslim_pop' => '± 400–800 Ribu',
                    'muslim_pct' => '± 1–1,5%',
                    'tagline' => 'Pemilik Pusat Kebudayaan Islam Terbesar di Amerika Selatan',
                    'summary' => 'Islam masuk ke Argentina melalui gelombang imigrasi Arab sejak akhir abad ke-19 yang terintegrasi kuat dalam masyarakat Argentina, hingga berdirinya Pusat Kebudayaan Islam Raja Fahd di jantung Buenos Aires.',
                    'phases' => [
                        'masuk' => 'Gelombang awal umat Muslim tiba di Argentina pada akhir abad ke-19 (sekitar 1870–1914) yang mayoritas berasal dari wilayah Suriah dan Lebanon era Utsmaniyah. Karena membawa paspor Utsmaniyah, mereka kerap dijuluki masyarakat setempat sebagai "Los Turcos".',
                        'perkembangan' => 'Pada abad ke-20, komunitas Muslim mendirikan berbagai organisasi sosial dan masjid di Buenos Aires, Córdoba, Mendoza, dan Tucumán, termasuk Masjid Al-Ahmad di Buenos Aires (1985). Umat Islam terintegrasi baik di bidang perdagangan, politik, hingga budaya nasional Argentina.',
                        'sekarang' => 'Argentina menjadi salah satu negara dengan populasi Muslim terbesar di Amerika Latin. Pada tahun 2000, Pusat Kebudayaan Islam Raja Fahd (Centro Cultural Islámico Rey Fahd) diresmikan di kawasan Palermo, Buenos Aires, menjadi masjid dan pusat pendidikan Islam terbesar di Amerika Selatan lengkap dengan sekolah dan taman budaya.'
                    ],
                    'figures' => ['Komunitas Perintis Arab-Argentina', 'Syekh Abdel Nabi El Hefnawi'],
                    'landmarks' => ['Centro Cultural Islámico Rey Fahd (Buenos Aires)', 'Masjid Al-Ahmad (Buenos Aires)', 'Masjid At-Tauhid'],
                    'timeline' => [
                        ['year' => '1880–1914 M', 'event' => 'Gelombang imigrasi awal warga Arab Muslim dari Syam ke Argentina.'],
                        ['year' => '1985 M', 'event' => 'Peresmian Masjid Al-Ahmad sebagai salah satu masjid bersejarah di Buenos Aires.'],
                        ['year' => '2000 M', 'event' => 'Dibukanya Centro Cultural Islámico Rey Fahd, kompleks Islam terbesar di Amerika Selatan.'],
                        ['year' => 'Abad 21', 'event' => 'Integrasi aktif komunitas Muslim dalam dialog antaragama dan budaya Argentina.']
                    ]
                ],
                [
                    'id' => 'suriname',
                    'name' => 'Suriname',
                    'continent' => 'amerika-selatan',
                    'continent_name' => 'Amerika Selatan',
                    'capital' => 'Paramaribo',
                    'lat' => 5.8520,
                    'lng' => -55.2038,
                    'flag' => '🇸🇷',
                    'entry_era' => 'Akhir Abad ke-19 M (1873 & 1890 M)',
                    'entry_year' => 1890,
                    'muslim_pop' => '± 85 Ribu',
                    'muslim_pct' => '± 14%',
                    'tagline' => 'Persentase Muslim Tertinggi di Benua Amerika dengan Akar Budaya Jawa',
                    'summary' => 'Suriname memiliki persentase umat Islam terbesar di seluruh Benua Amerika berkat kehadiran pekerja Muslim asal India (Hindustani) dan Pulau Jawa yang dibawa ke Suriname sejak abad ke-19.',
                    'phases' => [
                        'masuk' => 'Islam masuk secara signifikan ke Suriname pada akhir abad ke-19 melalui kedatangan pekerja kontrak asal India sejak 1873 dan disusul kedatangan gelombang pertama pekerja kontrak asal Jawa oleh pemerintah kolonial Belanda pada tahun 1890. Para pendatang Jawa ini membawa tradisi keislaman Nusantara yang kental.',
                        'perkembangan' => 'Pada awal hingga pertengahan abad ke-20, komunitas Muslim Hindustani dan Jawa mendirikan berbagai organisasi keagamaan, madrasah, dan masjid di Paramaribo serta daerah pedesaan Commewijne. Masjid Keizerstraat di Paramaribo dibangun berdampingan langsung dengan Sinagoga Neveh Shalom sebagai simbol toleransi tinggi.',
                        'sekarang' => 'Saat ini sekitar 14% penduduk Suriname beragama Islam—proporsi tertinggi di Benua Amerika—dengan hari raya Idul Fitri ditetapkan sebagai hari libur nasional. Komunitas Muslim keturunan Jawa di Suriname masih mempertahankan bahasa Jawa, kuliner Nusantara, serta hubungan kebudayaan yang erat dengan Indonesia.'
                    ],
                    'figures' => ['Komunitas Perintis Muslim Jawa Suriname', 'Maulana Ameer Ali'],
                    'landmarks' => ['Masjid Keizerstraat (Paramaribo)', 'Masjid Nabawi Tamanredjo', 'Masjid Baitul Mukarram'],
                    'timeline' => [
                        ['year' => '1873 M', 'event' => 'Kedatangan pekerja kontrak Hindustani termasuk umat Muslim asal India.'],
                        ['year' => '1890 M', 'event' => 'Gelombang pertama imigran Muslim asal Jawa tiba di pelabuhan Paramaribo.'],
                        ['year' => '1932–1984 M', 'event' => 'Pembangunan Masjid Keizerstraat yang berdampingan damai dengan rumah ibadah lain.'],
                        ['year' => 'Abad 21', 'event' => 'Idul Fitri menjadi hari libur nasional dan warisan Islam-Jawa tetap lestari.']
                    ]
                ]
            ]
        ],

        'australia-oseania' => [
            'id' => 'australia-oseania',
            'name' => 'Australia & Oseania',
            'subtitle' => 'Jejak Pelaut Makassar, Penunggang Unta Afghan, hingga Kepulauan Pasifik',
            'color' => '#2dd4bf',
            'accent' => 'rgba(45, 212, 191, 0.22)',
            'center' => ['lat' => -24.0, 'lng' => 145.0],
            'description' => 'Sejarah Islam di Australia dan Oseania menyimpan hubungan maritim berabad-abad antara pelaut Muslim Makassar dan penduduk Aborigin Australia, kisah para penunggang unta Afghan di pedalaman benua, hingga komunitas Pasifik yang harmonis.',
            'countries' => [
                [
                    'id' => 'australia',
                    'name' => 'Australia',
                    'continent' => 'australia-oseania',
                    'continent_name' => 'Australia & Oseania',
                    'capital' => 'Canberra (Pusat Sejarah: Adelaide, Perth & Sydney)',
                    'lat' => -34.9285,
                    'lng' => 138.6007,
                    'flag' => '🇦🇺',
                    'entry_era' => 'Abad ke-18 M (Pelaut Makassar) & 1860-an',
                    'entry_year' => 1750,
                    'muslim_pop' => '± 813 Ribu',
                    'muslim_pct' => '3,2%',
                    'tagline' => 'Dari Nelayan Teripang Makassar hingga Masjid Tertua di Adelaide',
                    'summary' => 'Islam telah bersentuhan dengan pesisir utara Australia sejak abad ke-18 melalui pelaut Muslim Makassar, lalu mengakar kuat di pedalaman melalui para penunggang unta "Afghan" pada abad ke-19 hingga menjadi komunitas multikultural modern.',
                    'phases' => [
                        'masuk' => 'Jauh sebelum kedatangan pemukim Eropa, para nelayan Muslim asal Makassar (Sulawesi Selatan) rutin berlayar ke Arnhem Land (Marege\') di Australia Utara sejak sekitar awal 1700-an untuk mencari teripang. Mereka menjalin hubungan dagang dan budaya yang damai dengan suku Aborigin Yolngu, bahkan meninggalkan jejak kosakata Arab-Makassar dalam lagu dan upacara lokal.',
                        'perkembangan' => 'Pada dekade 1860-an, ribuan penunggang unta Muslim ("Afghan Cameleers" dari Afghanistan, India Utara, dan Balochistan) didatangkan untuk membuka jalur transportasi melintasi gurun pedalaman Australia—jalur kereta terkenal "The Ghan" dinamai untuk menghormati jasa mereka. Mereka membangun masjid pertama Australia di Marree (1861) dan Masjid Pusat Adelaide (1888) yang masih berdiri hingga kini.',
                        'sekarang' => 'Kini umat Islam di Australia berjumlah lebih dari 800 ribu jiwa berasal dari lebih 180 latar belakang etnis (Lebanon, Turki, Indonesia, Pakistan, Bosnia, hingga warga lokal Australia). Masjid Aubrun Gallipoli dan Masjid Lakemba di Sydney serta sekolah-sekolah Islam menjadi pusat aktivitas sosial, pendidikan, dan kontribusi warga Muslim Australia.'
                    ],
                    'figures' => ['Pelaut Muslim Makassar (Marege\')', 'Dost Mahomet & Abdul Wade (Cameleers)', 'Imam Ibrahim Dellal'],
                    'landmarks' => ['Central Adelaide Mosque (1888)', 'Masjid Aubrun Gallipoli (Sydney)', 'Masjid Perth (1905)'],
                    'timeline' => [
                        ['year' => '±1720–1750 M', 'event' => 'Pelaut Muslim Makassar berinteraksi damai dengan suku Aborigin di Australia Utara.'],
                        ['year' => '1860-an M', 'event' => 'Kedatangan penunggang unta Muslim yang merintis jalur pedalaman Australia.'],
                        ['year' => '1888 M', 'event' => 'Pembangunan Central Adelaide Mosque sebagai masjid permanen tertua di Australia.'],
                        ['year' => 'Abad 21', 'event' => 'Lebih dari 813 ribu Muslim berkontribusi aktif dalam masyarakat multikultural Australia.']
                    ]
                ],
                [
                    'id' => 'selandia-baru',
                    'name' => 'Selandia Baru',
                    'continent' => 'australia-oseania',
                    'continent_name' => 'Australia & Oseania',
                    'capital' => 'Wellington (Pusat Awal: Otago & Auckland)',
                    'lat' => -36.8509,
                    'lng' => 174.7645,
                    'flag' => '🇳🇿',
                    'entry_era' => 'Abad ke-19 M (1874 M)',
                    'entry_year' => 1874,
                    'muslim_pop' => '± 75 Ribu',
                    'muslim_pct' => '1,5%',
                    'tagline' => 'Dari Penambang Emas Otago hingga Persatuan Komunitas Multikultural Pasifik',
                    'summary' => 'Sejarah Islam di Selandia Baru dimulai dari imigran penambang dan pedagang abad ke-19, berdirinya asosiasi Muslim pertama pada 1950, hingga menjadi komunitas yang diakui secara luas akan keteguhan dan persaudaraannya.',
                    'phases' => [
                        'masuk' => 'Catatan resmi paling awal keberadaan Muslim di Selandia Baru muncul dalam sensus tahun 1874 yang mencatat para penambang emas Muslim asal Tiongkok (etnis Hui) di wilayah Dunstan, Otago. Pada awal abad ke-20, keluarga pedagang Muslim dari India Gujarat (seperti keluarga Bhikoo) juga mulai menetap di Auckland dan Wellington.',
                        'perkembangan' => 'Pada tahun 1950, organisasi Muslim pertama—New Zealand Muslim Association (NZMA)—didirikan di Auckland setelah kedatangan pengungsi Muslim Eropa Timur. Masjid pertama di Selandia Baru, Masjid Ponsonby di Auckland, mulai dirintis pada akhir dekade 1970-an, disusul berdirinya Federasi Asosiasi Islam Selandia Baru (FIANZ) pada 1979.',
                        'sekarang' => 'Umat Islam di Selandia Baru kini terdiri dari beragam etnis termasuk Asia, Timur Tengah, Fiji-India, Somalia, hingga penduduk asli Māori yang memeluk Islam. Pascaperistiwa Christchurch 2019, solidaritas nasional antara pemerintah, rakyat Selandia Baru, dan umat Islam semakin mempererat keharmonisan dan kesadaran akan kebebasan beragama.'
                    ],
                    'figures' => ['Mazhar Krasniqi (Pendiri FIANZ)', 'Keluarga Perintis Bhikoo', 'Imam Haji Abdul Rahim Rasheed'],
                    'landmarks' => ['Masjid Al-Masjid Al-Jami (Ponsonby, Auckland)', 'Masjid Kilbirnie (Wellington)', 'Masjid Al Noor (Christchurch)'],
                    'timeline' => [
                        ['year' => '1874 M', 'event' => 'Sensus mencatat Muslim pertama (penambang asal Tiongkok) di wilayah Otago.'],
                        ['year' => '1950 M', 'event' => 'Pendirian New Zealand Muslim Association (NZMA) di Auckland.'],
                        ['year' => '1979 M', 'event' => 'Berdirinya FIANZ dan pembangunan Masjid Ponsonby di Auckland.'],
                        ['year' => '2019–Kini', 'event' => 'Solidaritas nasional & tumbuhnya komunitas Muslim beragam termasuk suku Māori.']
                    ]
                ],
                [
                    'id' => 'fiji',
                    'name' => 'Fiji',
                    'continent' => 'australia-oseania',
                    'continent_name' => 'Australia & Oseania',
                    'capital' => 'Suva',
                    'lat' => -18.1416,
                    'lng' => 178.4419,
                    'flag' => '🇫🇯',
                    'entry_era' => 'Abad ke-19 M (1879 M)',
                    'entry_year' => 1879,
                    'muslim_pop' => '± 58 Ribu',
                    'muslim_pct' => '6,3%',
                    'tagline' => 'Jejak Pekerja Kapal Leonidas 1879 & Liga Muslim Kepulauan Pasifik',
                    'summary' => 'Fiji menjadi pusat komunitas Islam tertua dan terbesar di kawasan kepulauan Pasifik Selatan sejak kedatangan buruh kontrak India Muslim pada tahun 1879.',
                    'phases' => [
                        'masuk' => 'Islam tiba di Fiji pada 14 Mei 1879 bersama kapal Leonidas yang membawa kelompok pertama pekerja kontrak (Girmitiyas) dari India oleh pemerintah kolonial Inggris. Sekitar 13% penumpang kapal tersebut beragama Islam yang segera menjaga tradisi shalat berjamaah dan pengajian di wilayah perkebunan.',
                        'perkembangan' => 'Setelah masa kontrak berakhir pada awal abad ke-20, komunitas Muslim Fiji membangun pemukiman tetap, sekolah, dan masjid di Suva, Lautoka, Ba, serta Nadi. Pada tahun 1926 berdirilah Fiji Muslim League (FML) yang mengelola puluhan sekolah dasar-menengah dan membina persatuan umat Islam di kepulauan Pasifik.',
                        'sekarang' => 'Sekitar 6,3% penduduk Fiji beragama Islam, dengan hari lahir Nabi Muhammad SAW (Maulid Nabi) diakui sebagai salah satu hari libur nasional. Fiji juga memiliki masjid megah seperti Masjid Toorak di Suva dan Jama Masjid Lautoka serta menjalin hubungan dakwah dan pendidikan dengan komunitas Muslim Australia dan Selandia Baru.'
                    ],
                    'figures' => ['Para Perintis Girmitiyas Kapal Leonidas', 'Murtaza Khan', 'Para Pendiri Fiji Muslim League (1926)'],
                    'landmarks' => ['Masjid Toorak (Suva)', 'Jama Masjid Lautoka', 'Masjid Nadi'],
                    'timeline' => [
                        ['year' => '1879 M', 'event' => 'Kapal Leonidas tiba di Fiji membawa pekerja kontrak Muslim pertama dari India.'],
                        ['year' => '1926 M', 'event' => 'Berdirinya Fiji Muslim League (FML) untuk pendidikan dan pembinaan umat.'],
                        ['year' => '1970 M', 'event' => 'Kemerdekaan Fiji dan pengakuan Maulid Nabi sebagai hari libur nasional.'],
                        ['year' => 'Abad 21', 'event' => 'Fiji menjadi pusat komunitas Muslim terkemuka di wilayah Kepulauan Pasifik.']
                    ]
                ]
            ]
        ]
    ];
}

function getAllCountriesFlat(): array
{
    $flat = [];
    foreach (getWorldIslamData() as $continent) {
        foreach ($continent['countries'] as $country) {
            $country['continent_color'] = $continent['color'];
            $flat[$country['id']] = $country;
        }
    }
    return $flat;
}

function getCountryData(string $countryId): array
{
    $all = getAllCountriesFlat();
    if (isset($all[$countryId])) {
        return $all[$countryId];
    }
    // Default negara pertama: Arab Saudi
    return reset($all);
}

function getChronologicalCountries(): array
{
    $countries = array_values(getAllCountriesFlat());
    usort($countries, static fn(array $a, array $b): int => $a['entry_year'] <=> $b['entry_year']);
    return $countries;
}
