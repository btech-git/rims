<?php
/* @var $this AttendanceLogController */
/* @var $model EmployeeAttendanceLog */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array('Absensi HP');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/attendance.css');
?>

<div class="clearfix page-action">
    <?php if (Yii::app()->user->checkAccess('employeeTimesheetEdit')): ?>
        <?php echo CHtml::link('<span class="fa fa-map-marker"></span> Lokasi Cabang', array('branchLocation'), array('class' => 'button cbutton primary right', 'style' => 'margin-left:10px')); ?>
    <?php endif; ?>
    <?php echo CHtml::link('<span class="fa fa-user"></span> Foto Referensi Wajah', array('faceReferences'), array('class' => 'button cbutton primary right')); ?>
    <h1>Log Absensi HP (Foto &amp; GPS)</h1>
</div>

<?php echo CHtml::beginForm(array('admin'), 'get'); ?>
<div class="row">
    <div class="small-12 medium-2 columns">
        <?php echo CHtml::activeLabel($model, 'start_date', array('label' => 'Dari')); ?>
        <?php echo CHtml::activeTextField($model, 'start_date', array('type' => 'date')); ?>
    </div>
    <div class="small-12 medium-2 columns">
        <?php echo CHtml::activeLabel($model, 'end_date', array('label' => 'Sampai')); ?>
        <?php echo CHtml::activeTextField($model, 'end_date', array('type' => 'date')); ?>
    </div>
    <div class="small-12 medium-2 columns">
        <?php echo CHtml::activeLabel($model, 'branch_id'); ?>
        <?php echo CHtml::activeDropDownList($model, 'branch_id', CHtml::listData(Branch::model()->findAll(array('condition' => 'is_deleted = 0', 'order' => 'name')), 'id', 'name'), array('empty' => '-- Semua --')); ?>
    </div>
    <div class="small-12 medium-3 columns">
        <?php echo CHtml::activeLabel($model, 'employee_name'); ?>
        <?php echo CHtml::activeTextField($model, 'employee_name'); ?>
    </div>
    <div class="small-12 medium-2 columns">
        <label>&nbsp;</label>
        <?php echo CHtml::activeCheckBox($model, 'flagged_only'); ?> <?php echo CHtml::activeLabel($model, 'flagged_only', array('style' => 'display:inline')); ?>
    </div>
    <div class="small-12 medium-1 columns">
        <label>&nbsp;</label>
        <?php echo CHtml::submitButton('Cari', array('class' => 'button tiny', 'name' => '')); ?>
    </div>
</div>
<?php echo CHtml::endForm(); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'attendance-log-grid',
    'dataProvider' => $dataProvider,
    'filter' => null,
    'template' => '{items}<div class="clearfix">{summary}{pager}</div>',
    'pager' => array('cssFile' => false, 'header' => ''),
    'columns' => array(
        array(
            'header' => 'Foto',
            'type' => 'raw',
            'value' => 'CHtml::link(CHtml::image(Yii::app()->controller->createUrl("photo", array("id" => $data->id)), "", array("style" => "width:56px;height:42px;object-fit:cover")), array("view", "id" => $data->id))',
        ),
        array('name' => 'log_datetime', 'value' => '$data->log_datetime'),
        array('header' => 'Karyawan', 'value' => '$data->employee ? $data->employee->code . " - " . $data->employee->name : ""'),
        array('name' => 'clock_type', 'value' => '$data->clockTypeLabel'),
        array('name' => 'branch_id', 'value' => '$data->branch ? $data->branch->name : "-"'),
        array(
            'name' => 'is_face_matched',
            'type' => 'raw',
            'value' => '$data->is_face_matched === null ? "<span class=\"att-flag\">Belum ada referensi</span>" : ((int) $data->is_face_matched ? "<span class=\"att-ok-text\">Ya</span> (" . $data->face_distance . ")" : "<span class=\"att-flag\">Tidak</span> (" . $data->face_distance . ")")',
        ),
        array(
            'header' => 'Lokasi',
            'type' => 'raw',
            'value' => 'CHtml::link(($data->is_inside_geofence === null ? "Lihat peta" : ((int) $data->is_inside_geofence ? "Di area" : "<span class=\"att-flag\">Di luar</span>")) . ($data->distance_from_branch !== null ? " (" . round($data->distance_from_branch) . " m)" : ""), $data->mapUrl, array("target" => "_blank", "rel" => "noopener"))',
        ),
        array('name' => 'review_status', 'value' => '$data->reviewStatusLabel'),
        array(
            'class' => 'CButtonColumn',
            'template' => '{view}',
        ),
    ),
)); ?>
