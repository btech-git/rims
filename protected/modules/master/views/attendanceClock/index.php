<?php
/* @var $this AttendanceClockController */
/* @var $employee Employee|null */
/* @var $status array|null */

$baseUrl = Yii::app()->request->baseUrl;
?>

<?php if ($employee === null): ?>
    <div class="att-card att-error">
        Akun Anda belum terhubung dengan data karyawan. Hubungi HRD agar akun Anda dihubungkan.
    </div>
<?php else: ?>
    <div class="att-card att-employee">
        <div class="att-name"><?php echo CHtml::encode($employee->name); ?></div>
        <div class="att-meta">
            <?php echo CHtml::encode($employee->code); ?>
            <?php if ($employee->branch !== null): ?> &middot; <?php echo CHtml::encode($employee->branch->name); ?><?php endif; ?>
        </div>
        <div class="att-clock" id="att-clock">--:--:--</div>
        <div class="att-date" id="att-date"></div>
        <div class="att-status" id="att-status"></div>
    </div>

    <div class="att-card">
        <div class="att-camera">
            <video id="att-video" autoplay playsinline muted></video>
            <canvas id="att-canvas" style="display:none"></canvas>
            <img id="att-preview" alt="" style="display:none" />
            <div class="att-camera-msg" id="att-camera-msg">Menyiapkan kamera...</div>
        </div>
        <div class="att-location" id="att-location">Mencari lokasi GPS...</div>
    </div>

    <div class="att-message" id="att-message" style="display:none"></div>

    <div class="att-actions">
        <button type="button" class="att-btn att-btn-in" id="att-btn-in" disabled>Absen Masuk</button>
        <button type="button" class="att-btn att-btn-out" id="att-btn-out" disabled>Absen Pulang</button>
        <button type="button" class="att-btn att-btn-retry" id="att-btn-retry" style="display:none">Ambil Ulang</button>
    </div>

    <?php if (!$status['hasReference']): ?>
        <p class="att-hint">Foto referensi wajah Anda belum ada. Absensi tetap tercatat dan akan dicek oleh HRD.</p>
    <?php endif; ?>

    <script src="<?php echo $baseUrl; ?>/js/vendor/face-api/face-api.js"></script>
    <script src="<?php echo $baseUrl; ?>/js/attendance/face.js"></script>
    <script src="<?php echo $baseUrl; ?>/js/attendance/clock.js"></script>
    <script>
        AttendanceClock.init({
            submitUrl: <?php echo CJSON::encode($this->createUrl('submit')); ?>,
            modelUrl: <?php echo CJSON::encode($baseUrl . '/js/vendor/face-api/models'); ?>,
            status: <?php echo CJSON::encode($status); ?>,
            serverTime: <?php echo time() * 1000; ?>
        });
    </script>
<?php endif; ?>
