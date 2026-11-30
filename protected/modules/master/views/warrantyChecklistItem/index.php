<?php
/* @var $this WarrantyChecklistItemController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'Warranty Checklist Items',
);

$this->menu=array(
	array('label'=>'Create WarrantyChecklistItem', 'url'=>array('create')),
	array('label'=>'Manage WarrantyChecklistItem', 'url'=>array('admin')),
);
?>

<h1>Warranty Checklist Items</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
