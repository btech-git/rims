<?php $liabilitiesAndEquity = $balanceSheetResult['totalLiabilities'] + $balanceSheetResult['totalEquity']; ?>
<?php $isBalanced = round($balanceSheetResult['difference'], 2) == 0; ?>
<br />
<table style="width: auto">
    <tbody>
        <tr>
            <td style="font-weight: bold">Total Aset</td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $balanceSheetResult['totalAssets'])); ?></td>
        </tr>
        <tr>
            <td>Total Kewajiban</td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $balanceSheetResult['totalLiabilities'])); ?></td>
        </tr>
        <tr>
            <td>Total Ekuitas (termasuk laba/rugi)</td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $balanceSheetResult['totalEquity'])); ?></td>
        </tr>
        <tr>
            <td style="font-weight: bold">Total Kewajiban + Ekuitas</td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $liabilitiesAndEquity)); ?></td>
        </tr>
        <tr>
            <td style="font-weight: bold">Selisih</td>
            <td style="text-align: right; font-weight: bold; color: <?php echo $isBalanced ? 'green' : 'red'; ?>">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $balanceSheetResult['difference'])); ?>
            </td>
        </tr>
    </tbody>
</table>

<?php if (!$isBalanced): ?>
    <div style="color: red">
        Neraca tidak seimbang. Selisih ini berasal dari jurnal yang debit dan kreditnya tidak sama
        (atau jurnal antar cabang bila filter cabang dipakai). Cek laporan jurnal untuk transaksi yang tidak balance.
    </div>
<?php endif; ?>

<?php if (!empty($balanceSheetResult['unmappedAccounts'])): ?>
    <br />
    <div style="color: red; font-weight: bold">Akun bersaldo yang tidak masuk struktur neraca (cek kategori / sub kategori / akun induk):</div>
    <table style="width: auto">
        <tbody>
            <?php foreach ($balanceSheetResult['unmappedAccounts'] as $code => $item): ?>
                <tr>
                    <td><?php echo CHtml::encode($code . ' - ' . $item['name']); ?></td>
                    <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $item['balance'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php if ($balanceSheetResult['missingProfitAccount']): ?>
    <div style="color: red">
        Akun <?php echo CHtml::encode(BalanceSheetReportBuilder::CURRENT_PROFIT_COA_CODE); ?> (laba tahun berjalan) tidak ditemukan, sehingga laba/rugi tidak tampil di struktur ekuitas (tetap dihitung di total di atas).
    </div>
<?php endif; ?>
