<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Bilingual Content Pairs (Indonesian <-> English) for Database Records
    |--------------------------------------------------------------------------
    |
    | Used by the frontend i18n engine to translate seeded profile, services,
    | experiences, projects, milestones, education, and testimonials without
    | overwriting custom values managed in the Admin Dashboard.
    |
    */
    'pairs' => [
        // Profile Status & Location
        [
            'id' => 'Tersedia untuk Proyek Baru',
            'en' => 'Available for Projects',
        ],
        [
            'id' => 'Tersedia Sekarang',
            'en' => 'Available Now',
        ],
        [
            'id' => 'Sedang Sibuk',
            'en' => 'Busy',
        ],
        [
            'id' => 'Tidak Tersedia',
            'en' => 'Not Available',
        ],
        [
            'id' => 'Berdomisili di Depok & Bogor, ID',
            'en' => 'Based in Depok & Bogor, ID',
        ],
        [
            'id' => 'Web Developer & Digital Creative',
            'en' => 'Web Developer & Digital Creative',
        ],
        [
            'id' => 'Praktisi teknologi dan digital dengan pengalaman 3 tahun di bidang Web Developer dan Digital Creative, serta terbiasa mengeksekusi proyek dari hulu ke hilir. Membangun aplikasi web berkinerja tinggi, sistem SaaS kustom, sistem manajemen terintegrasi, dan landing page berkonversi tinggi.',
            'en' => 'Technology and digital practitioner with 3 years of hands-on experience in Web Development and Digital Creative, accustomed to executing projects end-to-end. Building high-performance web applications, custom SaaS systems, integrated management platforms, and high-converting landing pages.',
        ],
        [
            'id' => 'Praktisi teknologi dan digital dengan pengalaman 3 tahun di bidang <span class="text-bold">Web Developer</span> dan <span class="text-highlight">Digital Creative</span>, serta terbiasa mengeksekusi proyek dari hulu ke hilir. Saya adalah sosok yang punya rasa ingin tahu tinggi, mudah beradaptasi di berbagai situasi, dan memiliki semangat belajar yang besar. Sangat terbuka untuk berkontribusi di bidang apa pun serta selalu antusias mengeksplorasi hal-hal baru untuk memberikan solusi terbaik yang efisien dan solutif.',
            'en' => 'Technology and digital practitioner with 3 years of experience in <span class="text-bold">Web Development</span> and <span class="text-highlight">Digital Creative</span>, accustomed to executing projects end-to-end. Driven by high curiosity, strong adaptability across diverse situations, and a passion for continuous learning to deliver efficient and impactful solutions.',
        ],
        [
            'id' => 'Digital Creative & Desain UI/UX',
            'en' => 'Digital Creative & UI/UX',
        ],

        // Services
        [
            'id' => 'Membangun aplikasi web modern, ekosistem Software-as-a-Service (SaaS) multi-tenant, custom management system, serta Progressive Web Apps (PWA) dengan arsitektur Laravel, React, Node.js, dan database yang andal.',
            'en' => 'Building modern web applications, multi-tenant Software-as-a-Service (SaaS) ecosystems, custom management systems, and Progressive Web Apps (PWA) powered by Laravel, React, Node.js, and reliable database architectures.',
        ],
        [
            'id' => 'Merancang antarmuka web dan prototipe interaktif berbasis Figma serta membangun landing page berkonversi tinggi (lead conversion) yang responsif, ramah SEO, dan optimal di Google Core Web Vitals.',
            'en' => 'Designing intuitive web interfaces and interactive Figma prototypes alongside high-converting landing pages optimized for responsiveness, SEO, and Google Core Web Vitals.',
        ],
        [
            'id' => 'Memproduksi aset visual kreatif untuk branding dan media sosial—mulai dari desain grafis kampanye promosi, poster produk, video editing (reels & highlight), hingga pengelolaan serta optimasi Digital Ads.',
            'en' => 'Producing creative visual assets for branding and social media—from promotional graphic design and product posters to reels & highlight video editing and Digital Ads campaign optimization.',
        ],
        [
            'id' => 'Mengelola proyek klien secara end-to-end—mulai dari penggalian kebutuhan (requirement discovery), penyelarasan brief lintas tim kreatif & teknis, kontrol jadwal milestone, hingga QA testing dan serah terima produksi.',
            'en' => 'Coordinating client projects end-to-end—from requirement discovery and cross-functional creative-technical brief alignment to milestone timeline tracking, QA testing, and production handover.',
        ],
        [
            'id' => 'Membangun aplikasi web berperforma tinggi dan terukur menggunakan ekosistem PHP, Laravel, JavaScript, React.js, Node.js, dan Tailwind CSS dengan arsitektur bersih dan responsif.',
            'en' => 'Building high-performance, scalable web applications powered by PHP, Laravel, JavaScript, React.js, Node.js, and Tailwind CSS with clean, responsive architecture.',
        ],
        [
            'id' => 'Merancang arsitektur Software-as-a-Service multi-tenant, kontrol akses berbasis peran (RBAC), validasi geofencing GPS real-time, dan automasi reporting PDF.',
            'en' => 'Architecting multi-tenant Software-as-a-Service platforms, role-based access control (RBAC), real-time GPS geofencing validation, and automated PDF reporting.',
        ],
        [
            'id' => 'Mengembangkan Progressive Web Apps (PWA) offline-first dengan sinkronisasi background, desain skema basis data relasional & non-relasional (MySQL, MongoDB), dan deployment server.',
            'en' => 'Engineering offline-first Progressive Web Apps (PWA) with background sync, relational & NoSQL database schemas (MySQL, MongoDB), and server deployment.',
        ],
        [
            'id' => 'Merancang antarmuka web intuitif berbasis Figma, landing page berkonversi tinggi, pengoptimalan kecepatan Google Core Web Vitals, dan integrasi aset kreatif.',
            'en' => 'Designing intuitive Figma interfaces, high-converting landing pages, Google Core Web Vitals speed optimization, and integrated creative assets.',
        ],

        // Work Process
        [
            'id' => 'Mengeksplorasi kebutuhan bisnis, alur kerja operasional, batasan sistem, dan struktur data untuk memastikan fondasi teknis yang tepat sasaran.',
            'en' => 'Exploring business goals, operational workflows, system constraints, and data structures to establish an accurate technical foundation.',
        ],
        [
            'id' => 'Merancang arsitektur basis data, pemetaan endpoint API modular, serta wireframe UI/UX Figma untuk roadmap pengembangan yang terarah.',
            'en' => 'Designing database schemas, modular API endpoint mappings, and Figma UI/UX wireframes for a well-structured engineering roadmap.',
        ],
        [
            'id' => 'Menulis kode bersih dan terstruktur dengan standar tinggi, mengintegrasikan backend bisnis logika, tampilan responsif, dan pengamanan sistem.',
            'en' => 'Writing clean, well-structured production code, integrating backend business logic, responsive interfaces, and end-to-end system security.',
        ],
        [
            'id' => 'Menguji menyeluruh setiap skenario alur kerja, mendistribusikan ke server produksi, dan memastikan pemeliharaan performa sistem berkelanjutan.',
            'en' => 'Testing every workflow scenario thoroughly, deploying smoothly to production servers, and maintaining continuous system performance.',
        ],

        // Experiences (Roles, Dates, Descriptions, Badges)
        [
            'id' => 'Web Developer & Desain Grafis (Remote)',
            'en' => 'Web Developer & Graphic Designer (Remote)',
        ],
        [
            'id' => 'Okt 2025 – Nov 2026',
            'en' => 'Oct 2025 – Nov 2026',
        ],
        [
            'id' => 'Nov 2024 – Mei 2026',
            'en' => 'Nov 2024 – May 2026',
        ],
        [
            'id' => 'Okt 2024 – Nov 2025',
            'en' => 'Oct 2024 – Nov 2025',
        ],
        [
            'id' => 'Sep 2022 – Okt 2024',
            'en' => 'Sep 2022 – Oct 2024',
        ],
        [
            'id' => '2024 – Sekarang',
            'en' => '2024 – Present',
        ],
        [
            'id' => "• Merancang dan mengembangkan landing page yang responsif dan berkinerja tinggi untuk mendukung berbagai kampanye pemasaran klien.\n• Membangun sistem manajemen kustom (custom management system) yang disesuaikan dengan alur kerja spesifik dan kebutuhan operasional bisnis klien.\n\nDampak: Memaksimalkan konversi prospek (lead conversion) klien melalui optimalisasi antarmuka web yang intuitif, serta meningkatkan efisiensi operasional bisnis klien berkat digitalisasi sistem yang terintegrasi.",
            'en' => "• Designed and developed responsive, high-performance landing pages to support diverse client marketing campaigns.\n• Built tailored custom management systems aligned with clients' specific workflows and operational business needs.\n\nImpact: Maximized client lead conversion through intuitive web interface optimization and improved operational efficiency via integrated digital workflows.",
        ],
        [
            'id' => "• Membangun dan mengembangkan ekosistem Software-as-a-Service (SaaS) serta solusi digital terintegrasi, termasuk perancangan Digital Progress Management System kustom dengan fitur geofencing, dukungan PWA, dan automasi laporan PDF.\n• Mengelola ekosistem media sosial perusahaan secara end-to-end, mulai dari perancangan visual (desain grafis), video editing untuk publikasi konten rutin, hingga eksekusi dan optimasi kampanye periklanan digital (Digital Ads).\n\nDampak: Meningkatkan efisiensi dan transparansi operasional klien melalui sistem terintegrasi, serta memaksimalkan konversi dan lead generation dari kampanye pemasaran digital.",
            'en' => "• Built and scaled a Software-as-a-Service (SaaS) ecosystem and integrated digital solutions, including a custom Digital Progress Management System with geofencing, PWA offline support, and automated PDF reporting.\n• Managed the company's end-to-end social media ecosystem—from graphic design and video editing for regular publications to executing and optimizing Digital Ads campaigns.\n\nImpact: Increased client operational efficiency and transparency via unified systems while maximizing conversion and lead generation from digital campaigns.",
        ],
        [
            'id' => "• Merancang, mengembangkan, dan mengelola Aplikasi Sistem Manajemen Tahfidz untuk digitalisasi pencatatan hafalan santri, pemantauan absensi, dan pelaporan akademik.\n• Memelihara dan mengoptimalkan kinerja website profil pesantren sebagai pusat informasi utama Penerimaan Peserta Didik Baru (PPDB).\n• Mendesain, mengedit, dan mengintegrasikan konten visual publikasi ke ekosistem digital pesantren, sekaligus mengelola periklanan digital (Ads).\n\nDampak: Mengubah administrasi hafalan menjadi sistematis dan aman dari kehilangan data, menjamin kelancaran sistem pendaftaran santri baru, serta memperluas brand awareness pesantren secara signifikan di media sosial.",
            'en' => "• Designed, developed, and maintained the Tahfidz Management System to digitize student memorization tracking, attendance monitoring, and academic reporting.\n• Maintained and optimized the institution's profile website as the central portal for New Student Admissions (PPDB).\n• Designed, edited, and integrated visual publication assets into the digital ecosystem while managing digital advertising (Ads).\n\nImpact: Transformed memorization administration into a systematic, loss-proof workflow, ensured smooth admissions operations, and significantly expanded social media brand awareness.",
        ],
        [
            'id' => "• Membangun dan mengembangkan Aplikasi Sistem Manajemen Travel Umrah secara end-to-end yang mencakup pengelolaan data jamaah, manifest keberangkatan, inventori perlengkapan, dan pelacakan status pembayaran.\n• Mengelola infrastruktur server dan performa website perusahaan, serta mengintegrasikan aset visual promosi ke dalam platform web.\n• Melakukan pembaruan sistem informasi paket wisata dan umrah secara berkala.\n• Menjalankan kampanye media sosial secara end-to-end (desain, distribusi konten, pemasangan iklan).\n\nDampak: Mempercepat operasional dan meminimalisir human error dalam pendataan jamaah, memberikan pengalaman reservasi online yang cepat dan aman, serta memperluas jangkauan pasar untuk layanan paket tour.",
            'en' => "• Built and developed an end-to-end Umrah Travel Management System covering pilgrim records, departure manifests, equipment inventory, and payment tracking.\n• Managed server infrastructure and website performance while integrating promotional visual assets into the web platform.\n• Regularly updated tour and Umrah package information systems.\n• Executed end-to-end social media campaigns including graphic design, content distribution, and ad placements.\n\nImpact: Accelerated daily operations and eliminated human error in pilgrim data entry, delivered fast and secure online reservations, and broadened tour package market reach.",
        ],
        [
            'id' => 'Automasi Laporan PDF',
            'en' => 'Automated PDF Reports',
        ],
        [
            'id' => 'Sistem Manajemen Tahfidz',
            'en' => 'Tahfidz Management System',
        ],
        [
            'id' => 'Website PPDB',
            'en' => 'Admissions Portal (PPDB)',
        ],
        [
            'id' => 'Pelaporan Akademik',
            'en' => 'Academic Reporting',
        ],
        [
            'id' => 'Keamanan Basis Data',
            'en' => 'Database Security',
        ],
        [
            'id' => 'Sistem Travel Umrah',
            'en' => 'Umrah Travel System',
        ],
        [
            'id' => 'Manifest Keberangkatan',
            'en' => 'Departure Manifests',
        ],
        [
            'id' => 'Inventori Jamaah',
            'en' => 'Pilgrim Inventory',
        ],
        [
            'id' => 'Infrastruktur Server',
            'en' => 'Server Infrastructure',
        ],
        [
            'id' => 'Reservasi Online',
            'en' => 'Online Booking',
        ],

        // Projects & Modal Details
        [
            'id' => 'Ekosistem Software-as-a-Service (SaaS) dan sistem manajemen kemajuan proyek digital terintegrasi. Dilengkapi dengan validasi radius geofencing polygon GPS presisi tinggi untuk presensi lapangan, dukungan Progressive Web App (PWA) offline-first dengan sinkronisasi otomatis, kontrol akses multi-role (RBAC), serta automasi pembuatan laporan harian dalam format PDF.',
            'en' => 'An integrated multi-tenant Software-as-a-Service (SaaS) ecosystem and digital project progress platform. Built with high-precision GPS polygon geofencing attendance validation, offline-first Progressive Web App (PWA) background sync, multi-role access control (RBAC), and automated daily executive PDF report generation.',
        ],
        [
            'id' => 'Validasi radius geofencing GPS real-time untuk pemantauan presensi dan progres tugas lapangan',
            'en' => 'Real-time GPS geofencing radius validation for field task attendance and progress tracking',
        ],
        [
            'id' => 'Progressive Web App (PWA) offline-first dengan sinkronisasi background otomatis',
            'en' => 'Offline-first Progressive Web App (PWA) with automatic background synchronization',
        ],
        [
            'id' => 'Automasi pembuatan laporan eksekutif PDF & dashboard visual analitik',
            'en' => 'Automated executive PDF report generator and visual analytics dashboard',
        ],
        [
            'id' => 'Arsitektur multi-tenant terisolasi dengan hak akses dinamis per perusahaan',
            'en' => 'Isolated multi-tenant architecture with dynamic per-company permissions',
        ],
        [
            'id' => 'Pengembangan sistem manajemen kustom (custom management system) yang disesuaikan secara presisi dengan alur kerja spesifik dan kebutuhan operasional bisnis klien, serta perancangan landing page responsif berkinerja tinggi untuk kampanye pemasaran terpadu.',
            'en' => 'Tailored custom management systems precisely engineered around clients\' operational workflows alongside responsive, high-performing landing pages built for integrated marketing campaigns.',
        ],
        [
            'id' => 'Membangun custom management system yang merampingkan operasional bisnis klien dari hulu ke hilir',
            'en' => 'Built custom management systems streamlining client operations end-to-end',
        ],
        [
            'id' => 'Optimalisasi antarmuka web yang intuitif untuk memaksimalkan konversi prospek (lead conversion)',
            'en' => 'Optimized intuitive web interfaces to maximize client lead conversion',
        ],
        [
            'id' => 'Landing page responsif berkecepatan tinggi dengan integrasi form prospek dinamis',
            'en' => 'High-speed responsive landing pages with dynamic lead capture integration',
        ],
        [
            'id' => 'Efisiensi operasional klien meningkat signifikan berkat digitalisasi sistem yang terintegrasi',
            'en' => 'Significantly improved client operational efficiency via integrated system digitization',
        ],
        [
            'id' => 'Aplikasi Sistem Manajemen Tahfidz & Portal PPDB',
            'en' => 'Tahfidz Management System & Student Admissions Portal (PPDB)',
        ],
        [
            'id' => 'Sistem Akademik & PPDB',
            'en' => 'Academic & Admissions System',
        ],
        [
            'id' => 'Aplikasi Sistem Manajemen Tahfidz untuk digitalisasi pencatatan hafalan santri, pemantauan absensi terpadu, dan pelaporan akademik periodik bagi wali santri. Sekaligus pemeliharaan website profil pesantren sebagai pusat informasi utama Penerimaan Peserta Didik Baru (PPDB) yang terintegrasi dengan kampanye digital ads.',
            'en' => 'A dedicated Tahfidz Management System digitizing Quran memorization tracking, unified attendance monitoring, and periodic academic reports for parents—paired with the official admissions portal (PPDB) integrated with digital ad campaigns.',
        ],
        [
            'id' => 'Mengubah administrasi hafalan menjadi sistematis dan aman dari resiko kehilangan data fisik',
            'en' => 'Transformed memorization records into a structured system safe from physical data loss',
        ],
        [
            'id' => 'Pencatatan hafalan granular per Juz, Surah, dan Ayat dengan laporan perkembangan real-time',
            'en' => 'Granular memorization tracking by Juz, Surah, and Verse with real-time progress reporting',
        ],
        [
            'id' => 'Menjamin kelancaran dan kestabilan sistem pendaftaran santri baru (PPDB)',
            'en' => 'Ensured smooth, reliable New Student Admissions (PPDB) registration operations',
        ],
        [
            'id' => 'Perluasan brand awareness pesantren secara signifikan melalui integrasi multimedia dan iklan digital',
            'en' => 'Expanded institutional brand awareness through integrated multimedia and digital advertising',
        ],
        [
            'id' => 'Aplikasi Sistem Manajemen Travel Umrah End-to-End',
            'en' => 'End-to-End Umrah Travel ERP & Management System',
        ],
        [
            'id' => 'Aplikasi sistem manajemen travel umrah komprehensif end-to-end yang mencakup pengelolaan basis data jamaah terpusat, pembuatan manifest keberangkatan otomatis, manajemen inventori perlengkapan, pelacakan status pembayaran, dan sistem informasi paket wisata terintegrasi.',
            'en' => 'A comprehensive end-to-end Umrah travel ERP covering centralized pilgrim records, automated departure manifests, equipment logistics inventory, payment status tracking, and a dynamic tour package portal.',
        ],
        [
            'id' => 'Mempercepat operasional dan meminimalisir human error dalam pendataan ratusan jamaah',
            'en' => 'Accelerated operations and minimized human error across hundreds of pilgrim records',
        ],
        [
            'id' => 'Automasi pembuatan manifest penerbangan, akomodasi hotel, dan logistik perlengkapan umrah',
            'en' => 'Automated flight manifests, hotel room allocations, and Umrah gear logistics',
        ],
        [
            'id' => 'Pelacakan status pembayaran dan penerbitan bukti reservasi online yang cepat dan aman',
            'en' => 'Real-time payment tracking and instant, secure online booking confirmation',
        ],
        [
            'id' => 'Pengelolaan infrastruktur server dan performa website untuk stabilitas saat traffic tinggi',
            'en' => 'Server infrastructure and website tuning ensuring stability under peak traffic',
        ],
        [
            'id' => 'Suite arsitektur landing page dan portal profil perusahaan dengan skor Core Web Vitals 98+, fokus pada kecepatan load sub-detik, hierarki visual berbasis konversi psikologis, dan integrasi WhatsApp API direct form.',
            'en' => 'A suite of high-converting landing page and corporate profile architectures scoring 98+ on Core Web Vitals, focused on sub-second load speeds, conversion hierarchy, and direct WhatsApp API form routing.',
        ],
        [
            'id' => 'Skor Google Lighthouse 98+ dengan waktu render antarmuka instan',
            'en' => 'Google Lighthouse score 98+ with near-instant first paint rendering',
        ],
        [
            'id' => 'Penempatan elemen UI/UX strategis untuk memaksimalkan lead conversion rate',
            'en' => 'Strategic UI/UX layout structure crafted to maximize lead conversion rates',
        ],
        [
            'id' => 'Optimasi lengkap SEO on-page, open-graph metadata, dan structured JSON-LD',
            'en' => 'Complete on-page SEO, Open Graph metadata, and structured JSON-LD schema',
        ],
        [
            'id' => 'Desain visual terstandarisasi Figma dengan layout responsif lintas monitor',
            'en' => 'Figma-standardized visual systems with responsive layouts across viewports',
        ],

        // Milestones
        [
            'id' => 'Aplikasi Sistem Manajemen Tahfidz & Portal Resmi PPDB',
            'en' => 'Tahfidz Management System & Official Admissions Portal (PPDB)',
        ],

        // Education
        [
            'id' => 'Status: Mahasiswa Aktif Semester 5 (Online). Menjalani perkuliahan sepenuhnya secara online di luar jam kerja. Jadwal studi yang fleksibel ini dipastikan tidak akan mengganggu produktivitas, komitmen, maupun jam operasional profesional perusahaan.',
            'en' => 'Status: Active 5th-Semester Undergraduate (Online). Attending coursework fully online outside working hours, ensuring this flexible study schedule never interferes with full-time productivity, commitment, or company operating hours.',
        ],
        [
            'id' => 'Rekayasa Perangkat Lunak (Software Engineering)',
            'en' => 'Software Engineering (Vocational Major)',
        ],
        [
            'id' => 'Mempelajari fondasi menyeluruh pemrograman perangkat lunak, pengembangan aplikasi web terstruktur, algoritma, basis data relasional, dan metodologi rekayasa sistem.',
            'en' => 'Studied comprehensive foundations in software programming, structured web application development, algorithms, relational databases, and system engineering methodologies.',
        ],

        // Testimonials
        [
            'id' => 'Raihan menunjukkan kedisiplinan arsitektur yang sangat luar biasa saat membangun sistem SaaS progress manajemen kami. Dari validasi geofencing GPS presisi hingga PWA offline-sync dan automasi PDF, setiap modul terkirim tepat waktu dengan keandalan tinggi.',
            'en' => 'Raihan demonstrated exceptional architectural discipline while engineering our SaaS progress management system. From precise GPS geofencing to offline-first PWA sync and automated PDF reporting, every module shipped on schedule with rock-solid reliability.',
        ],
        [
            'id' => 'Kepala Operasional Akademik',
            'en' => 'Head of Academic Operations',
        ],
        [
            'id' => 'Sistem Manajemen Tahfidz dan portal PPDB yang dibangun Mas Raihan sangat membantu digitalisasi pencatatan hafalan santri serta transparansi laporan akademik bagi wali santri. Administrasi jadi rapi dan bebas dari resiko kehilangan data.',
            'en' => 'The Tahfidz Management System and PPDB portal built by Raihan modernized our student memorization tracking and academic transparency for parents. Administration is now cleanly organized and free from data-loss risks.',
        ],
        [
            'id' => 'Direktur Operasional',
            'en' => 'Operations Director',
        ],
        [
            'id' => 'Transformasi sistem manifest keberangkatan dan pelacakan inventori jamaah berjalan sangat lancar. Human error dalam pendataan jamaah berhasil ditekan hingga nol, dan reservasi online jadi sangat cepat dan aman.',
            'en' => 'Transforming our departure manifest and pilgrim inventory workflow went seamlessly. Human error in data entry dropped to zero, and online booking became noticeably faster and more secure.',
        ],
    ],
];
