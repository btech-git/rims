<?php
$data = $cashFlowReportData;
$format = function($amount) {
    $text = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', round($amount, 2)));
    return round($amount, 2) < 0 ? '<span style="color: red">' . $text . '</span>' : $text;
};
$branch = Branch::model()->findByPk($branchId);
?>

<style>
    .cash-flow-table td.amount { text-align: right; white-space: nowrap; }
    .cash-flow-table tr.total td { font-weight: bold; border-top: 1px solid #999; }
    .cash-flow-table td.indent { padding-left: 30px; }
</style>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Raperind Motor <?php echo $branch === null ? '' : CHtml::encode($branch->name); ?></div>
    <div style="font-size: larger">Laporan Arus Kas (Metode Tidak Langsung)</div>
    <div>
        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate)); ?>
        &nbsp;-&nbsp;
        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate)); ?>
    </div>
</div>

<br />

<table class="cash-flow-table" style="width: 80%; margin: 0 auto">
    <tbody>
        <?php foreach (CashFlowController::$activityLabels as $activity => $label): ?>
            <tr>
                <td colspan="3" style="font-weight: bold"><?php echo CHtml::encode($label); ?></td>
            </tr>
            <?php if ($activity === 'Operasional'): ?>
                <tr>
                    <td></td>
                    <td>Laba (Rugi) Bersih</td>
                    <td class="amount"><?php echo $format($data['net_profit']); ?></td>
                </tr>
                <?php if (!empty($data['activities'][$activity])): ?>
                    <tr>
                        <td></td>
                        <td colspan="2"><i>Penyesuaian non-kas &amp; perubahan modal kerja:</i></td>
                    </tr>
                <?php endif; ?>
            <?php endif; ?>
            <?php foreach ($data['activities'][$activity] as $item): ?>
                <tr>
                    <td style="width: 15%"><?php echo CHtml::encode($item['code']); ?></td>
                    <td class="indent">
                        <?php echo CHtml::link(CHtml::encode($item['name']), array(
                            '/report/generalLedger/summary',
                            'AccountIds' => $item['coa_id'],
                            'StartDate' => $startDate,
                            'EndDate' => $endDate,
                            'BranchId' => $branchId,
                        ), array('target' => '_blank')); ?>
                    </td>
                    <td class="amount"><?php echo $format($item['amount']); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total">
                <td></td>
                <td>Kas Bersih dari <?php echo CHtml::encode(ucwords(strtolower($label))); ?></td>
                <td class="amount"><?php echo $format($data['activity_totals'][$activity]); ?></td>
            </tr>
            <tr><td colspan="3">&nbsp;</td></tr>
        <?php endforeach; ?>

        <tr class="total">
            <td></td>
            <td>KENAIKAN (PENURUNAN) KAS BERSIH</td>
            <td class="amount"><?php echo $format($data['net_cash_change']); ?></td>
        </tr>
        <tr>
            <td></td>
            <td>Kas &amp; setara kas awal periode</td>
            <td class="amount"><?php echo $format($data['cash_beginning']); ?></td>
        </tr>
        <tr class="total">
            <td></td>
            <td>Kas &amp; setara kas akhir periode (perhitungan)</td>
            <td class="amount"><?php echo $format($data['cash_ending_calculated']); ?></td>
        </tr>
        <tr>
            <td></td>
            <td>Kas &amp; setara kas akhir periode (buku besar)</td>
            <td class="amount"><?php echo $format($data['cash_ending']); ?></td>
        </tr>
        <tr class="total">
            <td></td>
            <td>Selisih</td>
            <td class="amount"><?php echo $format($data['difference']); ?></td>
        </tr>
    </tbody>
</table>

<?php if (round($data['difference'], 2) != 0): ?>
    <div style="width: 80%; margin: 10px auto; color: red">
        Arus kas tidak seimbang dengan saldo kas di buku besar. Periksa akun yang belum dipetakan di bawah
        (atur Posisi Cashflow pada COA Sub Category), atau jurnal yang tidak seimbang.
    </div>
<?php endif; ?>

<br />

<table class="cash-flow-table" style="width: 80%; margin: 0 auto">
    <thead>
        <tr>
            <th colspan="2">Rincian Kas &amp; Setara Kas</th>
            <th style="text-align: right">Saldo Awal</th>
            <th style="text-align: right">Saldo Akhir</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['cash_accounts'] as $item): ?>
            <tr>
                <td style="width: 15%"><?php echo CHtml::encode($item['code']); ?></td>
                <td><?php echo CHtml::encode($item['name']); ?></td>
                <td class="amount"><?php echo $format($item['beginning']); ?></td>
                <td class="amount"><?php echo $format($item['ending']); ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="total">
            <td></td>
            <td>Total</td>
            <td class="amount"><?php echo $format($data['cash_beginning']); ?></td>
            <td class="amount"><?php echo $format($data['cash_ending']); ?></td>
        </tr>
    </tbody>
</table>

<?php if (!empty($data['unmapped'])): ?>
    <br />
    <table class="cash-flow-table" style="width: 80%; margin: 0 auto">
        <thead>
            <tr>
                <th colspan="3" style="color: red">Akun Belum Dipetakan ke Posisi Cashflow (tidak masuk aktivitas manapun)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['unmapped'] as $item): ?>
                <tr>
                    <td style="width: 15%"><?php echo CHtml::encode($item['code']); ?></td>
                    <td><?php echo CHtml::encode($item['name']); ?></td>
                    <td class="amount"><?php echo $format($item['amount']); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total">
                <td></td>
                <td>Total</td>
                <td class="amount"><?php echo $format($data['unmapped_total']); ?></td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>
