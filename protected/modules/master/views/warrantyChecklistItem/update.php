<?php
/* @var $this WarrantyChecklistItemController */
/* @var $model WarrantyChecklistItem */

$this->breadcrumbs=array(
	'Warranty Checklist Items'=>array('index'),
	$model->name=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List WarrantyChecklistItem', 'url'=>array('index')),
	array('label'=>'Create WarrantyChecklistItem', 'url'=>array('create')),
	array('label'=>'View WarrantyChecklistItem', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage WarrantyChecklistItem', 'url'=>array('admin')),
);
?>

<h1>Update WarrantyChecklistItem <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>