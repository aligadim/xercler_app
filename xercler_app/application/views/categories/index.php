<h3 class="mb-3">Kateqoriyalar (1-ci səhifə)</h3>
<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Yeni kateqoriya</div>
            <div class="card-body">
                <div id="cat-alert"></div>
                <form id="cat-form">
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
            <tbody id="cat-table"></tbody>
        </table>
    </div>
</div>

<script>
const CAT_URL = '<?= site_url('categories') ?>';

function loadCategories() {
    $.getJSON(CAT_URL + '/list_data', function (res) {
        let html = '';
        res.data.forEach(c => { html += `<tr><td>${c.id}</td><td>${c.name}</td></tr>`; });
        $('#cat-table').html(html);
    });
}

$('#cat-form').on('submit', function (e) {
    e.preventDefault();
    $.post(CAT_URL + '/create', $(this).serialize(), function (res) {
        let cls = res.status === 'success' ? 'alert-success' : 'alert-danger';
        $('#cat-alert').html(`<div class="alert ${cls}">${res.message}</div>`);
        if (res.status === 'success') { $('#cat-form')[0].reset(); loadCategories(); }
    }, 'json');
});

loadCategories();
</script>
