<h3 class="mb-3">Ödənişlər (4-cü səhifə)</h3>
<div class="row">
    <!-- Sol tərəf: ödəniş formu -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Yeni ödəniş</div>
            <div class="card-body">
                <div id="pay-alert"></div>
                <form id="pay-form">
                    <div class="mb-2">
                        <label class="form-label">Tarix</label>
                        <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Müştəri</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">Seçin...</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kateqoriya</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Seçin...</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Valyuta</label>
                        <select name="currency_id" class="form-select" required>
                            <option value="">Seçin...</option>
                            <?php foreach ($currencies as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Növ</label>
                        <select name="type" class="form-select" required>
                            <option value="medaxil">Mədaxil</option>
                            <option value="mexaric">Məxaric</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Məbləğ</label>
                        <input type="number" step="0.01" min="0" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Rəy (istəyə bağlı)</label>
                        <textarea name="review" class="form-control" rows="2"></textarea>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Əlavə et</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sağ tərəf: filter + xülasə + cədvəl -->
    <div class="col-lg-8">
        <!-- Filter bölməsi -->
        <div class="card mb-3">
            <div class="card-header">Filter</div>
            <div class="card-body">
                <form id="filter-form" class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label">Tarixdən</label>
                        <input type="date" name="date_from" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tarixə</label>
                        <input type="date" name="date_to" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kateqoriya</label>
                        <select name="category_id" class="form-select">
                            <option value="">Hamısı</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Müştəri</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Hamısı</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Valyuta</label>
                        <select name="currency_id" class="form-select">
                            <option value="">Hamısı</option>
                            <?php foreach ($currencies as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-9 d-flex align-items-end gap-2">
                        <button class="btn btn-primary" type="submit">Filterlə</button>
                        <button class="btn btn-secondary" type="button" id="filter-reset">Sıfırla</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Seçilmiş aralıq üzrə xülasə -->
        <div class="alert alert-info">
            Seçilmiş tarix aralığı üzrə &nbsp;|&nbsp;
            Cəmi mədaxil: <b id="s-medaxil">0.00</b> &nbsp;|&nbsp;
            Cəmi məxaric: <b id="s-mexaric">0.00</b> &nbsp;|&nbsp;
            Qalıq borc: <b id="s-qaliq">0.00</b>
        </div>

        <!-- Ödənişlər cədvəli -->
        <div class="table-responsive">
            <table class="table table-bordered table-sm bg-white align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tarix</th>
                        <th>Müştəri</th>
                        <th>Kateqoriya</th>
                        <th>Valyuta</th>
                        <th>Rəy</th>
                        <th class="text-end">Məxaric</th>
                        <th class="text-end">Mədaxil</th>
                        <th class="text-end">Qalıq</th>
                    </tr>
                </thead>
                <tbody id="pay-table"></tbody>
                <tfoot>
                    <tr class="fw-bold table-light">
                        <td colspan="5" class="text-end">Cəmi:</td>
                        <td class="text-end" id="t-mexaric">0.00</td>
                        <td class="text-end" id="t-medaxil">0.00</td>
                        <td class="text-end" id="t-qaliq">0.00</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
const PAY_URL = '<?= site_url('payments') ?>';
const TODAY   = '<?= date('Y-m-d') ?>';

function fmt(n) { return Number(n).toFixed(2); }

function loadPayments() {
    $.post(PAY_URL + '/list_data', $('#filter-form').serialize(), function (res) {
        let html = '';
        let totMedaxil = 0, totMexaric = 0;
        let running = {}; // qalıq hər valyuta üçün ayrı hesablanır

        res.data.forEach(r => {
            let amount  = Number(r.amount);
            let medaxil = r.type === 'medaxil' ? amount : 0;
            let mexaric = r.type === 'mexaric' ? amount : 0;

            totMedaxil += medaxil;
            totMexaric += mexaric;

            // qalıq = (cəmi məxaric - cəmi mədaxil), valyuta üzrə yığılır
            running[r.currency_id] = (running[r.currency_id] || 0) + mexaric - medaxil;

            html += `<tr>
                <td>${r.payment_date}</td>
                <td>${r.customer_name}</td>
                <td>${r.category_name}</td>
                <td>${r.currency_name}</td>
                <td>${r.review ? r.review : ''}</td>
                <td class="text-end">${mexaric ? fmt(mexaric) : ''}</td>
                <td class="text-end">${medaxil ? fmt(medaxil) : ''}</td>
                <td class="text-end">${fmt(running[r.currency_id])}</td>
            </tr>`;
        });

        $('#pay-table').html(html || '<tr><td colspan="8" class="text-center text-muted">Məlumat yoxdur</td></tr>');

        let qaliq = totMexaric - totMedaxil;
        $('#t-mexaric').text(fmt(totMexaric));
        $('#t-medaxil').text(fmt(totMedaxil));
        $('#t-qaliq').text(fmt(qaliq));

        // seçilmiş aralıq xülasəsi
        $('#s-medaxil').text(fmt(totMedaxil));
        $('#s-mexaric').text(fmt(totMexaric));
        $('#s-qaliq').text(fmt(qaliq));
    }, 'json');
}

// Ödəniş formu (AJAX)
$('#pay-form').on('submit', function (e) {
    e.preventDefault();
    $.post(PAY_URL + '/create', $(this).serialize(), function (res) {
        let cls = res.status === 'success' ? 'alert-success' : 'alert-danger';
        $('#pay-alert').html(`<div class="alert ${cls}">${res.message}</div>`);
        if (res.status === 'success') {
            $('#pay-form')[0].reset();
            $('#pay-form [name=payment_date]').val(TODAY);
            loadPayments();
        }
    }, 'json');
});

// Filter formu (AJAX)
$('#filter-form').on('submit', function (e) { e.preventDefault(); loadPayments(); });
$('#filter-reset').on('click', function () { $('#filter-form')[0].reset(); loadPayments(); });

loadPayments();
</script>
