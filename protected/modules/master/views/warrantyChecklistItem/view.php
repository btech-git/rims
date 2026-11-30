<?php
/* @var $this WarrantyChecklistItemController */
/* @var $model WarrantyChecklistItem */

$this->breadcrumbs=array(
	'Warranty Checklist Items'=>array('index'),
	$model->name,
);

$this->menu=array(
	array('label'=>'List WarrantyChecklistItem', 'url'=>array('index')),
	array('label'=>'Create WarrantyChecklistItem', 'url'=>array('create')),
	array('label'=>'Update WarrantyChecklistItem', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete WarrantyChecklistItem', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage WarrantyChecklistItem', 'url'=>array('admin')),
);
?>

<h1>View Warranty Checklist Item #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'category',
		'status',
	),
)); ?>
