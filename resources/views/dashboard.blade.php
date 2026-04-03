 <x-app-layout>



    <video autoplay muted loop id="bg-video">

        <source src="{{ asset('video/sakura.mp4') }}" type="video/mp4">

    </video>
    <div class="min-h-screen flex text-white relative z-10">
        <div class="w-64 p-4 bg-white/5 backdrop-blur-md border-r border-white/10">
            <h2 class="text-lg font-bold mb-4">Menu</h2>
            <div class="mt-6 p-3 rounded-xl bg-white/5 border border-white/10">

                <h3 class="text-sm font-semibold mb-2">Upload Materi</h3>

                <form action="/upload" method="POST" enctype="multipart/form-data" class="space-y-2">

                    @csrf

                    <input type="text" name="judul" placeholder="Judul Materi" class="w-full p-2 text-sm rounded bg-white/10 text-white placeholder-gray-300">

                    <input type="file" name="file" class="w-full text-sm text-white">

                    <button type="submit" class="glow-on-hover w-full py-2 text-sm bg-white/10 hover:bg-white/20 rounded-lg">

                        Upload

                    </button>

                </form>

            </div>

             <button onclick="ambilBerita()" class="glow-on-hover my-4 w-full text-left p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/20 transition-all flex items-center justify-center font-semibold text-sm tracking-wide">

   Kembali ke Berita Terkini

</button>



 <div class="mt-6 p-3 rounded-xl bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-all shadow-lg">

 <h3 class="text-sm font-semibold mb-2 text-white/80">Music</h3>

    <iframe style="border-radius:12px"    

        src="https://open.spotify.com/embed/playlist/37i9dQZF1EppOdzkl6ViZn?utm_source=generator&theme=0" 

        width="100%" height="80" frameBorder="0" allowfullscreen="" 

        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 

        loading="lazy">

    </iframe>

    <p class="text-[9px] text-center mt-2 text-white-500 italic">klik judul untuk play/stop</p>

