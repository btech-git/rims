<?php
/* @var $this AttendanceLogController */
/* @var $employee Employee */
/* @var $reference EmployeeFaceReference|null */

$baseUrl = Yii::app()->request->baseUrl;
$this->breadcrumbs = array('Absensi HP' => array('admin'), 'Foto Referensi Wajah' => array('faceReferences'), $employee->name);
Yii::app()->clientScript->registerCssFile($baseUrl . '/css/attendance.css');
?>

<div class="clearfix page-action">
    <?php echo CHtml::link('<span class="fa fa-th-list"></span> Daftar Karyawan', array('faceReferences'), array('class' => 'button cbutton right')); ?>
    <h1>Foto Referensi: <?php echo CHtml::encode($employee->code . ' - ' . $employee->name); ?></h1>
</div>

<p>Foto ini dipakai untuk mencocokkan wajah setiap kali karyawan absen. Gunakan foto wajah depan yang jelas, cukup cahaya, tanpa masker atau kacamata hitam, dan hanya satu orang di foto.</p>

<div class="row">
    <div class="small-12 medium-6 columns">
        <h4>Foto saat ini</h4>
        <?php if ($reference !== null): ?>
            <div class="att-ref-camera">
                <img src="<?php echo $this->createUrl('photo', array('id' => $reference->id, 'type' => 'reference')); ?>" alt="Foto referensi" />
            </div>
            <p><small>Disimpan <?php echo CHtml::encode($reference->created_datetime); ?></small></p>
            <?php echo CHtml::beginForm(array('deleteFaceReference', 'employeeId' => $employee->id)); ?>
            <?php echo CHtml::submitButton('Hapus Foto Referensi', array('class' => 'button alert tiny', 'onclick' => 'return confirm("Hapus foto referensi?");')); ?>
            <?php echo CHtml::endForm(); ?>
        <?php else: ?>
            <p class="att-flag">Belum ada foto referensi.</p>
        <?php endif; ?>
    </div>

    <div class="small-12 medium-6 columns">
        <h4>Foto baru</h4>
        <div class="att-ref-camera">
            <video id="ref-video" autoplay playsinline muted style="display:none"></video>
            <img id="ref-preview" alt="" style="display:none" />
            <canvas id="ref-canvas" style="display:none"></canvas>
        </div>
        <p>
            <button type="button" class="button small" id="ref-start-camera">Buka Kamera</button>
            <button type="button" class="button small" id="ref-capture" style="display:none">Ambil Foto</button>
            <label class="button small secondary" style="margin-bottom:0">Unggah File
                <input type="file" id="ref-file" accept="image/*" style="display:none" />
            </label>
        </p>
        <p id="ref-message"></p>
        <button type="button" class="button success" id="ref-save" disabled>Simpan Foto Referensi</button>
    </div>
</div>

<script src="<?php echo $baseUrl; ?>/js/vendor/face-api/face-api.js"></script>
<script src="<?php echo $baseUrl; ?>/js/attendance/face.js"></script>
<script src="<?php echo $baseUrl; ?>/js/attendance/reference.js"></script>
<script>
    AttendanceReference.init({
        saveUrl: <?php echo CJSON::encode($this->createUrl('saveFaceReference', array('employeeId' => $employee->id))); ?>,
        modelUrl: <?php echo CJSON::encode($baseUrl . '/js/vendor/face-api/models'); ?>
    });
</script>
