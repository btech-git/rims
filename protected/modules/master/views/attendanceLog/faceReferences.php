<?php
/* @var $this AttendanceLogController */
/* @var $employee Employee */
/* @var $dataProvider CActiveDataProvider */
/* @var $references EmployeeFaceReference[] indexed by employee id */
/* @var $canEdit boolean */

$this->breadcrumbs = array('Absensi HP' => array('admin'), 'Foto Referensi Wajah');
?>

<div class="clearfix page-action">
    <?php echo CHtml::link('<span class="fa fa-th-list"></span> Log Absensi HP', array('admin'), array('class' => 'button cbutton right')); ?>
    <h1>Foto Referensi Wajah Karyawan</h1>
</div>

<?php echo CHtml::beginForm(array('faceReferences'), 'get'); ?>
<div class="row">
    <div class="small-12 medium-4 columns">
        <?php echo CHtml::activeTextField($employee, 'name', array('placeholder' => 'Nama karyawan')); ?>
    </div>
    <div class="small-12 medium-2 columns end">
        <?php echo CHtml::submitButton('Cari', array('class' => 'button tiny', 'name' => '')); ?>
    </div>
</div>
<?php echo CHtml::endForm(); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'face-reference-grid',
    'dataProvider' => $dataProvider,
    'filter' => null,
    'template' => '{items}<div class="clearfix">{summary}{pager}</div>',
    'pager' => array('cssFile' => false, 'header' => ''),
    'columns' => array(
        'code',
        'name',
        array('header' => 'Cabang', 'value' => '$data->branch ? $data->branch->name : ""'),
        array(
            'header' => 'Foto Referensi',
            'type' => 'raw',
            'value' => function ($data) use ($references) {
                if (!isset($references[$data->id])) {
                    return '<span class="att-flag">Belum ada</span>';
                }
                return CHtml::image(Yii::app()->controller->createUrl('photo', array('id' => $references[$data->id]->id, 'type' => 'reference')), '', array('style' => 'width:48px;height:48px;object-fit:cover'));
            },
        ),
        array(
            'header' => '',
            'type' => 'raw',
            'visible' => $canEdit,
            'value' => 'CHtml::link("Atur Foto", array("faceReference", "employeeId" => $data->id))',
        ),
    ),
)); ?>
