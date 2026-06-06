<h3 class="mb-3">Valyutalar (2-ci səhifə)</h3>
<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Yeni valyuta</div>
            <div class="card-body">
                <div id="cur-alert"></div>
                <form id="cur-form">
                    <div class="mb-3">
                        <label class="form-label">Ad</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Əlavə et</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <table class="table table-bordered bg-white">
            <thead class="table-light"><tr><th>#</th><th>Ad</th></tr></thead>
            <tbody id="cur-table"></tbody>
        </table>
    </div>
</div>

<script>
const CUR_URL = '<?= site_url('currencies') ?>';

function loadCurrencies() {
    $.getJSON(CUR_URL + '/list_data', function (res) {
        let html = '';
        res.data.forEach(c => { html += `<tr><td>${c.id}</td><td>${c.name}</td></tr>`; });
        $('#cur-table').html(html);
    });
}

$('#cur-form').on('submit', function (e) {
    e.preventDefault();
    $.post(CUR_URL + '/create', $(this).serialize(), function (res) {
        let cls = res.status === 'success' ? 'alert-success' : 'alert-danger';
        $('#cur-alert').html(`<div class="alert ${cls}">${res.message}</div>`);
        if (res.status === 'success') { $('#cur-form')[0].reset(); loadCurrencies(); }
    }, 'json');
});

loadCurrencies();
</script>
