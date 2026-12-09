<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex flex-col items-center px-4 md:px-24 lg:px-32 pt-16 md:pt-10 pb-10 space-y-10 w-full">
    <!-- JUDUL UTAMA -->
    <div class="w-full flex flex-col items-center text-center fade-zoom md:py-3">
        <h1 class="text-4xl md:text-5xl font-bold text-primary mb-4">Pengajuan Jasa Medis</h1>
        <h2 class="text-lg md:text-xl font-bold text-primary">Alat Kesehatan dan Tenaga Medis</h2>
    </div>

    <!-- Peringatan H-7 Pengajuan Jasa -->
    <div class="w-full max-w-2xl flex items-center gap-3 bg-red-50 border-l-4 border-red-500 rounded-lg px-5 py-4 text-left shadow-sm">
        <svg class="w-6 h-6 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008ZM21 12a9 9 0 11-18 0 9 9 0 0118 0Z" />
        </svg>
        <p class="text-sm md:text-base font-semibold text-red-700">
            Pengajuan jasa harus diajukan minimal
            <span class="font-bold text-red-600">H-7</span>
            sebelum event berlangsung.
        </p>
    </div>

    <!-- Pop up jika sudah berhasil ke Submit -->
    <?php $__env->startPush('modals'); ?>
    <?php if(session()->has('show_line_modal')): ?>
    <div id="follow-up-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 px-4">
        <div class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6 text-center relative">
            <button
                onclick="document.getElementById('follow-up-modal').remove()"
                class="absolute top-3 right-4 text-gray-400 hover:text-gray-600 text-xl font-bold"
                aria-label="Tutup">
                &times;
            </button>

            <div class="mb-4 flex justify-center">
                <svg class="w-12 h-12 text-[#048C6A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
            </div>

            <h3 class="text-lg font-bold text-[#048C6A] mb-2">Pengajuan Berhasil Dikirim!</h3>
            <p class="text-sm text-gray-600 mb-5">
                Silahkan follow up pengajuan Anda melalui LINE UMN MEDIC agar dapat diproses.
            </p>


            <a href="https://line.me/R/ti/p/@617rpkkn" target="_blank" class="block w-full bg-[#06D6A0] hover:bg-[#048C6A] text-white font-semibold py-2.5 rounded-lg transition duration-300">
                Chat LINE Sekarang
            </a>
        </div>
    </div>
    <?php endif; ?>
    <?php $__env->stopPush(); ?>

    <!-- KOTAK ISI -->
    <div class="w-full max-w-3xl rounded-xl bg-[#048C6A] p-6 md:p-10 shadow-[0px_0px_20px_rgba(0,0,0,0.3)] fade-zoom">
        <?php if(session()->has('status')): ?>
        <?php echo $__env->make('components.status', ['status' => session('status')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>

        <h3 class="text-lg md:text-xl font-semibold text-[#ffffff] mb-2">Catatan:</h3>
        <ol class="list-decimal list-inside text-[#ffffff] text-sm md:text-base text-justify space-y-2 mb-4">
            <li>Pengajuan jasa harus diajukan <span style="font-weight: bold; text-transform: uppercase;">minimal H-7</span> sebelum event berlangsung.</li>
            <li>Anggota Medic <span style="font-weight: bold;">wajib mendapatkan konsumsi</span> sesuai dengan ketentuan konsumsi yang tertera dibawah. Jumlah konsumsi disesuaikan dengan jumlah tenaga medis yang diajukan.</li>
			<li>Setelah Form Pengajuan Jasa disubmit, pengaju wajib menghubungi LINE UMN Medical Center untuk konfirmasi dan follow-up.</li>
            <li>Pengaju wajib datang ke UKK apabila sudah dihubungi oleh pihak UMN Medical Center, untuk menandatangani form pengajuan.</li>
            <li>Anggota Medic wajib diperlakukan dengan baik sesuai aturan serta norma yang berlaku. Jika ditemukan perlakuan tidak baik terhadap anggota Medic, maka Medic berhak memberikan sanksi termasuk menarik anggota dan blacklist acara.</li>
        </ol>
        <p class="text-white text-sm md:text-base mb-4 font-semibold">
            Ketentuan Konsumsi untuk Anggota Medic:
        <ul class="list-disc list-inside text-white text-sm md:text-base mb-2">
            <li>Pengajuan Jasa <span style="color: #e2fa0a; font-weight: bold;"> > 3 jam </span>: Menyediakan <span style="color: #e2fa0a; font-weight: bold;">minimal 1 Makanan Berat</span></li>
            <li>Pengajuan Jasa <span style="color: #e2fa0a; font-weight: bold;"> ≤ 3 jam </span>: Menyediakan <span style="color: #e2fa0a; font-weight: bold;">Makanan Ringan</span></li>
            <li>Pengajuan Jasa <span style="color: #e2fa0a; font-weight: bold;"> > 6 jam </span>: Menyediakan <span style="color: #e2fa0a; font-weight: bold;">minimal 2 Konsumsi (Berat dan ringan)</span></li>
            <li>Konsusmsi harus diberikan di <span style="color: #e2fa0a; font-weight: bold;">Awal Acara</span> </li>
        </ul>
        </p>
        <p class="text-white text-sm md:text-base mb-4">

            Selebihnya, tercantum dalam
            <a href="https://bit.ly/SOPUMNMedicalCenter" class="font-bold underline hover:no-underline">SOP Eksternal UMN Medical Center</a>.
        </p>

        <hr class="border-white my-4">

        <ul class="text-white text-sm md:text-base mb-6 space-y-2">
            <li><a href="https://line.me/R/ti/p/@617rpkkn" target="_blank" class="underline hover:no-underline">Line Official Account</a></li>
            <li><a href="mailto:umnmedicalcenter@umn.ac.id" target="_blank" class="underline hover:no-underline">Email</a></li>
            <li><a href="https://www.instagram.com/umnmedicalcenter/" target="_blank" class="underline hover:no-underline">Instagram</a></li>
        </ul>


        <a href="<?php echo e(route('service.create')); ?>" class="flex justify-center">
            <button class="bg-[#effaf5] text-[#144034] border-2 border-[#144034] font-semibold px-4 py-2 rounded-lg shadow-md hover:bg-[#144034] hover:text-[#effaf5] transition duration-300 active:transform active:scale-95 active:shadow-lg active:shadow-[#144034]">
                Form Pengajuan
            </button>
        </a>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/pages/Service/index.blade.php ENDPATH**/ ?>