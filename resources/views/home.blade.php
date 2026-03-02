@extends('layouts.landing')

@section('title', 'FATHUR ROMY NIZAM JAYA GROUP - Jual Beli Besi Tua Terpercaya')

@section('content')
<section id="beranda" class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-950">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <h1 class="mb-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-50 sm:text-4xl lg:text-5xl">
                    Ubah Barang Bekas Menjadi <span class="text-slate-900 dark:text-slate-50">Emas &amp; Berkah</span>
                </h1>
                <p class="mb-6 text-sm leading-relaxed text-slate-600 dark:text-slate-300 sm:text-base">
                    Kami menerima segala jenis logam daur ulang dengan harga tertinggi dan timbangan jujur. Besi tua, tembaga, aluminium, kuningan, hingga barang elektronik rusak Anda bernilai di sini.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="#produk" class="inline-flex items-center rounded-full bg-slate-900 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-700">
                        <x-icons.box class="mr-2 h-4 w-4" />
                        Cek Produk Disini
                    </a>
                    <a href="#kontak" class="inline-flex items-center rounded-full border border-slate-300 px-5 py-2.5 text-xs font-semibold text-slate-800 hover:border-slate-400 hover:text-slate-900 dark:border-slate-500 dark:text-slate-100 dark:hover:border-slate-300 dark:hover:text-white dark:bg-slate-900/40">
                        <x-icons.phone class="mr-2 h-4 w-4" />
                        Hubungi Kami
                    </a>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="relative w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-slate-900/90 shadow-2xl ring-1 ring-slate-900/40 dark:border-slate-700 dark:bg-slate-900/80 dark:ring-slate-700/70">
                    <div class="absolute inset-0 bg-gradient-to-tr from-slate-900 via-slate-900/60 to-emerald-500/40 opacity-80"></div>
                    <div class="relative h-72 bg-cover bg-center mix-blend-overlay" role="img" aria-label="Gudang Besi Tua" style="background-image: url('https://images.unsplash.com/photo-1530982011887-3cc11cc85693?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');"></div>
                    <div class="absolute inset-x-4 bottom-4 space-y-3 rounded-2xl bg-white/95 p-4 text-xs text-slate-800 shadow-xl ring-1 ring-slate-900/5 dark:bg-slate-950/95 dark:text-slate-100 dark:ring-slate-700/60">
                        <div class="flex items-center justify-between gap-2">
                            <div class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200">
                                Layanan Unggulan
                            </div>
                            <div class="text-[10px] font-medium text-slate-500 dark:text-slate-400">
                                Timbangan &amp; pembayaran real-time
                            </div>
                        </div>
                        <div class="h-px w-full bg-gradient-to-r from-emerald-500/70 via-slate-200 to-transparent dark:from-emerald-400 dark:via-slate-700"></div>
                        <div class="space-y-2.5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-200">
                                    <x-icons.check class="h-4 w-4" />
                                </div>
                                <div>
                                    <div class="text-[12px] font-semibold text-slate-900 dark:text-slate-100">Timbangan Digital</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">Akurat, transparan, dan dapat dipantau langsung.</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-50 text-sky-600 dark:bg-sky-900/40 dark:text-sky-200">
                                    <x-icons.whatsapp class="h-4 w-4" />
                                </div>
                                <div>
                                    <div class="text-[12px] font-semibold text-slate-900 dark:text-slate-100">Pembayaran Tunai / Transfer</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">Proses cepat via tunai atau rekening bank.</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-50 text-amber-600 dark:bg-amber-900/40 dark:text-amber-200">
                                    <x-icons.map-pin class="h-4 w-4" />
                                </div>
                                <div>
                                    <div class="text-[12px] font-semibold text-slate-900 dark:text-slate-100">Layanan Jemput Barang</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">Pickup untuk volume tertentu langsung ke lokasi Anda.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="keunggulan" class="bg-white py-16 dark:bg-slate-950">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-600 dark:bg-slate-900 dark:text-slate-300">
                Mengapa Memilih Kami?
            </span>
            <h2 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">
                Kepercayaan Adalah Modal Utama Kami
            </h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                Kami membangun bisnis jangka panjang dengan kejujuran dan pelayanan terbaik untuk setiap pelanggan, baik pengepul besar maupun rumah tangga.
            </p>
        </div>
        <div class="grid gap-8 md:grid-cols-3">
            <div class="text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 shadow-sm">
                    <x-icons.check class="h-7 w-7" />
                </div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Timbangan Jujur &amp; Akurat</h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                    Kami menggunakan timbangan digital terkalibrasi. Anda bisa melihat proses penimbangan secara langsung tanpa ada yang ditutup-tutupi.
                </p>
            </div>
            <div class="text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 shadow-sm">
                    <x-icons.check class="h-7 w-7" />
                </div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Harga Kompetitif</h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                    Kami selalu memperbarui harga mengikuti pasar global harian. Dapatkan penawaran terbaik untuk setiap kilogram barang Anda.
                </p>
            </div>
            <div class="text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 shadow-sm">
                    <x-icons.check class="h-7 w-7" />
                </div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Pelayanan Ramah &amp; Berkah</h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                    Kami melayani dengan senyum dan prinsip syariah. Transaksi jual beli yang sah, tanpa riba, dan saling menguntungkan.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="produk" class="bg-slate-50 py-16 dark:bg-slate-950">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">
                Apa yang Kami Beli?
            </h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                Kami menerima berbagai jenis logam dan barang bekas elektronik.
            </p>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-slate-50 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.magnet class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Besi Tua / Scrap</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Besi padu, besi cor, pipa, plat, sisa proyek, dan konstruksi bangunan.
                    </p>
                </div>
            </div>
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-amber-50 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-500 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.bolt class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Tembaga</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Kabel kupas, kabel bakar, pipa AC, gulungan dinamo, dan tembaga super.
                    </p>
                </div>
            </div>
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-sky-50 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-500 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.box class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Aluminium</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Kaleng minuman, wajan, panci, velg mobil/motor, siku etalase, dan plat.
                    </p>
                </div>
            </div>
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-amber-50 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-600 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.medal class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Kuningan</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Kran air, sparepart mesin, hiasan rumah, dan rongsokan kuningan lainnya.
                    </p>
                </div>
            </div>
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-violet-50 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-violet-600 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.device-tv class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Elektronik Rusak</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        TV, Kulkas, Mesin Cuci, AC bekas, Monitor, CPU Komputer.
                    </p>
                </div>
            </div>
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-rose-50 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.battery class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Aki Bekas</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Aki mobil, aki motor, UPS, dan baterai tower dalam kondisi apapun.
                    </p>
                </div>
            </div>
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-slate-100 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-700 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.tools-kitchen class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Stainless Steel</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Peralatan dapur, tangki air, pipa industri, dan sisa potongan stainless.
                    </p>
                </div>
            </div>
            <div class="group flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-center justify-center bg-emerald-50 px-4 py-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-600 text-white transition-transform duration-300 group-hover:scale-110">
                        <x-icons.recycle class="h-5 w-5" />
                    </div>
                </div>
                <div class="flex flex-1 flex-col px-4 pb-4 pt-3 text-center">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Kardus &amp; Plastik</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Kardus bekas, botol plastik bersih, jerigen, dan kertas arsip.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="bg-white py-16 dark:bg-slate-950">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-stretch gap-10 lg:grid-cols-2">
            <div class="order-2 lg:order-2">
                <div class="relative h-full">
                    <div class="absolute inset-0 translate-x-4 translate-y-4 rounded-3xl bg-slate-900/5"></div>
                    <img
                        src="{{ asset('gambar.jpeg') }}"
                        alt="Tentang Fathur Romy Nizam Jaya Group"
                        loading="lazy"
                        class="relative h-full min-h-[260px] w-full rounded-3xl border border-slate-100 object-cover shadow-lg"
                    >
                </div>
            </div>
            <div class="order-1 flex flex-col justify-center lg:order-1">
                <span class="mb-2 inline-flex max-w-max rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-600 dark:bg-slate-900 dark:text-slate-300">
                    Tentang Kami
                </span>
                <h2 class="mb-4 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">
                    Profil Perusahaan
                </h2>
                <p class="mb-4 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    <strong>FATHUR ROMY NIZAM JAYA GROUP</strong> adalah perusahaan yang bergerak di bidang pengelolaan limbah daur ulang logam dan non-logam. Berdiri sejak tahun 2010, kami telah melayani ribuan pelanggan mulai dari pemulung mandiri, pengepul kecil, hingga perusahaan industri besar.
                </p>
                <p class="mb-4 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    Visi kami adalah menjadi pusat daur ulang terpercaya yang tidak hanya mencari keuntungan, tetapi juga memberikan dampak positif bagi lingkungan dan kesejahteraan mitra kerja kami.
                </p>
                <ul class="space-y-2 text-sm text-slate-700 dark:text-slate-300">
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5 flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <x-icons.check class="h-3 w-3" />
                        </span>
                        <span>Berizin resmi dan legalitas lengkap.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5 flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <x-icons.check class="h-3 w-3" />
                        </span>
                        <span>Jaringan luas ke pabrik peleburan langsung.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5 flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <x-icons.check class="h-3 w-3" />
                        </span>
                        <span>Sistem pembayaran fleksibel (Tunai/Transfer).</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-900 py-12 text-center text-white">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
            Siap Menjual Barang Bekas Anda?
        </h2>
        <p class="mt-3 text-sm font-semibold leading-relaxed text-slate-100">
            Jangan biarkan barang bekas menumpuk dan menjadi sarang penyakit. Ubah jadi uang tunai sekarang juga.
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="https://wa.me/6282142534413" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-full bg-white px-5 py-2.5 text-xs font-semibold text-slate-900 shadow-sm hover:bg-slate-100">
                <x-icons.whatsapp class="mr-2 h-4 w-4 text-emerald-600" />
                Chat WhatsApp
            </a>
            <a href="#kontak" class="inline-flex items-center rounded-full border border-slate-300 px-5 py-2.5 text-xs font-semibold text-white hover:border-slate-100">
                <x-icons.map-pin class="mr-2 h-4 w-4" />
                Datang ke Lokasi
            </a>
        </div>
    </div>
