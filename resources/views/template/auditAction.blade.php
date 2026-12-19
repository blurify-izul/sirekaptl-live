@auth
<script>
(function () {
    const url = @json(url('/audit-action'));
    const page = @json(encrypt(\App\Http\Middleware\ActivityLog::menu(request()->route())));
    function record(action) {
        const data = new FormData();
        data.set('_token', @json(csrf_token()));
        data.set('page', page);
        data.set('action', action);
        navigator.sendBeacon(url, data);
    }
    window.addEventListener('beforeprint', function () { record('print'); });
    document.addEventListener('click', function (e) {
        const control = e.target.closest('button,a,input[type=button]');
        if (!control) return;
        const attr = control.getAttribute('onclick') || '';
        if (control.matches('.buttons-excel,.buttons-excelHtml5') ||
            /excel|exportTableToExcel|\.xlsx?/i.test(attr+' '+(control.textContent || '').trim().slice(0,40))) {
            record('excel');
        }
    }, true);
})();
</script>
@endauth
