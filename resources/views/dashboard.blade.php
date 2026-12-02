@extends('layouts.app')

@section('title', 'Dashboard')

@section('body')
<div class="min-h-screen lg:grid lg:grid-cols-[260px_minmax(0,1fr)]">
        <x-app-sidebar />
    <main class="mx-auto w-full max-w-7xl px-5 py-6 sm:px-8 lg:px-10 lg:py-9">
        <header class="flex items-center justify-between border-b border-slate-200/80 pb-5">
            <div class="flex items-center gap-3 lg:hidden"><img src="{{ asset('images/Logo -TAT.png') }}" alt="Logo HRIS TAT" class="h-9 w-9 shrink-0 object-contain brand-logo"><span class="font-display font-extrabold">HRIS TAT</span></div>
            <div class="hidden lg:block"><p class="text-sm text-slate-500">Portal karyawan</p><p class="font-semibold text-slate-800">Ringkasan kehadiran</p></div>
            <div class="flex items-center gap-3"><div class="hidden text-right sm:block"><p class="text-sm font-semibold">{{ auth()->user()->name }}</p><p class="text-xs text-slate-500">{{ auth()->user()->position ?: 'Karyawan' }}</p></div><div class="grid h-10 w-10 place-items-center rounded-full bg-[#dceafa] font-bold text-emerald-950">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-500 hover:bg-white hover:text-slate-900">Keluar</button></form></div>
        </header>

        <x-app-mobile-menu />

        <section class="mt-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div><p class="flex items-center gap-2 text-sm font-semibold text-emerald-800"><x-icon name="calendar" class="h-4 w-4"/>{{ now()->translatedFormat('l, d F Y') }}</p><h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Halo, {{ explode(' ', auth()->user()->name)[0] }}</h1><p class="mt-2 text-slate-500">Semoga hari kerja Anda berjalan lancar.</p></div>
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm"><span class="mr-2 inline-block h-2 w-2 rounded-full bg-emerald-500"></span><span class="font-medium text-slate-600">Waktu lokal</span><span class="ml-2 font-bold tabular-nums text-slate-900" id="clock">{{ now()->format('H:i:s') }}</span></div>
        </section>

        <section class="mt-8 grid gap-5 {{ $canViewAttendance ? 'xl:grid-cols-[1.35fr_.65fr]' : 'xl:grid-cols-1' }}">
            @if ($canViewAttendance)
            <div class="interactive-3d hover-lift overflow-hidden rounded-3xl bg-gradient-to-br from-[#7097b8] to-[#557d9f] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-8">
                <canvas data-three-hero aria-hidden="true" class="three-hero-canvas"></canvas>
                <div class="flex items-start justify-between gap-4"><div><span class="inline-flex items-center gap-1.5 rounded-full bg-white/12 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#eef5fb]"><x-icon name="pin" class="h-3.5 w-3.5"/>{{ $office?->name ?? 'Pilih lokasi kerja' }} · Radius {{ $office?->radius_meters ?? '-' }}{{ $office ? ' m' : '' }}</span><h2 class="mt-5 font-display text-2xl font-bold">{{ $attendance ? 'Kehadiran tercatat' : 'Belum ada catatan' }}</h2><p class="mt-2 max-w-md text-sm leading-6 text-white/75">{{ $attendance ? 'Terima kasih, aktivitas kehadiran Anda hari ini sudah diperbarui.' : 'Pilih lokasi kerja dan catat kehadiran saat Anda berada di area kantor.' }}</p></div><div class="hidden h-14 w-14 place-items-center rounded-2xl bg-[#e5eff8] text-[#355773] sm:grid"><x-icon name="check" class="h-7 w-7"/></div></div>
                <div class="my-7 grid w-full max-w-lg grid-cols-2 gap-3"><div class="flex min-h-24 flex-col justify-between rounded-2xl border border-white/10 bg-white/[.07] p-4"><p class="text-xs text-white/65">Jam masuk</p><p class="font-display text-2xl font-bold tabular-nums">{{ $attendance?->check_in?->format('H:i') ?? '--:--' }}</p></div><div class="flex min-h-24 flex-col justify-between rounded-2xl border border-white/10 bg-white/[.07] p-4"><p class="text-xs text-white/65">Jam pulang</p><p class="font-display text-2xl font-bold tabular-nums">{{ $attendance?->check_out?->format('H:i') ?? '--:--' }}</p></div></div>
                <div class="flex flex-wrap gap-3">
                    @if (! $attendance)
                        <form method="POST" action="{{ route('attendance.check-in') }}" id="check-in-form" enctype="multipart/form-data" novalidate class="flex flex-wrap items-start gap-3">
                            @csrf<input type="hidden" name="latitude"><input type="hidden" name="longitude">
                            <label class="block min-w-52 text-xs font-semibold text-white/75">Lokasi kerja<select name="office_id" required class="mt-2 w-full rounded-xl border border-white/20 bg-white px-3 py-2.5 text-sm font-semibold text-slate-800 outline-none focus:ring-4 focus:ring-white/20"><option value="">Pilih lokasi kerja</option>@foreach ($offices as $workplace)<option value="{{ $workplace->id }}" @selected((string) old('office_id') === (string) $workplace->id)>{{ $workplace->name }}</option>@endforeach</select></label>
                            <div class="block min-w-52 flex-1 text-xs font-semibold text-white/75"><span class="block">Foto absensi masuk <span class="text-white/60">(wajib)</span></span><input id="check-in-photo" type="file" name="photo" accept="image/jpeg" required aria-label="Foto absensi masuk" tabindex="-1" hidden><button type="button" onclick="openAttendanceCamera('check-in-form')" class="mt-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-left text-xs font-semibold text-white transition hover:bg-white/20">Ambil foto langsung</button><span id="check-in-photo-help" data-photo-status class="mt-1 block font-normal text-white/65" role="status">Belum ada foto</span><img data-photo-preview alt="Pratinjau foto absensi masuk" class="mt-2 hidden h-16 w-16 rounded-xl border border-white/20 object-cover"></div>
                            @if ($offices->isEmpty())<p class="text-sm text-white/80">Lokasi kerja belum tersedia. Hubungi superadmin.</p>@endif
                            <button type="button" @disabled($offices->isEmpty()) onclick="submitAttendance('check-in-form')" class="group inline-flex self-start items-center gap-2 rounded-xl bg-[#e5eff8] px-5 py-3 text-sm font-bold text-[#355773] transition hover:bg-white disabled:cursor-not-allowed disabled:opacity-60 sm:self-end">Catat masuk <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1"/></button>
                        </form>
                    @elseif (! $attendance->check_out)
                        <form method="POST" action="{{ route('attendance.check-out') }}" id="check-out-form" enctype="multipart/form-data" novalidate class="flex flex-wrap items-start gap-3">
                            @csrf<input type="hidden" name="latitude"><input type="hidden" name="longitude">
                            <label class="block min-w-52 text-xs font-semibold text-white/75">Lokasi pulang<select name="office_id" required class="mt-2 w-full rounded-xl border border-white/20 bg-white px-3 py-2.5 text-sm font-semibold text-slate-800 outline-none focus:ring-4 focus:ring-white/20"><option value="">Pilih lokasi kerja</option>@foreach ($offices as $workplace)<option value="{{ $workplace->id }}" @selected((string) old('office_id') === (string) $workplace->id)>{{ $workplace->name }}</option>@endforeach</select></label>
                            <div class="block min-w-52 flex-1 text-xs font-semibold text-white/75"><span class="block">Foto absensi pulang <span class="text-white/60">(wajib)</span></span><input id="check-out-photo" type="file" name="photo" accept="image/jpeg" required aria-label="Foto absensi pulang" tabindex="-1" hidden><button type="button" onclick="openAttendanceCamera('check-out-form')" class="mt-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-left text-xs font-semibold text-white transition hover:bg-white/20">Ambil foto langsung</button><span id="check-out-photo-help" data-photo-status class="mt-1 block font-normal text-white/65" role="status">Belum ada foto</span><img data-photo-preview alt="Pratinjau foto absensi pulang" class="mt-2 hidden h-16 w-16 rounded-xl border border-white/20 object-cover"></div>
                            <button type="button" onclick="submitAttendance('check-out-form')" class="group inline-flex self-start items-center gap-2 rounded-xl bg-[#e5eff8] px-5 py-3 text-sm font-bold text-[#355773] transition hover:bg-white sm:self-end">Catat pulang <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1"/></button>
                        </form>
                    @else
                        <span class="rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white/75">Absensi hari ini selesai</span>
                    @endif
                    <p id="location-message" class="self-center text-xs text-white/55"></p>
                </div>
            </div>
            @endif
            <div class="hover-lift rounded-3xl border border-slate-200/80 bg-white/85 p-6 shadow-sm sm:p-7"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-slate-500">Profil karyawan</p><h2 class="mt-1 font-display text-xl font-bold">Informasi Anda</h2></div><span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Aktif</span></div><div class="mt-6 space-y-4"><div class="border-b border-slate-100 pb-3"><p class="text-xs text-slate-400">Nama lengkap</p><p class="mt-1 text-sm font-semibold">{{ auth()->user()->name }}</p></div><div class="border-b border-slate-100 pb-3"><p class="text-xs text-slate-400">NIK karyawan</p><p class="mt-1 text-sm font-semibold">{{ auth()->user()->nik ?: 'Belum diatur' }}</p></div><div class="border-b border-slate-100 pb-3"><p class="text-xs text-slate-400">Departemen</p><p class="mt-1 text-sm font-semibold">{{ auth()->user()->department?->name ?: 'Belum ditentukan' }}</p></div><div><p class="text-xs text-slate-400">Jabatan</p><p class="mt-1 text-sm font-semibold">{{ auth()->user()->position ?: 'Belum diatur' }}</p></div></div></div>
        </section>

        <dialog id="attendance-camera-dialog" class="employee-user-dialog m-auto w-[calc(100%-2rem)] max-w-lg overflow-hidden rounded-3xl p-0 shadow-2xl backdrop:bg-slate-950/70">
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 p-5">
                <div><p class="text-sm font-semibold text-sky-800">Foto absensi langsung</p><h2 class="mt-1 font-display text-xl font-bold text-slate-900">Ambil foto sekarang</h2><p class="mt-1 text-sm text-slate-500">Posisikan wajah di dalam bingkai, lalu ambil foto.</p></div>
                <button type="button" data-close-attendance-camera class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Tutup</button>
            </div>
            <div class="p-5">
                <video id="attendance-camera-video" autoplay muted playsinline class="-scale-x-100 aspect-video w-full rounded-2xl bg-slate-950 object-cover"></video>
                <button id="take-attendance-photo" type="button" class="mt-4 w-full rounded-xl bg-[#5b84a8] px-5 py-3 text-sm font-bold text-white transition hover:bg-sky-900">Ambil foto</button>
            </div>
        </dialog>

        @if ($leaveBalanceSummary)
        <section class="mt-7 rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div><p class="text-sm font-semibold text-emerald-800">Hak cuti tahunan {{ $leaveBalanceSummary['year'] }}</p><p class="mt-1 text-sm text-slate-500">Pengajuan cuti yang menunggu persetujuan ikut mengurangi sisa sementara. Izin lain dan cuti khusus tidak memotong saldo ini.</p></div>
                <div class="flex items-baseline gap-2"><span class="font-display text-4xl font-bold text-slate-900">{{ $leaveBalanceSummary['remaining'] }}</span><span class="text-sm font-semibold text-slate-500">hari tersisa dari {{ $leaveBalanceSummary['entitlement'] }} hari</span></div>
            </div>
            @php($leaveUsagePercent = $leaveBalanceSummary['entitlement'] > 0 ? min(100, (int) round($leaveBalanceSummary['used'] / $leaveBalanceSummary['entitlement'] * 100)) : 0)
            <div class="mt-4 h-2 overflow-hidden rounded-full bg-emerald-50"><div class="h-full rounded-full bg-[#5b84a8] transition-all" style="width: {{ $leaveUsagePercent }}%"></div></div>
            <p class="mt-2 text-right text-xs text-slate-400">{{ $leaveBalanceSummary['used'] }} hari terpakai atau sedang diajukan</p>
        </section>
        @endif

        @if ($canViewLeaves || $canViewApprovals)
        <section class="mt-7 flex flex-col justify-between gap-4 rounded-3xl border border-emerald-100 bg-emerald-50/70 p-5 sm:flex-row sm:items-center sm:p-6">
            <div class="flex items-start gap-4"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white text-emerald-800 shadow-sm"><x-icon name="file" class="h-5 w-5"/></span><div><h2 class="font-display font-bold text-slate-800">Perizinan karyawan</h2><p class="mt-1 text-sm text-slate-500">Ajukan cuti, izin, sakit, libur pengganti, cuti khusus, atau dinas luar.</p></div></div>
            <div class="flex flex-wrap gap-2">@if ($canViewLeaves)<a href="{{ route('leaves.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 shadow-sm transition hover:bg-emerald-100">Ajukan / lihat status</a>@endif @if ($canViewApprovals)<a href="{{ route('admin.leaves.index') }}" class="rounded-xl bg-[#5b84a8] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">Tinjau pengajuan{{ $pendingLeaveCount ? ' ('.$pendingLeaveCount.')' : '' }}</a>@endif</div>
        </section>
        @endif

        @if ($canViewAttendance)
        <section id="riwayat" class="hover-lift mt-8 rounded-3xl border border-slate-200/80 bg-white/85 p-6 shadow-sm sm:p-8"><div class="flex items-end justify-between"><div><p class="text-sm font-medium text-slate-500">Aktivitas terbaru</p><h2 class="mt-1 font-display text-xl font-bold">Riwayat absensi</h2></div><span class="text-xs font-medium text-slate-400">7 catatan terakhir</span></div>
            @if ($history->isEmpty())
                <div class="mt-6 rounded-2xl bg-slate-50 px-5 py-10 text-center text-sm text-slate-500">Belum ada riwayat kehadiran.</div>
            @else
                <div class="mt-6 overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="text-xs uppercase tracking-wider text-slate-400"><tr><th class="pb-3 font-semibold">Tanggal</th><th class="pb-3 font-semibold">Kantor</th><th class="pb-3 font-semibold">Masuk</th><th class="pb-3 font-semibold">Pulang</th><th class="pb-3 font-semibold">Status</th><th class="pb-3 font-semibold">Detail</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($history as $item)
                                <tr>
                                    <td class="py-4 font-semibold text-slate-700">{{ $item->attendance_date->translatedFormat('d M Y') }}</td>
                                    <td class="py-4 text-slate-600">{{ $item->office?->name ?? 'Kantor tidak tersedia' }}</td>
                                    <td class="py-4 text-slate-600">{{ $item->check_in?->format('H:i') ?? '--:--' }}</td>
                                    <td class="py-4 text-slate-600">{{ $item->check_out?->format('H:i') ?? 'Belum pulang' }}</td>
                                    <td class="py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->status === 'Terlambat' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-800' }}">{{ $item->status }}</span></td>
                                    <td class="py-4"><button type="button" data-open-attendance-detail="{{ $item->id }}" class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-800 transition hover:bg-sky-100">Detail</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @foreach ($history as $item)
                    <dialog id="attendance-detail-{{ $item->id }}" class="employee-user-dialog m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-2xl overflow-y-auto rounded-3xl p-0 shadow-2xl backdrop:bg-slate-950/60">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 p-5 sm:p-6">
                            <div><p class="text-sm font-semibold text-sky-800">Detail absensi</p><h3 class="mt-1 font-display text-xl font-bold text-slate-900">{{ $item->attendance_date->translatedFormat('l, d F Y') }}</h3></div>
                            <button type="button" data-close-attendance-detail class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Tutup</button>
                        </div>
                        <div class="space-y-6 p-5 sm:p-6">
                            <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</dt><dd class="mt-1 text-sm font-semibold {{ $item->status === 'Terlambat' ? 'text-amber-700' : 'text-sky-800' }}">{{ $item->status }}</dd></div>
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kantor masuk</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $item->office?->name ?? 'Tidak tersedia' }}</dd></div>
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Waktu masuk</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $item->check_in?->format('d M Y, H:i:s') ?? 'Belum tercatat' }}</dd></div>
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jarak masuk dari kantor</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $item->distance_meters !== null ? number_format((float) $item->distance_meters, 1).' m' : 'Tidak tersedia' }}</dd></div>
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Koordinat masuk</dt><dd class="mt-1 break-all text-sm font-medium text-slate-800">{{ $item->latitude !== null && $item->longitude !== null ? number_format((float) $item->latitude, 7, '.', '').', '.number_format((float) $item->longitude, 7, '.', '') : 'Tidak tersedia' }}</dd></div>
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kantor pulang</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $item->checkOutOffice?->name ?? 'Belum tercatat' }}</dd></div>
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Waktu pulang</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $item->check_out?->format('d M Y, H:i:s') ?? 'Belum tercatat' }}</dd></div>
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jarak pulang dari kantor</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $item->check_out_distance_meters !== null ? number_format((float) $item->check_out_distance_meters, 1).' m' : 'Tidak tersedia' }}</dd></div>
                                <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Koordinat pulang</dt><dd class="mt-1 break-all text-sm font-medium text-slate-800">{{ $item->check_out_latitude !== null && $item->check_out_longitude !== null ? number_format((float) $item->check_out_latitude, 7, '.', '').', '.number_format((float) $item->check_out_longitude, 7, '.', '') : 'Tidak tersedia' }}</dd></div>
                            </dl>
                            <div><h4 class="font-display font-bold text-slate-900">Foto absensi</h4><div class="mt-3 grid gap-4 sm:grid-cols-2">
                                <figure>
                                    <figcaption class="mb-2 text-xs font-semibold text-slate-500">Foto masuk</figcaption>
                                    @if ($item->check_in_photo_path)
                                        <img data-attendance-photo src="{{ route('attendance.photo', ['attendance' => $item->id, 'type' => 'check-in'], absolute: false) }}" alt="Foto absensi masuk {{ $item->attendance_date->format('d-m-Y') }}" loading="lazy" class="aspect-video w-full rounded-xl border border-slate-200 object-cover">
                                        <p data-photo-load-error hidden class="mt-2 text-sm text-rose-600">Foto masuk tidak dapat dimuat.</p>
                                    @else
                                        <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Foto tidak tersimpan untuk catatan ini.</p>
                                    @endif
                                </figure>
                                <figure>
                                    <figcaption class="mb-2 text-xs font-semibold text-slate-500">Foto pulang</figcaption>
                                    @if ($item->check_out_photo_path)
                                        <img data-attendance-photo src="{{ route('attendance.photo', ['attendance' => $item->id, 'type' => 'check-out'], absolute: false) }}" alt="Foto absensi pulang {{ $item->attendance_date->format('d-m-Y') }}" loading="lazy" class="aspect-video w-full rounded-xl border border-slate-200 object-cover">
                                        <p data-photo-load-error hidden class="mt-2 text-sm text-rose-600">Foto pulang tidak dapat dimuat.</p>
                                    @else
                                        <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Foto tidak tersimpan untuk catatan ini.</p>
                                    @endif
                                </figure>
                            </div></div>
                        </div>
                    </dialog>
                @endforeach
            @endif
        </section>
        @endif
        <footer class="py-8 text-center text-xs text-slate-400">Data kehadiran tersimpan aman dan hanya dapat diakses oleh pihak berwenang.</footer>
    </main>
