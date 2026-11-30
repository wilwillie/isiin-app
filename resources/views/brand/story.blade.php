@extends('layouts.app')

@section('title', 'Ide di Balik Logo Isiin')

@section('content')
    <div class="brand-story-page">
        <section class="relative overflow-hidden rounded-[2rem] bg-[#172d35] px-6 py-10 text-white shadow-xl sm:px-10 sm:py-14 lg:px-16">
            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#e58b45]/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-20 h-72 w-72 rounded-full bg-[#f3e4b7]/10 blur-3xl"></div>
            <div class="relative grid items-center gap-10 lg:grid-cols-[1fr_.75fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#f3c979]">Brand story</p>
                    <h1 class="mt-4 max-w-2xl font-sans text-4xl font-extrabold leading-tight tracking-tight sm:text-6xl">Ide di Balik Logo <span class="text-[#f3c979]">isiin</span></h1>
                    <p class="mt-5 max-w-2xl text-sm leading-8 text-white/75 sm:text-base">Logo <strong class="text-white">isiin</strong> ini mempertahankan simbol inti <em>home staging</em> berbasis <em>marketplace</em>, serta palet warna krem terang dan <em>terracotta</em> hangat.</p>
                </div>
                <div class="flex justify-center rounded-[2rem] p-6 sm:p-8">
                    <img src="{{ asset('brand-logo.png') }}" alt="Logo Isiin dengan rumah, armchair, meja tanaman, dan sparkle" class="h-auto w-full max-w-sm">
                </div>
            </div>
        </section>

        <section class="mt-12 sm:mt-16">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#c96f3d]">Makna visual</p>
                <h2 class="mt-3 font-sans text-3xl font-extrabold tracking-tight text-[#245a60] sm:text-4xl">Ide di Balik Logo <strong>isiin</strong></h2>
            </div>
            <div class="mt-7 grid gap-5 md:grid-cols-2">
                <article class="rounded-3xl border border-[#245a60]/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-7">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-[#245a60] text-sm font-extrabold text-white">01</span>
                    <h3 class="mt-5 font-sans text-xl font-extrabold leading-snug text-[#245a60]">Bingkai Rumah Besar &amp; Penuh</h3>
                    <p class="mt-3 text-sm leading-7 text-ink/65">Garis rumah yang diperbesar memenuhi area kanvas melambangkan ruang properti kosong yang siap diisi dan dioptimalkan.</p>
                </article>
                <article class="rounded-3xl border border-[#c96f3d]/15 bg-[#fff8ef] p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-7">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-[#c96f3d] text-sm font-extrabold text-white">02</span>
                    <h3 class="mt-5 font-sans text-xl font-extrabold leading-snug text-[#245a60]">Furnitur &amp; Dekorasi di Dalam Ruang</h3>
                    <p class="mt-3 text-sm leading-7 text-ink/65"><em>Armchair</em> dan meja kecil dengan tanaman hias di bagian tengah menggambarkan “isi” berupa furnitur sewaan dan dekorasi sementara yang menghidupkan tampilan properti saat dipasarkan.</p>
                </article>
                <article class="rounded-3xl border border-[#e58b45]/20 bg-[#fffdf8] p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-7">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-[#e58b45] text-sm font-extrabold text-white">03</span>
                    <h3 class="mt-5 font-sans text-xl font-extrabold leading-snug text-[#245a60]">Kilau (<em>Sparkle</em>) Penanda Transformasi</h3>
                    <p class="mt-3 text-sm leading-7 text-ink/65">Kilau kecil pada kursi dan kilau oranye di atas huruf <em>i</em> terakhir merepresentasikan efek visual <em>before-after</em> serta keunikan identitas nama <strong>isiin</strong>.</p>
                </article>
                <article class="rounded-3xl border border-[#245a60]/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-7">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-[#f3c979] text-sm font-extrabold text-[#245a60]">04</span>
                    <h3 class="mt-5 font-sans text-xl font-extrabold leading-snug text-[#245a60]">Tipografi Tebal &amp; Berkarakter</h3>
                    <p class="mt-3 text-sm leading-7 text-ink/65">Huruf <strong>isiin</strong> berwarna krem terang yang tebal dan berlekuk memberi kesan modern, ramah, dan mudah dikenali, tanpa tambahan <em>tagline</em> agar fokus tertuju pada nama brand.</p>
                </article>
            </div>
        </section>

        <section class="mt-12 sm:mt-16">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#c96f3d]">Emotional design</p>
                <h2 class="mt-3 font-sans text-3xl font-extrabold tracking-tight text-[#245a60] sm:text-4xl">Logo yang terasa dekat, jelas, dan bermakna</h2>
                <p class="mt-4 text-sm leading-8 text-ink/65 sm:text-base">Melalui pendekatan <em>visceral</em>, <em>behavioral</em>, dan <em>reflective</em>, logo versi latar putih, krem terang, dan oranye <em>terracotta</em> ini menghadirkan nuansa emosi yang sedikit berbeda dari versi sebelumnya.</p>
            </div>

            <div class="mt-8 space-y-5">
                <article class="rounded-3xl bg-[#245a60] p-6 text-white shadow-lg sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#f3c979]">01 · Visceral level</p>
                    <h3 class="mt-2 font-sans text-2xl font-extrabold">Kesan Pertama &amp; Visual</h3>
                    <div class="mt-5 grid gap-6 text-sm leading-7 text-white/75 md:grid-cols-2">
                        <p><strong class="text-[#f3c979]">Lapang, Terang &amp; Bersih:</strong> Latar putih polos dipadukan dengan logo berukuran besar (<em>fit</em> 1:1) menciptakan kesan lega, rapi, dan tidak sempit—sejalan dengan tujuan <em>staging</em> agar ruang terasa luas dan menarik di foto <em>listing</em>.</p>
                        <p><strong class="text-[#f3c979]">Lembut &amp; Hangat, namun Perlu Kontras:</strong> Warna krem terang pada rumah dan tulisan memberi nuansa lembut dan ramah, sementara aksen <em>terracotta</em> hangat pada furnitur dan <em>sparkle</em> menjadi titik fokus visual. Karena krem terang memiliki kontras rendah terhadap latar putih, logo ini paling optimal dipakai di atas latar berwarna gelap atau medium.</p>
                    </div>
                </article>

                <article class="rounded-3xl bg-[#fff8ef] p-6 shadow-sm sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#c96f3d]">02 · Behavioral level</p>
                    <h3 class="mt-2 font-sans text-2xl font-extrabold text-[#245a60]">Rasa Praktis, Jelas &amp; Mudah Dipahami</h3>
                    <div class="mt-5 grid gap-6 text-sm leading-7 text-ink/65 md:grid-cols-2">
                        <p><strong class="text-[#c96f3d]">Langsung Terbaca &amp; Proporsional:</strong> Ukuran logo yang lebih besar dan proporsional di rasio 1:1 membuatnya mudah dikenali bahkan saat ditampilkan dalam ukuran kecil seperti foto profil atau ikon.</p>
                        <p><strong class="text-[#c96f3d]">Sederhana &amp; Tanpa Gangguan:</strong> Menghapus <em>tagline</em> dan menggunakan latar putih bersih membuat pesan utamanya langsung tersampaikan tanpa distraksi—mencerminkan alur sewa, penjadwalan, dan pemesanan yang ringkas dalam satu platform.</p>
                    </div>
                </article>

                <article class="rounded-3xl border border-[#c96f3d]/20 bg-white p-6 shadow-sm sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#c96f3d]">03 · Reflective level</p>
                    <h3 class="mt-2 font-sans text-2xl font-extrabold text-[#245a60]">Makna &amp; Kebanggaan Jangka Panjang</h3>
                    <div class="mt-5 grid gap-6 text-sm leading-7 text-ink/65 md:grid-cols-2">
                        <p><strong class="text-[#c96f3d]">Estetik &amp; Siap Tampil:</strong> Penggunaan warna krem terang dan <em>terracotta</em> memberi citra <em>taste</em> desain interior yang hangat dan kekinian, sehingga pemilik properti merasa propertinya tampil lebih bernilai saat dipasarkan tanpa harus membeli furnitur sendiri.</p>
                        <p><strong class="text-[#c96f3d]">Identitas Brand yang Kuat &amp; Fleksibel:</strong> Gaya huruf yang berkarakter dan simbol yang konsisten membangun identitas visual yang mudah diingat oleh pemilik properti, calon pembeli, maupun vendor furnitur.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="mt-12 rounded-3xl border border-[#c96f3d]/20 bg-[#fff8ef] p-7 text-center shadow-sm sm:mt-16 sm:p-10">
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#c96f3d]">Inti emosional</p>
            <h2 class="mx-auto mt-3 max-w-3xl font-sans text-2xl font-extrabold leading-tight text-[#245a60] sm:text-3xl">“Ruang kosong bukan masalah. Ia adalah kesempatan untuk menciptakan kesan pertama.”</h2>
        </section>
    </div>
@endsection