</section>

<section id="kontak" class="bg-white py-16 dark:bg-slate-950">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <h2 class="mb-3 text-xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                    Hubungi Kami
                </h2>
                <p class="mb-6 text-sm text-slate-600 dark:text-slate-300">
                    Punya pertanyaan seputar harga atau jenis barang? Tim kami siap membantu Anda melalui WhatsApp atau telepon.
                </p>
                <div class="space-y-4 text-sm text-slate-700 dark:text-slate-300">
                    <div class="flex gap-3">
                        <div class="mt-1 flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-sky-50 text-sky-600">
                            <x-icons.phone class="h-4 w-4" />
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Telepon &amp; WhatsApp</h4>
                            <p class="mt-1 text-slate-600 dark:text-slate-300">Telp: 081338640021</p>
                            <p class="text-slate-600 dark:text-slate-300">WA: 081936038183</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="mt-1 flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                            <x-icons.map-pin class="h-4 w-4" />
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Alamat</h4>
                            <p class="mt-1 text-slate-600 dark:text-slate-300">
                                Jl. Pura Demak No. 99 Batannyuh (Denpasar Barat, Bali)
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="mt-1 flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <x-icons.clock class="h-4 w-4" />
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Jam Operasional</h4>
                            <p class="mt-1 text-slate-600 dark:text-slate-300">Senin - Minggu: 08.00 - 17.00 WITA</p>
                            <p class="text-slate-600 dark:text-slate-300">Jumat: Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <div class="aspect-[4/3] w-full">
                        <iframe
                            src="https://maps.google.com/maps?q=Jl.%20Pura%20Demak%20No.99,%20Pemecutan%20Klod,%20Kec.%20Denpasar%20Bar.,%20Kota%20Denpasar,%20Bali%2080119&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            width="100%"
                            height="100%"
                            style="border:0; display:block;"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                    <div class="border-t border-slate-100 p-4 dark:border-slate-700">
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Alamat Gudang</h4>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                            Jl. Pura Demak No. 99 Batannyuh (Denpasar Barat, Bali)
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