</div>
<script>
    const clock = document.getElementById('clock');
    setInterval(() => { if (clock) clock.textContent = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(new Date()); }, 1000);
    document.querySelectorAll('[data-open-attendance-detail]').forEach((button) => {
        const dialog = document.getElementById(`attendance-detail-${button.dataset.openAttendanceDetail}`);
        button.addEventListener('click', () => {
            dialog?.showModal();
            dialog?.querySelectorAll('[data-attendance-photo]').forEach((photo) => { photo.loading = 'eager'; });
        });
    });
    document.querySelectorAll('[id^="attendance-detail-"]').forEach((dialog) => {
        dialog.querySelector('[data-close-attendance-detail]')?.addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
        dialog.querySelectorAll('[data-attendance-photo]').forEach((photo) => {
            photo.addEventListener('error', () => {
                photo.classList.add('hidden');
                photo.nextElementSibling?.removeAttribute('hidden');
                window.showAppToast('Foto absensi tidak dapat dimuat. Periksa penyimpanan foto atau coba muat ulang halaman.', 'error');
            }, { once: true });
        });
    });
        const attendanceSubmissions = new Set();
        const cameraDialog = document.getElementById('attendance-camera-dialog');
        const cameraVideo = document.getElementById('attendance-camera-video');
        const capturePhotoButton = document.getElementById('take-attendance-photo');
        let cameraStream = null;
        let cameraFormId = null;

        function stopAttendanceCamera() {
            cameraStream?.getTracks().forEach((track) => track.stop());
            cameraStream = null;
            if (cameraVideo) cameraVideo.srcObject = null;
        }

        async function openAttendanceCamera(formId) {
            if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
                window.showAppToast('Kamera memerlukan browser yang mendukung akses kamera melalui HTTPS.', 'error', { focus: true });
                return;
            }

            cameraFormId = formId;
            cameraDialog.showModal();
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    audio: false,
                    video: { facingMode: { ideal: 'user' }, width: { ideal: 1600 }, height: { ideal: 1200 } },
                });
                cameraVideo.srcObject = cameraStream;
                await cameraVideo.play();
            } catch (error) {
                cameraDialog.close();
                const message = error.name === 'NotAllowedError'
                    ? 'Izin kamera ditolak. Izinkan akses kamera untuk mengambil foto absensi.'
                    : 'Kamera tidak dapat dibuka. Pastikan kamera tersedia dan tidak sedang digunakan aplikasi lain.';
                window.showAppToast(message, 'error', { focus: true });
            }
        }

        document.querySelector('[data-close-attendance-camera]')?.addEventListener('click', () => cameraDialog.close());
        cameraDialog?.addEventListener('click', (event) => {
            if (event.target === cameraDialog) cameraDialog.close();
        });
        cameraDialog?.addEventListener('close', stopAttendanceCamera);
        capturePhotoButton?.addEventListener('click', async () => {
            if (!cameraVideo.videoWidth || !cameraVideo.videoHeight || !cameraFormId) {
                window.showAppToast('Kamera belum siap. Tunggu sebentar lalu coba lagi.', 'error', { focus: true });
                return;
            }

            const maxDimension = 1600;
            const scale = Math.min(1, maxDimension / Math.max(cameraVideo.videoWidth, cameraVideo.videoHeight));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(cameraVideo.videoWidth * scale);
            canvas.height = Math.round(cameraVideo.videoHeight * scale);
            const context = canvas.getContext('2d');
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(cameraVideo, 0, 0, canvas.width, canvas.height);

            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.82));
            if (!blob || blob.size > 2 * 1024 * 1024) {
                window.showAppToast('Foto terlalu besar. Dekatkan kamera dan ambil foto kembali.', 'error', { focus: true });
                return;
            }

            const form = document.getElementById(cameraFormId);
            const photoInput = form?.elements.photo;
            if (!photoInput) return;

            const photoFile = new File([blob], `absensi-${Date.now()}.jpg`, { type: 'image/jpeg' });
            const transfer = new DataTransfer();
            transfer.items.add(photoFile);
            photoInput.files = transfer.files;

            const status = form.querySelector('[data-photo-status]');
            const preview = form.querySelector('[data-photo-preview]');
            if (preview) {
                if (preview.dataset.previewUrl) URL.revokeObjectURL(preview.dataset.previewUrl);
                preview.dataset.previewUrl = URL.createObjectURL(photoFile);
                preview.src = preview.dataset.previewUrl;
                preview.classList.remove('hidden');
            }
            if (status) status.textContent = 'Foto langsung siap digunakan.';
            const cameraButton = form.querySelector('[onclick^="openAttendanceCamera"]');
            if (cameraButton) cameraButton.textContent = 'Ambil ulang foto';
            cameraDialog.close();
        });

    function submitAttendance(formId) {
        const form = document.getElementById(formId);
        const message = document.getElementById('location-message');
        const button = form?.querySelector('button[type="button"]');
        if (!form || !message || attendanceSubmissions.has(formId)) return;
        const officeInput = form.elements.office_id;
        if (!officeInput.value) {
            window.showAppToast('Pilih lokasi kerja sebelum mencatat absensi.', 'error', { focus: true });
            officeInput.focus();
            return;
        }
        const photoInput = form.elements.photo;
        const photo = photoInput.files?.[0];
        if (!photo) {
            window.showAppToast('Ambil atau pilih foto untuk mencatat absensi.', 'error', { focus: true });
            photoInput.focus();
            return;
        }
        if (photo.type !== 'image/jpeg') {
            window.showAppToast('Foto harus diambil langsung menggunakan kamera.', 'error', { focus: true });
            photoInput.focus();
            return;
        }
        if (photo.size > 2 * 1024 * 1024) {
            window.showAppToast('Ukuran foto maksimal 2 MB.', 'error', { focus: true });
            photoInput.focus();
            return;
        }
        if (!window.isSecureContext) {
            window.showAppToast('Fitur lokasi memerlukan koneksi HTTPS. Buka website melalui alamat HTTPS.', 'error', { focus: true });
            return;
        }
        if (!navigator.geolocation) {
            window.showAppToast('Browser ini tidak mendukung akses lokasi.', 'error', { focus: true });
            return;
        }
        attendanceSubmissions.add(formId);
        if (button) button.disabled = true;
        message.textContent = 'Sedang mengambil lokasi...';
        navigator.geolocation.getCurrentPosition((position) => {
            form.elements.latitude.value = position.coords.latitude;
            form.elements.longitude.value = position.coords.longitude;
            form.requestSubmit();
        }, (error) => {
            const messages = {
                1: 'Izin lokasi ditolak. Izinkan akses lokasi untuk website ini di pengaturan browser, lalu coba lagi.',
                2: 'Lokasi tidak dapat ditemukan. Aktifkan GPS/lokasi perangkat dan coba lagi.',
                3: 'Pengambilan lokasi terlalu lama. Pastikan GPS aktif dan coba lagi.',
            };
            window.showAppToast(messages[error.code] ?? 'Lokasi gagal diperoleh. Periksa izin lokasi browser dan coba lagi.', 'error', { focus: true });
            attendanceSubmissions.delete(formId);
            if (button) button.disabled = false;
        }, { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 });
    }
</script>
@endsection
