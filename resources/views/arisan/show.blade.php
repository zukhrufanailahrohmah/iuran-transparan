<x-app-layout>
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">Putaran Arisan #{{ $round->nomor }}</h1>
            <a href="{{ $bendahara ? route('arisan.index') : route('arisan.saya') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>

        @include('arisan._tabs')

        @if (session('success'))
            <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded-xl border border-red-200 bg-red-50 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        {{-- Ringkasan putaran --}}
        <dl class="grid grid-cols-3 gap-y-2 text-sm rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <dt class="text-gray-500">Periode</dt>
            <dd class="col-span-2">{{ $round->period->nama }}</dd>

            <dt class="text-gray-500">Tanggal</dt>
            <dd class="col-span-2">{{ $round->tanggal->format('d M Y') }}</dd>

            <dt class="text-gray-500">Nominal setoran</dt>
            <dd class="col-span-2">Rp {{ number_format($round->nominal, 0, ',', '.') }}</dd>

            <dt class="text-gray-500">Status</dt>
            <dd class="col-span-2">
                <span class="inline-block px-2 py-1 rounded text-xs {{ $round->isSelesai() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $round->isSelesai() ? 'Selesai' : 'Berjalan' }}
                </span>
            </dd>

            <dt class="text-gray-500">Pemenang</dt>
            <dd class="col-span-2 font-medium">
                @if ($round->pemenang)
                    {{ $round->pemenang->nama }}
                    <span class="text-gray-500 font-normal">(diundi {{ $round->diundi_pada?->format('d M Y H:i') }})</span>
                @elseif ($round->tanpaUndian())
                    <span class="text-gray-500 font-normal">Putaran ditutup tanpa undian</span>
                @else
                    Belum diundi
                @endif
            </dd>

            <dt class="text-gray-500">Sudah setor</dt>
            <dd class="col-span-2">{{ $sudahSetor->count() }} dari {{ $sudahSetor->count() + $belumSetor->count() }} peserta</dd>
        </dl>

        {{-- Undian: roda putar (sisi bendahara, putaran masih berjalan) --}}
        @if ($round->isBerjalan())
            <style>
                @@keyframes roda-konfeti { 0% { transform: translateY(-20px) rotate(0deg); opacity: 1; } 100% { transform: translateY(420px) rotate(540deg); opacity: 0; } }
                @@keyframes roda-muncul { 0% { transform: scale(.85); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
            </style>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-medium mb-1">Undian pemenang</h2>
                <p class="text-sm text-gray-600 mb-4">
                    Yang ikut diundi: peserta yang sudah setor lunas dan belum pernah menang di periode ini.
                    Saat ini ada <strong>{{ $kandidat->count() }}</strong> peserta yang memenuhi syarat.
                </p>

                @if ($bendahara)
                    @if ($kandidat->isEmpty())
                        <p class="text-sm text-gray-500">Roda akan muncul setelah ada peserta yang setorannya lunas.</p>
                    @else
                        <div id="roda-wrap" class="relative mx-auto flex flex-col items-center gap-4 overflow-hidden" style="max-width: 380px;">
                            <div class="relative w-full" style="max-width: 360px;">
                                {{-- Penunjuk di atas roda --}}
                                <div style="position:absolute; left:50%; top:-6px; transform:translateX(-50%); z-index:10; width:0; height:0; border-left:14px solid transparent; border-right:14px solid transparent; border-top:26px solid #dc2626; filter:drop-shadow(0 2px 2px rgba(0,0,0,.35));"></div>
                                <canvas id="roda" width="720" height="720"
                                        data-peserta="{{ json_encode($kandidatData) }}"
                                        data-url="{{ route('arisan.undi', $round) }}"
                                        style="width:100%; height:auto; display:block;"></canvas>
                            </div>

                            <button type="button" id="btn-putar" class="px-6 py-3 rounded-full bg-green-600 text-white font-semibold shadow hover:bg-green-700 disabled:opacity-50">
                                Putar roda
                            </button>
                            <p class="text-xs text-gray-500 text-center">Hasil undian tersimpan permanen dan tidak bisa diulang.</p>

                            <div id="pesan-undian" class="hidden w-full rounded bg-red-100 p-3 text-sm text-red-800"></div>

                            <div id="hasil-undian" class="hidden w-full rounded-lg bg-green-50 border border-green-300 p-4 text-center" style="animation: roda-muncul .5s ease-out;">
                                <p class="text-sm text-green-700">Pemenang putaran #{{ $round->nomor }}</p>
                                <p id="nama-pemenang" class="text-2xl font-bold text-green-800"></p>
                                <a href="{{ route('arisan.show', $round) }}" class="mt-3 inline-block px-4 py-2 rounded-lg bg-emerald-600 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 text-sm">Lihat hasil lengkap</a>
                            </div>
                        </div>

                        <noscript>
                            <form method="POST" action="{{ route('arisan.undi', $round) }}" class="mt-3">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Undi pemenang</button>
                            </form>
                        </noscript>

                        <script>
                            (function () {
                                var canvas = document.getElementById('roda');
                                if (!canvas) { return; }

                                var ctx = canvas.getContext('2d');
                                var tombol = document.getElementById('btn-putar');
                                var kotakPesan = document.getElementById('pesan-undian');
                                var kotakHasil = document.getElementById('hasil-undian');
                                var wrap = document.getElementById('roda-wrap');
                                var peserta = JSON.parse(canvas.getAttribute('data-peserta'));
                                var url = canvas.getAttribute('data-url');
                                var warna = ['#2563eb', '#16a34a', '#f59e0b', '#dc2626', '#7c3aed', '#0891b2', '#db2777', '#65a30d'];
                                var sudut = 0;
                                var berputar = false;

                                function gambar() {
                                    var w = canvas.width, c = w / 2, r = c - 10, n = peserta.length;
                                    ctx.clearRect(0, 0, w, w);
                                    if (n === 0) { return; }
                                    var seg = (2 * Math.PI) / n;

                                    for (var i = 0; i < n; i++) {
                                        var a0 = sudut + i * seg;
                                        ctx.beginPath();
                                        ctx.moveTo(c, c);
                                        ctx.arc(c, c, r, a0, a0 + seg);
                                        ctx.closePath();
                                        ctx.fillStyle = warna[i % warna.length];
                                        ctx.fill();
                                        ctx.strokeStyle = '#ffffff';
                                        ctx.lineWidth = 4;
                                        ctx.stroke();

                                        ctx.save();
                                        ctx.translate(c, c);
                                        ctx.rotate(a0 + seg / 2);
                                        ctx.textAlign = 'right';
                                        ctx.textBaseline = 'middle';
                                        ctx.fillStyle = '#ffffff';
                                        ctx.font = 'bold ' + Math.max(16, Math.min(34, r * seg * 0.38)) + 'px sans-serif';
                                        var nama = peserta[i].nama;
                                        if (nama.length > 15) { nama = nama.slice(0, 14) + '...'; }
                                        ctx.fillText(nama, r - 22, 0);
                                        ctx.restore();
                                    }

                                    ctx.beginPath();
                                    ctx.arc(c, c, 34, 0, 2 * Math.PI);
                                    ctx.fillStyle = '#ffffff';
                                    ctx.fill();
                                    ctx.strokeStyle = '#cbd5e1';
                                    ctx.lineWidth = 6;
                                    ctx.stroke();
                                }

                                function tampilPesan(teks) {
                                    kotakPesan.textContent = teks;
                                    kotakPesan.classList.remove('hidden');
                                }

                                function konfeti() {
                                    var warnaKonfeti = ['#f59e0b', '#2563eb', '#16a34a', '#dc2626', '#7c3aed', '#db2777'];
                                    for (var i = 0; i < 45; i++) {
                                        var kepingan = document.createElement('span');
                                        kepingan.style.cssText = 'position:absolute; top:0; width:9px; height:14px; pointer-events:none; z-index:20;'
                                            + 'left:' + Math.random() * 100 + '%;'
                                            + 'background:' + warnaKonfeti[i % warnaKonfeti.length] + ';'
                                            + 'animation: roda-konfeti ' + (1.6 + Math.random() * 1.6) + 's ease-in ' + Math.random() * 0.6 + 's forwards;';
                                        wrap.appendChild(kepingan);
                                    }
                                }

                                // Animasi putar: berhenti dengan segmen pemenang tepat di bawah penunjuk (arah atas).
                                function putarKe(indeks) {
                                    var seg = (2 * Math.PI) / peserta.length;
                                    var acak = (Math.random() - 0.5) * seg * 0.6;
                                    var target = -Math.PI / 2 - (indeks + 0.5) * seg + acak;
                                    var mulai = sudut;
                                    var selisih = ((target - mulai) % (2 * Math.PI) + 2 * Math.PI) % (2 * Math.PI) + 2 * Math.PI * 6;
                                    var durasi = 6500;
                                    var t0 = null;

                                    function langkah(t) {
                                        if (t0 === null) { t0 = t; }
                                        var p = Math.min((t - t0) / durasi, 1);
                                        var ease = 1 - Math.pow(1 - p, 4);
                                        sudut = mulai + selisih * ease;
                                        gambar();
                                        if (p < 1) {
                                            requestAnimationFrame(langkah);
                                        } else {
                                            selesai();
                                        }
                                    }
                                    requestAnimationFrame(langkah);
                                }

                                var pemenangTerpilih = null;

                                function selesai() {
                                    document.getElementById('nama-pemenang').textContent = pemenangTerpilih.nama;
                                    kotakHasil.classList.remove('hidden');
                                    konfeti();
                                }

                                tombol.addEventListener('click', function () {
                                    if (berputar) { return; }
                                    berputar = true;
                                    tombol.disabled = true;
                                    kotakPesan.classList.add('hidden');

                                    fetch(url, {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                            'Accept': 'application/json',
                                            'X-Requested-With': 'XMLHttpRequest'
                                        }
                                    })
                                    .then(function (res) {
                                        return res.json().then(function (data) { return { ok: res.ok, data: data }; });
                                    })
                                    .then(function (hasil) {
                                        if (!hasil.ok) {
                                            tampilPesan(hasil.data.pesan || 'Undian gagal. Muat ulang halaman lalu coba lagi.');
                                            berputar = false;
                                            tombol.disabled = false;
                                            return;
                                        }

                                        // Server sudah menyimpan pemenang; roda hanya memperlihatkannya.
                                        peserta = hasil.data.kandidat;
                                        pemenangTerpilih = hasil.data.pemenang;
                                        var indeks = 0;
                                        for (var i = 0; i < peserta.length; i++) {
                                            if (peserta[i].id === pemenangTerpilih.id) { indeks = i; }
                                        }
                                        gambar();
                                        tombol.classList.add('hidden');
                                        putarKe(indeks);
                                    })
                                    .catch(function () {
                                        tampilPesan('Tidak bisa menghubungi server. Periksa koneksi lalu coba lagi.');
                                        berputar = false;
                                        tombol.disabled = false;
                                    });
                                });

                                gambar();
                            })();
                        </script>
                    @endif
                @else
                    <p class="text-sm text-gray-500">Undian dilakukan oleh bendahara. Hasilnya akan tampil di halaman ini.</p>
                @endif

                <div class="mt-4">
                    <p class="text-sm font-medium mb-1">Daftar yang ikut diundi</p>
                    <p class="text-sm text-gray-600">
                        {{ $kandidat->isEmpty() ? 'Belum ada.' : $kandidat->pluck('nama')->join(', ') }}
                    </p>
                </div>
            </div>

            {{-- Aksi bendahara: catat setoran tunai --}}
            @if ($bendahara)
                <form method="POST" action="{{ route('arisan.setoran.tunai', $round) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                    @csrf
                    <h2 class="font-medium">Catat setoran tunai</h2>
                    <div>
                        <label for="resident_id" class="block text-sm font-medium">Peserta</label>
                        <select id="resident_id" name="resident_id" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih peserta</option>
                            @foreach ($belumSetor as $peserta)
                                <option value="{{ $peserta->id }}" @selected(old('resident_id') == $peserta->id)>{{ $peserta->nama }}</option>
                            @endforeach
                        </select>
                        @error('resident_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Catat lunas</button>
                </form>
            @endif
        @elseif ($round->pemenang)
            {{-- Putaran sudah diundi --}}
            <div class="rounded-lg border border-green-300 bg-green-50 p-6 text-center" style="animation: roda-muncul .5s ease-out;">
                <p class="text-sm text-green-700">Pemenang putaran #{{ $round->nomor }}</p>
                <p class="text-2xl font-bold text-green-800">{{ $round->pemenang->nama }}</p>
            </div>
        @endif

        {{-- Daftar setoran --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm overflow-x-auto">
            <h2 class="font-medium mb-3">Daftar setoran</h2>
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-2 pr-4">Peserta</th>
                        <th class="py-2 pr-4">Jumlah</th>
                        <th class="py-2 pr-4">Metode</th>
                        <th class="py-2 pr-4">Status</th>
                        @if ($bendahara)
                            <th class="py-2 pr-4">Bukti</th>
                            <th class="py-2">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($setoran as $s)
                        <tr class="border-b align-top">
                            <td class="py-2 pr-4">{{ $s->resident->nama }}</td>
                            <td class="py-2 pr-4">Rp {{ number_format($s->jumlah, 0, ',', '.') }}</td>
                            <td class="py-2 pr-4">{{ $s->metode === 'tunai' ? 'Tunai' : 'Transfer manual' }}</td>
                            <td class="py-2 pr-4">@include('arisan._status', ['payment' => $s])</td>
                            @if ($bendahara)
                                <td class="py-2 pr-4">
                                    @if ($s->bukti_transfer)
                                        <a href="{{ asset('storage/'.$s->bukti_transfer) }}" target="_blank" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Lihat</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-2">
                                    @if ($s->status === 'menunggu_verifikasi' && $round->isBerjalan())
                                        <form method="POST" action="{{ route('arisan.setoran.setujui', $s) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 font-semibold text-white text-xs hover:bg-emerald-700">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('arisan.setoran.tolak', $s) }}" class="mt-2 space-y-1">
                                            @csrf
                                            <input type="text" name="catatan_verifikasi" placeholder="Alasan penolakan" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-xs">
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-red-600 font-semibold text-white text-xs hover:bg-red-700">Tolak</button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-gray-500">Belum ada setoran pada putaran ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if ($bendahara)
                @error('catatan_verifikasi') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            @endif
        </div>

        {{-- Siapa yang sudah dan belum setor --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-medium mb-2">Sudah setor ({{ $sudahSetor->count() }})</h2>
                <ul class="text-sm space-y-1">
                    @forelse ($sudahSetor as $p)
                        <li>{{ $p->nama }}</li>
                    @empty
                        <li class="text-gray-500">Belum ada.</li>
                    @endforelse
                </ul>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-medium mb-2">Belum setor ({{ $belumSetor->count() }})</h2>
                <ul class="text-sm space-y-1">
                    @forelse ($belumSetor as $p)
                        <li>{{ $p->nama }}</li>
                    @empty
                        <li class="text-gray-500">Semua peserta sudah setor.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