</div>

        </div>



        <div class="flex-1 p-6 relative">

            <div id="halaman-dashboard" class="block">

                <div class="mb-6 text-xl font-semibold">

                    Halo, {{ Auth::user()->name }}

                </div>



                <div class="flex gap-6">

                    <div class="flex-1">

                        <div id="hasil" class="h-[400px] mb-4 p-4 rounded-xl bg-white/5 backdrop-blur border border-white/10 overflow-y-auto">

                            Hasil pencarian akan muncul di sini...

                        </div>



                        <div class="flex gap-2">

                            <input type="date" id="tanggal" class="flex-1 p-2 rounded bg-white/10 text-white">

                            <button onclick="cari()" class="glow-on-hover px-4 py-2 bg-white/10 hover:bg-white/20 rounded-xl">

                                Cari

                            </button>

                        </div>

                    </div>



                    <div class="w-80">

                        <div id="calendar" class="p-4 rounded-xl bg-white/5 backdrop-blur border border-white/10"></div>

                    </div>

                </div>

            </div>



           <div id="halaman-jadwal" class="hidden">

    <h1 class="text-2xl font-bold mb-4">Jadwal Kuliah</h1>



    <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5 backdrop-blur-md shadow-2xl">

        <table class="w-full text-sm text-left border-collapse">

            <thead class="bg-white/10 text-white uppercase text-xs tracking-wider">

                <tr>

                    <th class="p-4 font-bold">Hari</th>

                    <th class="p-4 font-bold">Mata Kuliah</th>

                    <th class="p-4 font-bold text-center">Jam</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-white/10">

                @php

                    $dataJadwal = [

                        ['hari' => 'Selasa', 'mk' => 'Mikrokomputer* (Dr. Fauziah Supardi)', 'jam' => '07.30 - 09.30'],

                        ['hari' => 'Selasa', 'mk' => 'Praktikum Mikrokomputer', 'jam' => '09.30 - 10.30'],

                        ['hari' => 'Selasa', 'mk' => 'Kewirausahaan Teknologi Informasi (Dr. Novita Sulistiowati)', 'jam' => '10.30 - 12.30'],

                        ['hari' => 'Selasa', 'mk' => 'Machine Vision (Dr. Mohammad Iqbal)', 'jam' => '13.30 - 15.30'],

                        ['hari' => 'Rabu', 'mk' => 'Jaringan Komputer Dasar* (Dr. Reza Chandra)', 'jam' => '07.30 - 09.30'],

                        ['hari' => 'Rabu', 'mk' => 'Praktikum Jaringan Komputer Dasar (Ary Bima Kurniawan)', 'jam' => '09.30 - 10.30'],

                        ['hari' => 'Kamis', 'mk' => 'Pengantarmukaan & Pesawat Periferal (Dr. Ragiel Hadi Prayitno)', 'jam' => '07.30 - 09.30'],

                        ['hari' => 'Kamis', 'mk' => 'Pemrograman Berbasis Web (Rogayah)', 'jam' => '10.30 - 12.30'],

                        ['hari' => 'Kamis', 'mk' => 'Pengantar Instrumentasi (Dr. Purnawarman Musa)', 'jam' => '13.30 - 15.30'],

                        ['hari' => 'Jumat', 'mk' => 'Perakitan Sistem Perangkat Keras (Dr. Atit Pertiwi)', 'jam' => '08.30 - 10.30'],

                        ['hari' => 'Jumat', 'mk' => 'Praktikum Pengantarmukaan & Pesawat Periferal', 'jam' => '09.30 - 10.30'],

                        ['hari' => 'Jumat', 'mk' => 'Praktikum Mikrokomputer (Lab)', 'jam' => '-'],

                        ['hari' => 'Jumat', 'mk' => 'Praktikum Pengantarmukaan & Pesawat Periferal (Lab)', 'jam' => '-'],

                        ['hari' => 'Sabtu', 'mk' => 'Praktikum Jaringan Komputer Dasar (Lab)', 'jam' => '-'],

                    ];

                @endphp



                @foreach($dataJadwal as $key => $item)

                <tr class="hover:bg-white/10 transition-all duration-300 group">

                    <td class="p-3">

                        <input value="{{ $item['hari'] }}" class="bg-transparent border-none p-1 w-full focus:ring-0 text-white/90 group-hover:text-white transition-colors">

                    </td>

                    <td class="p-3">

                        <input value="{{ $item['mk'] }}" class="bg-transparent border-none p-1 w-full focus:ring-0 text-white/90 group-hover:text-white transition-colors">

                    </td>

                    <td class="p-3 text-center">

                        <input value="{{ $item['jam'] }}" class="bg-transparent border-none p-1 w-full focus:ring-0 text-white/90 group-hover:text-white text-center transition-colors">

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>



    </div>



    <style>

        #bg-video { position: fixed; top: 0; left: 0; min-width: 100%; min-height: 100%; object-fit: cover; z-index: 0; }

        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.07); }

        nav { background: rgba(255, 255, 255, 0.05) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }

        header { background: rgba(255, 255, 255, 0.05) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }

        nav, header, .text-gray-800 { color: white !important; }

        html, body { margin: 0; padding: 0; width: 100%; height: 100vh; background: #ffffff00; }

        .glow-on-hover { width: 100%; height: 50px; border: 1px solid rgba(255, 255, 255, 0); outline: none; color: #fff; background: rgba(255, 255, 255, 0); backdrop-filter: blur(10px); cursor: pointer; position: relative; z-index: 0; border-radius: 10px; transition: 0.3s; }

        .glow-on-hover:before { content: ''; background: linear-gradient(45deg, #ff0000, #ff7300, #fffb00, #48ff00, #00ffd5, #002bff, #7a00ff, #ff00c8, #ff0000); position: absolute; top: -2px; left:-2px; background-size: 400%; z-index: -1; filter: blur(5px); width: calc(100% + 4px); height: calc(100% + 4px); opacity: 0; transition: opacity .3s ease-in-out; border-radius: 10px; }

        .glow-on-hover:active { color: #000 }

        .glow-on-hover:active:after { background: transparent; }

        .glow-on-hover:hover:before { opacity: 1; }

        .glow-on-hover:after { z-index: -1; content: ''; position: absolute; width: 100%; height: 100%; background: transparent; left: 0; top: 0; border-radius: 10px; }

        @keyframes glowing { 0% { background-position: 0 0; } 50% { background-position: 400% 0; } 100% { background-position: 0 0; } }

    </style>



    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>



    <script>
    // 1. DATA JADWAL DARI LARAVEL
    let jadwalData = @json($jadwal ?? []);

    // 2. FUNGSI NAVIGASI HALAMAN UTAMA
    function tampilHalaman(halaman) {
        // Simpan ke local storage
        localStorage.setItem('halamanAktif', halaman);

        // Reset semua tombol (hilangkan efek nyala)
        document.querySelectorAll('.nav-btn').forEach(btn => {
            btn.classList.remove('active-btn');
        });

        // Aktifkan tombol yang dipilih
        const tombol = document.getElementById('id-nav-' + halaman);
        if (tombol) tombol.classList.add('active-btn');

        // Sembunyikan semua halaman
        document.querySelectorAll('[id^="halaman-"]').forEach(div => {
            div.classList.add('hidden');
        });

        // Tampilkan halaman yang dipilih
        const halamanAktif = document.getElementById('halaman-' + halaman);
        if (halamanAktif) halamanAktif.classList.remove('hidden');
    }

    // 3. FUNGSI MENU TUGAS & MATERI
    function showMenu(menu) {
        tampilHalaman('dashboard'); // Pastikan pindah ke dashboard dulu
        
        // Atur tombol nyala khusus menu ini
        document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active-btn'));
        const tombol = document.getElementById('id-nav-' + menu);
        if (tombol) tombol.classList.add('active-btn');

        // Perbaikan: Gunakan backtick (`) untuk string HTML
        if (menu === 'tugas') {
            document.getElementById('hasil').innerHTML = `<h2>Tugas (tidak ada data)</h2>`;
        }
        if (menu === 'materi') {
            document.getElementById('hasil').innerHTML = `<h2>Materi Kuliah (tidak ada data)</h2>`;
        }
    }

    // 4. FUNGSI UPDATE JADWAL
    function updateJadwal(id) {
        let data = {
            hari: document.getElementById('hari-' + id).value,
            mata_kuliah: document.getElementById('mk-' + id).value,
            jam: document.getElementById('jam-' + id).value,
            _token: '{{ csrf_token() }}'
        };

        fetch('/jadwal/update/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            alert('Update berhasil');
        });
    }

    // 5. FUNGSI PENCARIAN (KALENDER)
    function cari() {
        let tgl = document.getElementById('tanggal').value;

        fetch('/cari/' + tgl)
        .then(res => res.json())
        .then(data => {
            // Perbaikan: Gunakan backtick untuk template literal
            let html = `<div class="space-y-3"><div><b>Jadwal:</b></div>`;
            
            data.jadwal.forEach(j => {
                html += `<div>• ${j.mata_kuliah}</div>`;
            });

            html += `<div class="mt-3"><b>Tugas:</b></div>`;
            data.tugas.forEach(t => {
                html += `<div>• ${t.mata_kuliah} - ${t.deskripsi}</div>`;
            });

            html += `</div>`;
            document.getElementById('hasil').innerHTML = html;
        });
    }

    // 6. FUNGSI AMBIL BERITA
    function ambilBerita() {
        const containerHasil = document.getElementById('hasil');
        containerHasil.innerHTML = `<div class="flex items-center justify-center h-full"><p class="text-sm animate-pulse">Menghubungkan ke server berita... 📡</p></div>`;

        fetch('/ambil-berita')
            .then(response => response.json())
            .then(data => {
                if (data.status === "ok" && data.articles.length > 0) {
                    let html = `<h3 class="font-bold mb-4 border-b border-white/20 pb-2 flex items-center gap-2">Berita Terkini</h3><div class="grid gap-3">`;
                    
                    data.articles.slice(0, 10).forEach(news => {
                        if(news.title !== "[Removed]") {
                            // Perbaikan: Gunakan backtick agar penulisan multi-baris tidak error
                            html += `
                                <div class="p-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/5 transition-all duration-300 group cursor-pointer" onclick="window.open('${news.url}', '_blank')">
                                    <h4 class="text-sm font-semibold group-hover:text-pink-300 transition-colors line-clamp-2 italic">
                                        ${news.title}
                                    </h4>
                                    <div class="flex justify-between items-center mt-2 text-[10px] text-gray-400">
                                        <span class="bg-white/10 px-2 py-0.5 rounded-full">${news.source.name}</span>
                                        <span>${new Date(news.publishedAt).toLocaleDateString('id-ID')}</span>
                                    </div>
                                </div>
                            `;
                        }
                    });
                    
                    html += `</div>`;
                    containerHasil.innerHTML = html;
                } else {
                    containerHasil.innerHTML = `<p class="text-center text-gray-400">Berita sedang tidak tersedia.</p>`;
                }
            })
            .catch(err => {
                console.error(err);
                containerHasil.innerHTML = `<p class="text-center text-red-400">Server berita sedang down.</p>`;
            });
    }

    // 7. SEMUA YANG DIJALANKAN SAAT HALAMAN SELESAI DIMUAT (GABUNGAN)
    document.addEventListener('DOMContentLoaded', function () {
        // A. Setup Halaman Terakhir
        let halaman = localStorage.getItem('halamanAktif') || 'dashboard';
        tampilHalaman(halaman);

        // B. Setup FullCalendar
        let calendarEl = document.getElementById('calendar');
        if (calendarEl) {
            let calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 400,
                events: [
                    @foreach($jadwal ?? [] as $j)
                    {
                        title: "{{ $j->mata_kuliah }}",
                        start: "{{ $j->tanggal }}",
                        color: "#4CAF50"
                    },
                    @endforeach
                    @foreach($tugas ?? [] as $t)
                    {
                        title: "Tugas: {{ $t->mata_kuliah }}",
                        start: "{{ $t->deadline }}",
                        color: "#E53935"
                    },
                    @endforeach
                ],
                dateClick: function(info) {
                    document.getElementById('tanggal').value = info.dateStr;
                    cari();
                }
            });
            calendar.render();
        }

        // C. Muat Berita Jika sedang di Dashboard
        if(halaman === 'dashboard') {
            ambilBerita();
        }
    });
</script>
</x-app-layout> 



