<!DOCTYPE html>
<html>
<head>
    <title>Pengajuan Dibatalkan</title>
    <style>
        .header { 
            background-color: #F44336; 
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Pengajuan Anda Dibatalkan</h2>
        </div>
        
        <div class="content">
            <p>Halo <?php echo e($service->name); ?>,</p>
            
            <p>Mohon maaf, pengajuan yang anda minta dengan berat hati kami batalkan</p>

            <?php if(!empty($cancelReason)): ?>
                <p><strong>Alasan Pembatalan:</strong></p>
                <p><?php echo e($cancelReason); ?></p>
            <?php elseif(!empty($service->note)): ?>
                <p><strong>Catatan:</strong></p>
                <p><?php echo e($service->note); ?></p>
            <?php endif; ?>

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

            <p><br>Apabila ada hal yang ingin disampaikan atau ditanyakan silahkan hubungi kami melalui:</p>
            <p>ID Line: @617rkppn</p>
            <p>Instagram: @umnmedicalcenter</p>
            <p>Tiktok: @umnmedicalcenter</p>
            <p>Hormat kami, UMN Medical Center</p>
            <p>terima kasih</p>

        </div>
    </div>
</body>
</html><?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/emails/canceled-status.blade.php ENDPATH**/ ?>