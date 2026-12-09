<?php
/* @var $this AttendanceLogController */
/* @var $branches Branch[] */
/* @var $errors string[] */
/* @var $defaultRadius integer */

$this->breadcrumbs = array('Absensi HP' => array('admin'), 'Lokasi Cabang');
?>

<div class="clearfix page-action">
    <?php echo CHtml::link('<span class="fa fa-th-list"></span> Log Absensi HP', array('admin'), array('class' => 'button cbutton right')); ?>
    <h1>Lokasi Cabang untuk Absensi</h1>
</div>

<p>
    Absen yang dilakukan lebih jauh dari radius cabang akan ditandai "Di luar area" untuk dicek HRD (absen tetap tercatat).
    Kosongkan koordinat bila cabang tidak perlu dicek. Radius kosong memakai <?php echo (int) $defaultRadius; ?> m.
    Koordinat bisa disalin dari Google Maps (klik kanan pada lokasi), atau tekan "Lokasi saya" saat berada di cabang.
</p>

<?php if (Yii::app()->user->hasFlash('success')): ?>
    <div class="flash-success"><?php echo CHtml::encode(Yii::app()->user->getFlash('success')); ?></div>
<?php endif; ?>
<?php foreach ($errors as $error): ?>
    <div class="flash-error"><?php echo CHtml::encode($error); ?></div>
<?php endforeach; ?>

<?php echo CHtml::beginForm(); ?>
<table>
    <thead>
        <tr>
            <th>Cabang</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Radius (m)</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($branches as $branch): ?>
            <tr>
                <td><?php echo CHtml::encode($branch->code . ' - ' . $branch->name); ?></td>
                <td><?php echo CHtml::textField('Location[' . $branch->id . '][latitude]', $branch->latitude, array('class' => 'js-lat', 'placeholder' => '-6.2')); ?></td>
                <td><?php echo CHtml::textField('Location[' . $branch->id . '][longitude]', $branch->longitude, array('class' => 'js-lng', 'placeholder' => '106.8')); ?></td>
                <td><?php echo CHtml::textField('Location[' . $branch->id . '][radius]', $branch->attendance_radius, array('placeholder' => (string) $defaultRadius)); ?></td>
                <td>
                    <button type="button" class="button tiny secondary js-my-location">Lokasi saya</button>
                    <?php if ($branch->latitude !== null && $branch->latitude !== ''): ?>
                        <?php echo CHtml::link('Peta', 'https://www.google.com/maps?q=' . rawurlencode($branch->latitude . ',' . $branch->longitude), array('target' => '_blank', 'rel' => 'noopener')); ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo CHtml::submitButton('Simpan', array('class' => 'button success')); ?>
<?php echo CHtml::endForm(); ?>

<script>
    jQuery(function ($) {
        $('.js-my-location').on('click', function () {
            var row = $(this).closest('tr');
            if (!navigator.geolocation) {
                alert('Browser tidak mendukung GPS.');
                return;
            }
            navigator.geolocation.getCurrentPosition(function (pos) {
                row.find('.js-lat').val(pos.coords.latitude.toFixed(7));
                row.find('.js-lng').val(pos.coords.longitude.toFixed(7));
            }, function () {
                alert('Lokasi tidak didapat. Pastikan izin lokasi aktif dan halaman dibuka lewat HTTPS.');
            }, { enableHighAccuracy: true, timeout: 20000 });
        });
    });
</script>
