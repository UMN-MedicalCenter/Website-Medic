<!DOCTYPE html>
<html>
<head>
    <title>Pengajuan Sedang Diproses</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #FFC107; color: white; padding: 10px; text-align: center; }
        .content { padding: 20px; background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Permintaan Anda Sedang Diproses</h2>
        </div>
        
        <div class="content">
            <p>Hallo <?php echo e($service->name); ?>,</p>
            
            <p>Terima kasih telah menghubungi kami untuk pengajuan jasa, permintaan anda akan kami proses terlebih dahulu</p>

            <p>Pengajuan layanan Anda dengan detail :</p>
            
            <p><strong>Email Pengirim:</strong> <?php echo e($service->email); ?></p>
            <p><strong>NIM:</strong> <?php echo e($service->nim); ?></p>
            <p><strong>Tipe Pengajuan:</strong> <?php echo e($service->type); ?></p>
            <p><strong>Nomor Telepon:</strong> <?php echo e($service->phone); ?></p>
            <p><strong>ID Line:</strong> <?php echo e($service->line); ?></p>
            <p><strong>Organisasi:</strong> <?php echo e($service->organization); ?></p>
            <p><strong>Judul Acara:</strong> <?php echo e($service->title); ?></p>
            <p><strong>Nama Acara:</strong> <?php echo e($service->event_name); ?></p>
            <p><strong>Deskripsi:</strong> <?php echo e($service->description); ?></p>
            <p><strong>Tanggal Acara:</strong> <?php echo e($service->date); ?></p>
            <p><strong>Waktu Mulai:</strong> <?php echo e($service->start_time); ?></p>
            <p><strong>Waktu Akhir:</strong> <?php echo e($service->end_time); ?></p>
            <p><strong>lokasi:</strong> <?php echo e($service->location); ?></p>
            <p><strong>catatan:</strong> <?php echo e($service->note); ?></p>
            
            <p>Kami akan memberikan kabar terbaru segera. Terima kasih atas kesabaran Anda.</p>
            <p>untuk informasi lebih lanjut dapat menghubungi kami melalui:</p>
            <p>ID Line: @617rkppn</p>
            <p>Instagram: @umnmedicalcenter</p>
            <p>Tiktok: @umnmedicalcenter</p>
            <p>Hormat kami, UMN Medical Center</p>

        </div>
    </div>
</body>
</html>


<?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/emails/pending-status.blade.php ENDPATH**/ ?>