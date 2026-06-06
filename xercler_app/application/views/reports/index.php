<h3 class="mb-3">Müştərilər üzrə hesabat (son səhifə)</h3>
<div class="table-responsive">
<table class="table table-bordered bg-white align-middle">
    <thead class="table-light">
        <tr>
            <th>Müştəri</th>
            <th>Telefon</th>
            <th class="text-end">Cəmi mədaxil</th>
            <th class="text-end">Cəmi məxaric</th>
            <th class="text-end">Qalıq borc</th>
        </tr>
    </thead>
    <tbody>
    <?php
        $grandMedaxil = 0;
        $grandMexaric = 0;
        foreach ($rows as $r):
            $m = (float) $r->total_medaxil;
            $x = (float) $r->total_mexaric;
            $grandMedaxil += $m;
            $grandMexaric += $x;
    ?>
        <tr>
            <td><?= $r->name ?></td>
            <td><?= $r->phone ?></td>
            <td class="text-end"><?= number_format($m, 2) ?></td>
            <td class="text-end"><?= number_format($x, 2) ?></td>
            <td class="text-end"><?= number_format($x - $m, 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr class="fw-bold table-light">
            <td colspan="2" class="text-end">Cəmi:</td>
            <td class="text-end"><?= number_format($grandMedaxil, 2) ?></td>
            <td class="text-end"><?= number_format($grandMexaric, 2) ?></td>
            <td class="text-end"><?= number_format($grandMexaric - $grandMedaxil, 2) ?></td>
        </tr>
    </tfoot>
</table>
</div>
