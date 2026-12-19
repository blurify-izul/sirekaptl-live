
/**
 * ================== ⚙️ Action Menu 100% Custom ==================
 */
function actionMenu(actions = []) {
    if (!Array.isArray(actions) || actions.length === 0) return '';

    const items = actions.map(a => {
        const href = a.href || 'javascript:void(0)';
        const onclick = a.onclick ? `onclick="${a.onclick}"` : '';
        const icon = a.icon ? `<i class="${a.icon}"></i>` : '';
        const cls = a.className ? ` ${a.className}` : '';
        return `<a class="dropdown-item${cls}" href="${href}" ${onclick}>${icon} ${a.label}</a>`;
    }).join('');

    return `
        <div class="float-end">
            <div class="dropdown d-inline-block">
                <a class="dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" data-bs-container="body">
                    <i class="las la-ellipsis-v font-18"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    ${items}
                </div>
            </div>
        </div>
    `;
}

/**
 * ================== 🧰 Default Buttons ==================
 */
/**
 * ================== 🧰 Default Buttons (Modular) ==================
 * @param buttonsConfig Object berisi fungsi custom untuk tombol
 */
function getDefaultButtons(buttonsConfig = {}) {
    const buttons = [];

    // Tombol Create New
    if (buttonsConfig.createNew) {
        buttons.push({ 
            text: '<i class="fa fa-plus"></i> Create New',
            className: 'btn btn-outline-feature',
            action: buttonsConfig.onCreateNew || function() { alert("Create New clicked!"); }
        });
    }

    // Fullscreen
    if (buttonsConfig.fullscreen) {
        buttons.push({
            text: '<i class="fa fa-expand"></i> Fullscreen',
            className: 'btn btn-outline-feature',
            action: buttonsConfig.onFullscreen || function(e, dt, node, config) {
                const wrapper = document.querySelector('.data-table-border');
                if (!wrapper.classList.contains('dt-fullscreen')) {
                    wrapper.dataset.originalStyle = wrapper.getAttribute('style') || '';
                    wrapper.style.position = 'fixed';
                    wrapper.style.top = '0';
                    wrapper.style.left = '0';
                    wrapper.style.width = '100vw';
                    wrapper.style.height = '100vh';
                    wrapper.style.zIndex = '1500';
                    wrapper.style.background = 'white';
                    wrapper.style.transition = 'all 0.3s ease';
                    wrapper.style.overflow = 'auto';
                    wrapper.classList.add('dt-fullscreen');
                    setTimeout(() => { $.fn.dataTable.tables().forEach(tbl=>$(tbl).DataTable().columns.adjust().draw(false)); }, 310);
                } else {
                    wrapper.setAttribute('style', wrapper.dataset.originalStyle);
                    wrapper.classList.remove('dt-fullscreen');
                    setTimeout(() => { $.fn.dataTable.tables().forEach(tbl=>$(tbl).DataTable().columns.adjust().draw(false)); }, 310);
                }
            }
        });
    }

    // CSV
    if (buttonsConfig.csv) {
        buttons.push({ extend: 'csv', className: 'btn btn-outline-feature', text: '<i class="fa fa-file-csv"></i> CSV' });
    }

    // Colvis
    if (buttonsConfig.colvis) {
        buttons.push({ extend: 'colvis', className: 'btn btn-outline-feature', text: '<i class="fa fa-eye"></i> Columns', columns: ':not(.no-colvis)' });
    }
    

    return buttons;
}


/**
 * ================== 🚀 Init DataTable ==================
 */
function initDataTable(selector, config = {}) {
    const scrollHeight = config.scrollHeight || '500px';

    // Kalau enableDefaultButtons true, ambil tombol sesuai config.buttonsConfig
    if (config.enableDefaultButtons && config.buttonsConfig) {
        config.buttons = [...(config.buttons || []), ...getDefaultButtons(config.buttonsConfig)];
    }

    const domLayout = config.enableSearchHeader
        ? "<'row mb-0 featureDataTable'<'col-md-6 p-0'l><'col-md-6 p-0 text-end'B>>rt<'row mt-0 infoDataTable'<'col-md-5'i><'col-md-7'p>>"
        : "<'row mb-0 featureDataTable'<'col-md-6 p-0'l><'col-md-6 p-0 text-end'B>>rt<'row mt-3'<'col-md-5'i><'col-md-7'p>>";

    const dtInstance = $(selector).DataTable(Object.assign({
        dom: domLayout,
        pageLength: 20,
        lengthMenu: [[20, 100, 200, -1], [20, 100, 200, "All"]],
        scrollX: true,
        scrollY: scrollHeight,
        scrollCollapse: true,
        orderCellsTop: true,
        autoWidth: false,
        order: [[1, 'asc']],
        initComplete: function() {
            const api = this.api();

            // Column search
            if (config.enableSearchHeader) {
                api.columns().every(function(index) {
                    const column = this;
                    const th = $('.filters th').eq(index);
                    const headerTh = $('.data-table thead tr:first-child th').eq(index);

                    if (headerTh.hasClass('no-search')) return;

                    $('<div class="search-wrapper">' +
                        '<input type="text" class="column-search" placeholder="Search '+headerTh.text()+'" />' +
                    '</div>').appendTo(th.empty())
                    .on('keyup change clear', 'input', function() {
                        if (column.search() !== this.value) column.search(this.value).draw();
                    });
                });
            }

            // Adjust columns header-body
            api.columns.adjust().draw(false);

            // Wrap semua tombol jadi Bootstrap btn-group
            const btnContainer = $(api.buttons().container());
            btnContainer.addClass('btn-group m-0');
            btnContainer.find('button').addClass('btn btn-outline-secondary btn-sm');
        }

    }, config));

    return dtInstance;
}


document.getElementById('togglemenu').addEventListener("click", function (event) {
    setTimeout(() => {
        $.fn.dataTable.tables().forEach(function(tbl){
            $(tbl).DataTable().columns.adjust().draw(false);
        });
    }, 300); // delay jika ada animasi
});

document.addEventListener('click', function(e){
    const dropdown = e.target.closest('.dropdown-toggle');
    if(!dropdown) return;

    const menu = dropdown.nextElementSibling; // .dropdown-menu
    if(menu){
        // pindahkan ke body
        document.body.appendChild(menu);

        // set posisi absolute sesuai tombol
        const rect = dropdown.getBoundingClientRect();
        menu.style.position = 'absolute';
        menu.style.top = rect.bottom + 'px';
        menu.style.left = rect.left + 'px';
        menu.style.zIndex = 9999;
    }
});
