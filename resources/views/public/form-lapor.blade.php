@extends('layouts.public')
@section('title', 'Buat laporan')
@section('content')
<div class="mx-auto max-w-3xl px-6 py-12">
    <h1 class="text-3xl font-extrabold text-navy">Buat laporan</h1>
    <p class="mt-2 text-slate-600">Sampaikan laporan, aspirasi, atau saran Anda. Kolom bertanda * wajib diisi.</p>

    @if (session('sukses'))
        <div role="status" class="mt-6 rounded-lg border-l-4 border-emerald-600 bg-emerald-50 p-4 text-sm text-emerald-900">
            <p class="font-bold">Berhasil terkirim</p>
            <p class="mt-1 text-emerald-800">{{ session('sukses') }}</p>
            <a href="{{ url('/lacak-status') }}" class="mt-2 inline-block font-semibold text-emerald-700 underline hover:text-emerald-900">
                Lacak status progres laporan Anda &rarr;
            </a>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-lg border-l-4 border-red-600 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-semibold">Laporan belum terkirim. Periksa kolom berikut:</p>
            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data"
          class="mt-8 space-y-7 rounded-xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
        @csrf

        <fieldset>
            <legend class="label">Klasifikasi <span class="text-red-600" aria-hidden="true">*</span></legend>
            <div class="grid gap-3 md:grid-cols-3">
                @foreach (config('wbs.klasifikasi') as $nama => $desc)
                    <label class="flex cursor-pointer gap-3 rounded-lg border-2 border-slate-200 p-4 transition has-checked:border-navy has-checked:bg-mist has-focus-visible:outline-2 has-focus-visible:outline-blue">
                        <input type="radio"
                               name="klasifikasi"
                               value="{{ $nama }}"
                               class="klasifikasi-radio mt-1 accent-navy"
                               @checked(old('klasifikasi', 'Pengaduan') === $nama)>
                        <span>
                            <span class="block text-sm font-bold text-navy">{{ $nama }}</span>
                            <span class="mt-0.5 block text-xs leading-snug text-slate-600">{{ $desc }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('klasifikasi')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </fieldset>

        <x-field name="judul_laporan" label="Judul laporan" :required="true" hint="Ringkasan singkat inti laporan.">
            <input id="judul_laporan"
                   type="text"
                   name="judul_laporan"
                   value="{{ old('judul_laporan') }}"
                   maxlength="255"
                   required
                   class="input"
                   placeholder="Contoh: Dugaan penyimpangan anggaran">
        </x-field>

        <div class="grid gap-6 md:grid-cols-2">
            <x-field name="nama_pelapor" label="Nama pelapor" hint="Kosongkan jika ingin anonim. Identitas Anda dijaga kerahasiaannya.">
                <input id="nama_pelapor"
                       type="text"
                       name="nama_pelapor"
                       value="{{ old('nama_pelapor') }}"
                       maxlength="100"
                       class="input"
                       autocomplete="off">
            </x-field>

            <div id="field-terlapor">
                <x-field name="nama_terlapor" label="Nama terlapor" :required="true">
                    <input id="nama_terlapor"
                           type="text"
                           name="nama_terlapor"
                           value="{{ old('nama_terlapor') }}"
                           maxlength="255"
                           required
                           class="input"
                           placeholder="Pegawai BPS yang dilaporkan">
                </x-field>
            </div>

            <div id="field-jenis-pengaduan">
                <x-field name="jenis_pengaduan" label="Jenis laporan" :required="true">
                    <select id="jenis_pengaduan" name="jenis_pengaduan" required class="input">
                        <option value="">Pilih jenis laporan</option>
                        @foreach (config('wbs.jenis') as $val => $label)
                            <option value="{{ $val }}" @selected(old('jenis_pengaduan') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-field>
            </div>

            <div id="field-tanggal-kejadian">
                <x-field name="tanggal_kejadian" label="Tanggal kejadian" :required="true">
                    <input id="tanggal_kejadian"
                           type="date"
                           name="tanggal_kejadian"
                           value="{{ old('tanggal_kejadian') }}"
                           max="{{ now()->toDateString() }}"
                           required
                           class="input">
                </x-field>
            </div>
        </div>

        <x-field name="uraian_kronologi" label="Uraian kronologi" :required="true" hint="Tuliskan waktu, lokasi, dan runtutan kejadian selengkap mungkin.">
            <textarea id="uraian_kronologi"
                      name="uraian_kronologi"
                      rows="6"
                      maxlength="5000"
                      required
                      class="input">{{ old('uraian_kronologi') }}</textarea>
        </x-field>

        <div id="field-bukti-pendukung">
            <x-field name="bukti_pelaporan"
                     label="Bukti pendukung (opsional)"
                     :hint="'Maksimal ' . config('wbs.max_files', 5) . ' file, masing-masing ' . config('wbs.max_file_mb', 5) . ' MB (JPG, JPEG, PNG, PDF). Foto bisa memuat lokasi dan data perangkat Anda.'">
                <input id="bukti_pelaporan"
                       type="file"
                       name="bukti_pelaporan[]"
                       accept=".jpg,.jpeg,.png,.pdf"
                       multiple
                       data-max="{{ config('wbs.max_files', 5) }}"
                       data-max-mb="{{ config('wbs.max_file_mb', 5) }}"
                       class="block w-full rounded-lg border border-dashed border-slate-300 bg-mist p-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-navy file:px-4 file:py-2 file:text-white">
                <p id="file-alert" role="alert" class="mt-2 hidden text-sm text-red-700"></p>
                <div id="preview-container" class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5"></div>
            </x-field>
        </div>

        {{-- Honeypot: manusia tidak melihatnya, bot mengisinya. Tolak di server bila terisi. --}}
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            @error('g-recaptcha-response')<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="btn-go">Kirim laporan</button>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js?hl=id" async defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('.klasifikasi-radio');
    const fieldTerlapor = document.getElementById('field-terlapor');
    const fieldJenis = document.getElementById('field-jenis-pengaduan');
    const fieldTanggal = document.getElementById('field-tanggal-kejadian');
    const fieldBukti = document.getElementById('field-bukti-pendukung');

    const inputTerlapor = document.getElementById('nama_terlapor');
    const selectJenis = document.getElementById('jenis_pengaduan');
    const inputTanggal = document.getElementById('tanggal_kejadian');
    const inputJudul = document.getElementById('judul_laporan');
    const inputUraian = document.getElementById('uraian_kronologi');

    function setFieldGroup(wrapper, control, { visible, required }) {
        if (!wrapper || !control) return;
        wrapper.classList.toggle('hidden', !visible);
        control.disabled = !visible;
        if (visible && required) {
            control.setAttribute('required', 'required');
        } else {
            control.removeAttribute('required');
        }
    }

    function setLabelForField(inputEl, text, hintText) {
        if (!inputEl) return;
        const container = inputEl.closest('[data-field]') || inputEl.parentElement;
        const label = container?.querySelector('label');
        const hint = container?.querySelector('[data-hint], .hint, small, p.text-xs, p.text-slate-500');
        if (label) {
            label.innerHTML = `${text} <span class="text-red-600" aria-hidden="true">*</span>`;
        }
        if (hint && hintText) {
            hint.textContent = hintText;
        }
    }

    function updateFormByKlasifikasi() {
        const checked = document.querySelector('.klasifikasi-radio:checked');
        const val = checked ? checked.value : 'Pengaduan';
        const isPengaduan = val === 'Pengaduan';

        setFieldGroup(fieldTerlapor, inputTerlapor, { visible: isPengaduan, required: isPengaduan });
        setFieldGroup(fieldJenis, selectJenis, { visible: isPengaduan, required: isPengaduan });
        setFieldGroup(fieldTanggal, inputTanggal, { visible: isPengaduan, required: isPengaduan });
        setFieldGroup(fieldBukti, inputFile, { visible: isPengaduan, required: false });

        if (!isPengaduan) {
            selectedFiles = [];
            renderPreview();
            syncInputFiles();
        }

        if (isPengaduan) {
            setLabelForField(inputJudul, 'Judul laporan', 'Ringkasan singkat inti laporan.');
            setLabelForField(inputUraian, 'Uraian kronologi', 'Tuliskan waktu, lokasi, dan runtutan kejadian selengkap mungkin.');
        } else if (val === 'Aspirasi') {
            setLabelForField(inputJudul, 'Judul aspirasi / gagasan', 'Tuliskan judul atau inti gagasan/ide yang ingin Anda sampaikan.');
            setLabelForField(inputUraian, 'Uraian aspirasi atau gagasan', 'Sampaikan ide, harapan, atau masukan Anda secara jelas.');
        } else {
            setLabelForField(inputJudul, 'Judul informasi / saran', 'Tuliskan judul atau pokok informasi/saran yang ingin disampaikan.');
            setLabelForField(inputUraian, 'Uraian informasi atau saran', 'Tuliskan informasi yang dibutuhkan atau saran perbaikan layanan.');
        }
    }

    const inputFile = document.getElementById('bukti_pelaporan');
    const previewContainer = document.getElementById('preview-container');
    const fileAlert = document.getElementById('file-alert');
    const maxFiles = inputFile ? (+inputFile.dataset.max || 5) : 5;
    const maxBytes = inputFile ? ((+inputFile.dataset.maxMb || 5) * 1024 * 1024) : (5 * 1024 * 1024);
    const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    let selectedFiles = [];

    function showFileError(msg) {
        if (!fileAlert) return;
        fileAlert.textContent = msg;
        fileAlert.classList.remove('hidden');
    }

    function clearFileError() {
        if (!fileAlert) return;
        fileAlert.textContent = '';
        fileAlert.classList.add('hidden');
    }

    function syncInputFiles() {
        if (!inputFile) return;
        const dt = new DataTransfer();
        selectedFiles.forEach((file) => dt.items.add(file));
        inputFile.files = dt.files;
    }

    function readFileAsDataUrl(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });
    }

    async function renderPreview() {
        if (!previewContainer) return;
        previewContainer.innerHTML = '';

        for (let i = 0; i < selectedFiles.length; i++) {
            const file = selectedFiles[i];
            const card = document.createElement('div');
            card.className = 'relative overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs';

            if (file.type === 'application/pdf') {
                const box = document.createElement('div');
                box.className = 'flex h-24 flex-col items-center justify-center bg-red-50 px-2 text-center';
                const badge = document.createElement('span');
                badge.className = 'rounded bg-red-600 px-1.5 py-0.5 text-[10px] font-bold text-white';
                badge.textContent = 'PDF';
                const nameEl = document.createElement('span');
                nameEl.className = 'mt-1.5 max-w-full truncate text-[11px] text-slate-700';
                nameEl.textContent = file.name;
                box.append(badge, nameEl);
                card.appendChild(box);
            } else {
                const src = await readFileAsDataUrl(file);
                const img = document.createElement('img');
                img.src = src;
                img.alt = file.name;
                img.className = 'h-24 w-full object-cover';
                card.appendChild(img);
            }

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('aria-label', `Hapus ${file.name}`);
            btn.className = 'absolute top-1 right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white hover:bg-red-700';
            btn.innerHTML = '&times;';
            btn.addEventListener('click', () => {
                selectedFiles.splice(i, 1);
                syncInputFiles();
                renderPreview();
            });

            card.appendChild(btn);
            previewContainer.appendChild(card);
        }
    }

    if (inputFile) {
        inputFile.addEventListener('change', function () {
            clearFileError();
            const errors = [];

            for (const file of Array.from(this.files)) {
                if (!allowedTypes.includes(file.type)) {
                    errors.push(`"${file.name}" tidak didukung (gunakan JPG, PNG, atau PDF).`);
                    continue;
                }
                if (file.size > maxBytes) {
                    errors.push(`"${file.name}" melebihi batas ukuran.`);
                    continue;
                }
                if (selectedFiles.length >= maxFiles) {
                    errors.push(`Maksimal ${maxFiles} file yang dapat diunggah.`);
                    break;
                }
                selectedFiles.push(file);
            }

            if (errors.length > 0) {
                showFileError(errors.join(' '));
            }

            syncInputFiles();
            renderPreview();
        });
    }

    radios.forEach((r) => r.addEventListener('change', updateFormByKlasifikasi));
    updateFormByKlasifikasi();
});
</script>
@endpush