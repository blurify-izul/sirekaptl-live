/**
 * DataTable Utilities (Reusable Modular)
 * Buat semua tabel seragam, modular, dan gampang di-maintain
 */

// === 🔍 1️⃣ Search Header ===
function searchHeader() {
    const api = this.api();
    const table = $(api.table().node());
    const filtersRow = table.find('thead tr.filters');

    api.columns().every(function (index) {
        const column = this;
        const th = filtersRow.find('th').eq(index);
        const headerTh = table.find('thead tr:first-child th').eq(index);

        // Skip kolom tanpa search
        if (headerTh.hasClass('no-search')) {
            th.html('');
            return;
        }

        const $input = $(`
            <div class="search-wrapper">
                <input type="text" class="column-search" placeholder="Search..." />
            </div>
        `);

        $input.appendTo(th.empty()).on('keyup change clear', 'input', function () {
            const val = this.value;
            if (column.search() !== val) {
                column.search(val).draw();
            }
        });
    });
}


// === ⚙️ 2️⃣ Action Menu (100% custom) ===
function actionMenu(id, actions = []) {
    if (!actions.length) return ''; // biar kosong kalau gak dikasih action

    const menuItems = actions.map(a => `
        <a class="dropdown-item" href="javascript:void(0);" onclick="${a.onClick}('${id}')">
            <i class="${a.icon}"></i> ${a.label}
        </a>
    `).join('');

    return `
        <div class="float-end">
            <div class="dropdown d-inline-block">
                <a class="dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                    <i class="las la-ellipsis-v font-24 text-muted"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    ${menuItems}
                </div>
            </div>
        </div>`;
}


// === 🧰 3️⃣ Default Buttons Helper ===
function getDefaultButtons() {
    return [
        {
            extend: 'colvis',
            className: 'btn btn-primary btn-sm',
            text: '<i class="fa fa-eye"></i> Columns',
            columns: ':not(.no-colvis)',
        },
        {
            extend: 'csv',
            className: 'btn btn-primary btn-sm',
            text: '<i class="fa fa-file-csv"></i> CSV',
        },
        {
            extend: 'excel',
            className: 'btn btn-primary btn-sm',
            text: '<i class="fa fa-file-excel"></i> Excel',
        },
        {
            extend: 'print',
            className: 'btn btn-primary btn-sm',
            text: '<i class="fa fa-print"></i> Print',
        }
    ];
}


// === 🚀 4️⃣ Main Wrapper ===
function initDataTable(selector, config = {}) {
    // Aktifkan default buttons bila diminta
    if (config.enableDefaultButtons) {
        config.buttons = [
            ...(config.buttons || []),
            ...getDefaultButtons()
        ];
    }

    // Pakai search header kalau ga dimatikan
    const initCompleteFn = config.enableSearchHeader === false
        ? undefined
        : searchHeader;

    // Gunakan scrollHeight custom (default 500px)
    const scrollHeight = config.scrollHeight || '500px';

    // Merge ke konfigurasi DataTables
    return $(selector).DataTable(Object.assign({
        dom:
            "<'row mb-3'<'col-md-6'l><'col-md-6 text-end'B>>" +
            "rt" +
            "<'row mt-3'<'col-md-5'i><'col-md-7'p>>",
        pageLength: 10,
        scrollX: true,
        scrollY: scrollHeight,
        scrollCollapse: true,
        orderCellsTop: true,
        initComplete: initCompleteFn,
    }, config));
}
