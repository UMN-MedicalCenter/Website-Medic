@extends('layouts.app')

@section('content')
<div class="bg-[#d9f2e5] px-5 py-10">
    <form action="{{ route('service.store') }}" method="POST" class="w-full max-w-3xl mx-auto">
        @csrf

        <div class="text-left mt-14 mb-4">
            <h1 class="text-xl lg:text-2xl font-bold text-[#048C6A]">Form Pengajuan Jasa<br>Alat Kesehatan dan Medis</h1>
        </div>


        <x-form-group name="email" label="Email" />
        <x-form-group name="name" label="Nama Lengkap" />
        <x-form-group name="nim" label="NIM" type="number" placeholder="12345 (Tanpa 000)" />
        <x-form-group name="type" label="Tipe Pengajuan" :options="['Pengajuan Jasa' => 'Pengajuan Jasa', 'Alat Kesehatan' => 'Alat Kesehatan']" />

        {{-- Input Jumlah Orang (Hanya untuk Pengajuan Jasa) --}}
        <div id="person-wrapper">
            <x-form-group name="person" label="Jumlah Orang" type="number" :min="0" note="Hanya untuk Pengajuan Jasa" />
        </div>

        {{-- Warning Banner Ketentuan Konsumsi (Hanya untuk Pengajuan Jasa) --}}
        <div id="consumption-warning" class="hidden px-5 mb-6">
            <div class="flex items-start gap-3 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg px-4 py-3 shadow-sm">
                <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008ZM21 12a9 9 0 11-18 0 9 9 0 0118 0Z" />
                </svg>
                <div class="text-sm text-yellow-800">
                    <p class="font-bold mb-1">Ketentuan Konsumsi untuk Anggota Medic:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        <li>Pengajuan Jasa <span class="font-semibold">&gt; 3 jam</span>: minimal <span class="font-semibold">1 Makanan Berat</span></li>
                        <li>Pengajuan Jasa <span class="font-semibold">≤ 3 jam</span>: <span class="font-semibold">Makanan Ringan</span></li>
                        <li>Pengajuan Jasa <span class="font-semibold">&gt; 6 jam</span>: minimal <span class="font-semibold">2 Konsumsi (Berat dan Ringan)</span></li>
                        <li>Konsumsi wajib diberikan di <span class="font-semibold">Awal Acara</span></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Input Alat Kesehatan (Hanya untuk Alat Kesehatan) --}}
        <div id="medical-equipment-wrapper" class="hidden px-10 pt-30 pb-10">
            <label class="block text-sm font-bold text-[#048C6A] mb-4">Pilih Alat Kesehatan</label>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @php
                $equipmentList = [
                'kursi roda' => 'Kursi Roda',
                'tabung oksigen' => 'Tabung Oksigen',
                'tandu lipat' => 'Tandu Lipat',
                'tandu sekop' => 'Tandu Sekop',
                'tenda' => 'Tenda',
                'tongkat' => 'Tongkat',
                'tas obat dalam' => 'Tas Obat Dalam',
                'tas obat luar' => 'Tas Obat Luar',
                'tas obat dalam dan luar' => 'Tas Obat Dalam dan Luar',
                'ice pack' => 'Ice Pack',
                'ice box' => 'Ice Box'
                ];
                @endphp

                @foreach($equipmentList as $value => $label)
                <div class="flex items-center p-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    <input
                        id="equipment-{{ str_replace(' ', '-', $value) }}"
                        type="checkbox"
                        name="medical_equipment[]"
                        value="{{ $value }}"
                        class="w-4 h-4 text-[#048C6A] bg-gray-100 border-gray-300 rounded focus:ring-2 focus:ring-[#048C6A] focus:ring-offset-0">
                    <label
                        for="equipment-{{ str_replace(' ', '-', $value) }}"
                        class="ms-3 text-sm font-medium text-gray-900 cursor-pointer hover:text-[#048C6A] transition-colors duration-200 flex-1">
                        {{ $label }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>

        <div id="transportasi-wrapper" class="hidden">
            <x-form-group
                name="transportasi"
                label="Transportasi"
                textarea="true"
                placeholder="Silakan isi dengan informasi transportasi apa yang akan kami gunakan" />
        </div>

        <x-form-group name="phone" label="Nomor Telepon" placeholder="08xxxxxxxxxx" />
        <x-form-group name="line" label="ID Line" placeholder="@yourlineid" />
        <x-form-group name="organization" label="Organisasi" placeholder="Non-Organisasi isi dengan Mata Kuliah dan Kode Mata Kuliah" />
        <x-form-group name="title" label="Judul Acara" />
        <x-form-group name="event_name" label="Nama Kegiatan" />
        <x-form-group name="description" label="Deskripsi Kebutuhan" textarea="true" placeholder="Jelaskan kebutuhan Anda..." />
        <x-form-group name="date" label="Tanggal Pengajuan" type="date" />
        <x-form-group name="start_time" label="Waktu Mulai" type="time" />
        <x-form-group name="end_time" label="Waktu Selesai" type="time" />
        <x-form-group name="location" label="Lokasi" />
        <x-form-group name="note" label="Catatan" textarea="true" placeholder="Silakan isi dengan informasi yang mungkin kami butuhkan." />

        <div class="px-5">
            <button type="submit"
                class="w-full py-3 bg-[#048C6A] hover:bg-[#06D6A0] text-white font-bold rounded-lg shadow-lg transition duration-300 ease-in-out">
                Ajukan Layanan
            </button>
        </div>
    </form>
</div>

<div class="px-5 mt-3">
    <p class="text-sm text-center text-[#048C6A] font-medium">
        ⏳ Mohon tunggu setelah menekan tombol "Ajukan Layanan".
        Jangan menutup halaman sampai proses pengajuan selesai.
    </p>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const typeSelect = document.getElementById('type');
        const personWrapper = document.getElementById('person-wrapper');
        const medicalEquipmentWrapper = document.getElementById('medical-equipment-wrapper');
        const transportasiWrapper = document.getElementById('transportasi-wrapper');
        const consumptionWarning = document.getElementById('consumption-warning');
        const endTimeInput = document.getElementById('end_time');
        const dateInput = document.getElementById('date');
        const submitButton = document.querySelector('button[type="submit"]');
        const MAX_END_TIME = '21:00';


        // ===== Helper: tampilkan/sembunyikan pesan error dinamis =====
        function showFieldError(inputEl, fieldName, message) {
            let errorEl = document.getElementById(fieldName + '-error');
            if (!errorEl) {
                errorEl = document.createElement('p');
                errorEl.id = fieldName + '-error';
                errorEl.className = 'text-red-500 text-sm font-semibold mt-1';
                inputEl.insertAdjacentElement('afterend', errorEl);
            }
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
            inputEl.classList.add('border-red-500');
        }

        function hideFieldError(inputEl, fieldName) {
            const errorEl = document.getElementById(fieldName + '-error');
            if (errorEl) errorEl.classList.add('hidden');
            inputEl.classList.remove('border-red-500');
        }

        // ===== Helper: hitung tanggal minimum (hari ini + 7 hari) =====
        function getMinDateString() {
            const today = new Date();
            today.setDate(today.getDate() + 7);
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}`;
        }

        // ===== Validasi end_time (max 21:00, hanya untuk Pengajuan Jasa) =====
        function checkEndTime() {
            if (typeSelect.value === 'Pengajuan Jasa' && endTimeInput.value && endTimeInput.value > MAX_END_TIME) {
                showFieldError(endTimeInput, 'end_time', 'Waktu selesai untuk Pengajuan Jasa maksimal pukul 21:00.');
                return false;
            }
            hideFieldError(endTimeInput, 'end_time');
            return true;
        }

        // ===== Validasi date (minimal H-7 sebelum event) =====
        function checkDate() {
            const minDate = getMinDateString();
            if (dateInput.value && dateInput.value < minDate) {
                showFieldError(dateInput, 'date', 'Tanggal pengajuan harus diajukan minimal H-7 sebelum event berlangsung.');
                return false;
            }
            hideFieldError(dateInput, 'date');
            return true;
        }


        function validateAll() {
            const endTimeValid = checkEndTime();
            const dateValid = checkDate();
            const allValid = endTimeValid && dateValid;

            submitButton.disabled = !allValid;
            submitButton.classList.toggle('opacity-50', !allValid);
            submitButton.classList.toggle('cursor-not-allowed', !allValid);

            return allValid;
        }


        function toggleInputs() {
            const selectedType = typeSelect.value;
            if (selectedType === 'Pengajuan Jasa') {
                personWrapper.style.display = 'block';
                medicalEquipmentWrapper.classList.add('hidden');
                transportasiWrapper.classList.remove('hidden');
                consumptionWarning.classList.remove('hidden');
                endTimeInput.setAttribute('max', MAX_END_TIME);
            } else if (selectedType === 'Alat Kesehatan') {
                personWrapper.style.display = 'none';
                medicalEquipmentWrapper.classList.remove('hidden');
                transportasiWrapper.classList.add('hidden');
                consumptionWarning.classList.add('hidden');
                endTimeInput.removeAttribute('max');
            } else {
                personWrapper.style.display = 'none';
                medicalEquipmentWrapper.classList.add('hidden');
                transportasiWrapper.classList.add('hidden');
                consumptionWarning.classList.add('hidden');
                endTimeInput.removeAttribute('max');
            }
            validateAll();
        }

        dateInput.setAttribute('min', getMinDateString());

        typeSelect.addEventListener('change', toggleInputs);
        endTimeInput.addEventListener('change', validateAll);
        endTimeInput.addEventListener('input', validateAll);
        dateInput.addEventListener('change', validateAll);
        dateInput.addEventListener('input', validateAll);
        toggleInputs(); // Panggil saat halaman dimuat

        document.querySelector('form').addEventListener('submit', function(e) {
            if (!validateAll()) {
                e.preventDefault();
            }
        });


    });
</script>

@endsection