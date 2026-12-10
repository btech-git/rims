<?php
/* @var $this AttendanceLogController */
/* @var $model EmployeeAttendanceLog */
/* @var $reference EmployeeFaceReference|null */
/* @var $canEdit boolean */

$this->breadcrumbs = array('Absensi HP' => array('admin'), $model->id);
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/attendance.css');
?>

<div class="clearfix page-action">
    <?php echo CHtml::link('<span class="fa fa-th-list"></span> Daftar Log', array('admin'), array('class' => 'button cbutton right')); ?>
    <h1>Absen <?php echo CHtml::encode($model->clockTypeLabel); ?> &middot; <?php echo CHtml::encode($model->employee ? $model->employee->name : ''); ?></h1>
</div>

<?php if (Yii::app()->user->hasFlash('success')): ?>
    <div class="flash-success"><?php echo CHtml::encode(Yii::app()->user->getFlash('success')); ?></div>
<?php endif; ?>

<?php $reasons = $model->flagReasons; ?>
<?php if (!empty($reasons)): ?>
    <p class="att-flag">Perlu dicek: <?php echo CHtml::encode(implode(', ', $reasons)); ?></p>
<?php endif; ?>

<div class="att-photo-pair">
    <figure>
        <img src="<?php echo $this->createUrl('photo', array('id' => $model->id)); ?>" alt="Foto absensi" />
        <figcaption>Foto saat absen</figcaption>
    </figure>
    <figure>
        <?php if ($reference !== null): ?>
            <img src="<?php echo $this->createUrl('photo', array('id' => $reference->id, 'type' => 'reference')); ?>" alt="Foto referensi" />
            <figcaption>Foto referensi (<?php echo CHtml::encode($reference->created_datetime); ?>)</figcaption>
        <?php else: ?>
            <p>Belum ada foto referensi. <?php echo CHtml::link('Tambahkan', array('faceReference', 'employeeId' => $model->employee_id)); ?></p>
        <?php endif; ?>
    </figure>
</div>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $model,
    'attributes' => array(
        array('label' => 'Karyawan', 'value' => $model->employee ? $model->employee->code . ' - ' . $model->employee->name : ''),
        array('name' => 'clock_type', 'value' => $model->clockTypeLabel),
        'log_datetime',
        'device_datetime',
        array('name' => 'branch_id', 'value' => $model->branch ? $model->branch->name : '-'),
        array(
            'label' => 'Lokasi',
            'type' => 'raw',
            'value' => CHtml::link(CHtml::encode($model->latitude . ', ' . $model->longitude), $model->mapUrl, array('target' => '_blank', 'rel' => 'noopener')),
        ),
        'gps_accuracy',
        array('name' => 'distance_from_branch', 'value' => $model->distance_from_branch === null ? 'Cabang belum punya lokasi' : $model->distance_from_branch),
        array('name' => 'is_inside_geofence', 'value' => $model->is_inside_geofence === null ? '-' : ((int) $model->is_inside_geofence ? 'Ya' : 'Tidak')),
        array('name' => 'face_distance', 'value' => $model->face_distance === null ? '-' : $model->face_distance . ' (cocok jika <= ' . AttendanceClock::FACE_MATCH_THRESHOLD . ')'),
        array('name' => 'is_face_matched', 'value' => $model->is_face_matched === null ? 'Belum ada referensi' : ((int) $model->is_face_matched ? 'Ya' : 'Tidak')),
        array('label' => 'Timesheet', 'type' => 'raw', 'value' => $model->employee_timesheet_id ? CHtml::link('#' . $model->employee_timesheet_id, array('/master/employeeTimesheet/view', 'id' => $model->employee_timesheet_id)) : '-'),
        array('name' => 'review_status', 'value' => $model->reviewStatusLabel),
        'review_note',
        array('label' => 'Direview oleh', 'value' => $model->userReviewed ? $model->userReviewed->username . ' (' . $model->reviewed_datetime . ')' : '-'),
        'ip_address',
        'user_agent',
    ),
)); ?>

<?php if ($canEdit): ?>
    <h3>Review HRD</h3>
    <?php echo CHtml::beginForm(array('review', 'id' => $model->id)); ?>
    <div class="row">
        <div class="small-12 medium-6 columns">
            <?php echo CHtml::label('Catatan', 'review_note'); ?>
            <?php echo CHtml::textField('review_note', $model->review_note, array('maxlength' => 200)); ?>
        </div>
        <div class="small-12 medium-6 columns">
            <label>&nbsp;</label>
            <?php echo CHtml::htmlButton('Terima', array('type' => 'submit', 'name' => 'review_status', 'value' => EmployeeAttendanceLog::REVIEW_ACCEPTED, 'class' => 'button success small')); ?>
            <?php echo CHtml::htmlButton('Tolak', array('type' => 'submit', 'name' => 'review_status', 'value' => EmployeeAttendanceLog::REVIEW_REJECTED, 'class' => 'button alert small')); ?>
        </div>
    </div>
    <p><small>Menolak hanya menandai log ini; ubah atau hapus timesheet terkait lewat menu Absensi Karyawan bila perlu.</small></p>
    <?php echo CHtml::endForm(); ?>
<?php endif; ?>
