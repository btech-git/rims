<?php
$data = $workingSheetReportData;
$format = function($amount) {
    $text = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', round($amount, 2)));
    return round($amount, 2) < 0 ? '<span style="color: red">' . $text . '</span>' : $text;
};
$branch = Branch::model()->findByPk($branchId);
$transactionUrl = function($coaCode) use ($startDate, $endDate, $branchId) {
    return Yii::app()->createUrl('report/workingSheet/jurnalTransaction', array(
        'CoaCode' => $coaCode,
        'StartDate' => $startDate,
        'EndDate' => $endDate,
        'BranchId' => $branchId,
    ));
};
?>

<style>
    .working-sheet td.amount { text-align: right; white-space: nowrap; }
    .working-sheet tr.total td { font-weight: bold; border-top: 1px solid #999; }
    .working-sheet tr.group td { font-weight: bold; background-color: #eee; }
</style>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Raperind Motor <?php echo $branch === null ? '' : CHtml::encode($branch->name); ?></div>
    <div style="font-size: larger">Kertas Kerja Arus Kas</div>
    <div>
        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate)); ?>
        &nbsp;-&nbsp;
        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate)); ?>
    </div>
</div>

<br />

<div class="tab reportTab">
    <div class="tabBody">
        <table class="report working-sheet">
            <thead style="position: sticky; top: 0">
                <tr>
                    <th>Kode</th>
                    <th>Nama Akun</th>
                    <th>Category</th>
                    <th>Sub Category</th>
                    <th>Normal Balance</th>
                    <th>Pos Arus Kas</th>
                    <th>Saldo Awal</th>
                    <th>Debit</th>
                    <th>Kredit</th>
                    <th>Saldo Akhir</th>
                    <th>Pengaruh Kas</th>
                    <th>Kontribusi Laba</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (WorkingSheetController::$activityLabels as $activity => $label): ?>
                    <?php if (empty($data['groups'][$activity])) { continue; } ?>
                    <tr class="group">
                        <td colspan="12"><?php echo CHtml::encode(strtoupper($label)); ?></td>
                    </tr>
                    <?php foreach ($data['groups'][$activity] as $item): ?>
                        <?php $coa = $item['coa']; ?>
                        <tr>
                            <td><?php echo CHtml::encode(CHtml::value($coa, 'code')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($coa, 'name')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($coa, 'coaCategory.name')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($coa, 'coaSubCategory.name')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($coa, 'normal_balance')); ?></td>
                            <td><?php echo $item['position'] === null ? '<span style="color: red">-</span>' : CHtml::encode($item['position']); ?></td>
                            <td class="amount"><?php echo $format($item['beginning']); ?></td>
                            <td class="amount">
                                <?php echo CHtml::link($format($item['debit']), $transactionUrl($coa->code), array('target' => '_blank')); ?>
                            </td>
                            <td class="amount">
                                <?php echo CHtml::link($format($item['credit']), $transactionUrl($coa->code), array('target' => '_blank')); ?>
                            </td>
                            <td class="amount"><?php echo $format($item['ending']); ?></td>
                            <td class="amount"><?php echo $format($item['cash_effect']); ?></td>
                            <td class="amount"><?php echo $item['position'] === 'Laba Bersih' ? $format($item['profit']) : ''; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php $groupTotal = $data['group_totals'][$activity]; ?>
                    <tr class="total">
                        <td></td>
                        <td colspan="6">Total <?php echo CHtml::encode($label); ?></td>
                        <td class="amount"><?php echo $format($groupTotal['debit']); ?></td>
                        <td class="amount"><?php echo $format($groupTotal['credit']); ?></td>
                        <td></td>
                        <td class="amount"><?php echo $format($groupTotal['cash_effect']); ?></td>
                        <td class="amount"><?php echo $activity === 'Operasional' ? $format($groupTotal['profit']) : ''; ?></td>
                    </tr>
                    <tr><td colspan="12">&nbsp;</td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <br />

        <table class="working-sheet" style="width: 60%">
            <tr class="group">
                <td colspan="2">
                    REKONSILIASI KE LAPORAN ARUS KAS
                    <?php if ($data['is_filtered']): ?>
                        <br /><small>Dihitung dari semua akun (filter Posisi Cashflow / Category / Sub Category tidak berlaku di sini).</small>
                    <?php endif; ?>
                </td>
            </tr>
            <?php foreach (WorkingSheetController::getReconciliationLines($data) as $line): ?>
                <tr<?php echo $line[2] ? ' class="total"' : ''; ?>>
                    <td><?php echo CHtml::encode($line[0]); ?></td>
                    <td class="amount"><?php echo $format($line[1]); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="2">
                    <?php echo CHtml::link('Lihat Laporan Arus Kas', array(
                        '/report/cashFlow/summary',
                        'StartDate' => $startDate,
                        'EndDate' => $endDate,
                        'BranchId' => $branchId,
                    ), array('target' => '_blank')); ?>
                </td>
            </tr>
        </table>
    </div>
</div>
