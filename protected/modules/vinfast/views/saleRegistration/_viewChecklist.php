<fieldset>
    <legend>Checklist</legend>
    <div class="row">
        <table>
            <tr style="background-color: greenyellow; font-weight: bold">
                <td style="width:50%">Exterior</td>
                <td style="width:50%">Interior</td>
            </tr>
            <tr>
                <td style="vertical-align: top">
                    <table>
                        <?php foreach ($model->registrationWarrantyChecklists as $checklistDetail): ?>
                            <?php if ($checklistDetail->warrantyChecklistItem->category == 'Exterior'): ?>
                                <tr>
                                    <td><?php echo CHtml::encode(CHtml::value($checklistDetail, 'warrantyChecklistItem.name')); ?></td>
                                    <td><?php echo $checklistDetail->is_checked == 0 ? '' : 'V'; ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                </td>
                <td style="vertical-align: top">
                    <table>
                        <?php foreach ($model->registrationWarrantyChecklists as $checklistDetail): ?>
                            <?php if ($checklistDetail->warrantyChecklistItem->category == 'Interior'): ?>
                                <tr>
                                    <td><?php echo CHtml::encode(CHtml::value($checklistDetail, 'warrantyChecklistItem.name')); ?></td>
                                    <td><?php echo $checklistDetail->is_checked == 0 ? '' : 'V'; ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                </td>
            </tr>
            
            <tr style="background-color: greenyellow; font-weight: bold">
                <td>Warranty</td>
                <td>Maintenance</td>
            </tr>
            <tr>
                <td style="vertical-align: top">
                    <table>
                        <?php foreach ($model->registrationWarrantyChecklists as $checklistDetail): ?>
                            <?php if ($checklistDetail->warrantyChecklistItem->category == 'Warranty'): ?>
                                <tr>
                                    <td><?php echo CHtml::encode(CHtml::value($checklistDetail, 'warrantyChecklistItem.name')); ?></td>
                                    <td><?php echo $checklistDetail->is_checked == 0 ? '' : 'V'; ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                </td>
                <td style="vertical-align: top">
                    <table>
                        <?php foreach ($model->registrationWarrantyChecklists as $checklistDetail): ?>
                            <?php if ($checklistDetail->warrantyChecklistItem->category == 'Maintenance'): ?>
                                <tr>
                                    <td><?php echo CHtml::encode(CHtml::value($checklistDetail, 'warrantyChecklistItem.name')); ?></td>
                                    <td><?php echo $checklistDetail->is_checked == 0 ? '' : 'V'; ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</fieldset>
