<h3 class="mb-3">Müştərilər (3-cü səhifə)</h3>
<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Yeni müştəri</div>
            <div class="card-body">
                <div id="cust-alert"></div>
                <form id="cust-form">
                    <div class="mb-3">
                        <label class="form-label">Ad</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telefon</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <button class="btn btn-primary" type="submit">Əlavə et</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <table class="table table-bordered bg-white">
            <thead class="table-light"><tr><th>#</th><th>Ad</th><th>Telefon</th></tr></thead>
            <tbody id="cust-table"></tbody>
        </table>
    </div>
</div>

<script>
const CUST_URL = '<?= site_url('customers') ?>';

function loadCustomers() {
    $.getJSON(CUST_URL + '/list_data', function (res) {
        let html = '';
        res.data.forEach(c => { html += `<tr><td>${c.id}</td><td>${c.name}</td><td>${c.phone ? c.phone : ''}</td></tr>`; });
        $('#cust-table').html(html);
    });
}

$('#cust-form').on('submit', function (e) {
    e.preventDefault();
    $.post(CUST_URL + '/create', $(this).serialize(), function (res) {
        let cls = res.status === 'success' ? 'alert-success' : 'alert-danger';
        $('#cust-alert').html(`<div class="alert ${cls}">${res.message}</div>`);
        if (res.status === 'success') { $('#cust-form')[0].reset(); loadCustomers(); }
    }, 'json');
});

loadCustomers();
</script>
