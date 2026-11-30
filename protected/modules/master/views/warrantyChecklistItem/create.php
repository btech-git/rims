<?php
/* @var $this WarrantyChecklistItemController */
/* @var $model WarrantyChecklistItem */

$this->breadcrumbs=array(
	'Warranty Checklist Items'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List WarrantyChecklistItem', 'url'=>array('index')),
	array('label'=>'Manage WarrantyChecklistItem', 'url'=>array('admin')),
);
?>

<h1>Create WarrantyChecklistItem</h1>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>