<div>
    <table>
        <thead>
            <tr>
                <td>ID</td>
                <td>Code</td>
                <td>Name</td>
                <td>Type</td>
                <td>Category</td>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td><?php echo CHtml::textField('ServiceId', $serviceId); ?></td>
                <td><?php echo CHtml::textField('ServiceCode', $serviceCode); ?></td>
                <td><?php echo CHtml::textField('ServiceName', $serviceName); ?></td>
                <td>
                    <?php echo CHtml::dropDownList('ServiceTypeId', $serviceTypeId, CHtml::listData(ServiceType::model()->findAllByAttributes(array(
                        'is_deleted' => 0,
                        'is_approved' => 1,
                    )), 'id', 'name'), array('empty' => '-- ALL --')); ?>
                </td>
                <td>
                    <?php echo CHtml::dropDownList('ServiceCategoryId', $serviceCategoryId, CHtml::listData(ServiceCategory::model()->findAllByAttributes(array(
                        'service_type_id' => $serviceTypeId,
                        'status' => 'Active',
                    )), 'id', 'name'), array('empty' => '-- ALL --')); ?>
                </td>
            </tr>
        </tbody>
    </table>

    <div>
        <?php echo CHtml::submitButton('Tampilkan', array('onclick' => '$("#CurrentSort").val(""); return true;')); ?>
        <?php echo CHtml::submitButton('Hapus', array('name' => 'ResetFilter'));  ?>
        <?php echo CHtml::submitButton('Simpan ke Excel', array('name' => 'SaveExcel')); ?>
    </div>
</div>