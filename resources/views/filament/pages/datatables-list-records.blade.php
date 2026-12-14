<x-filament-panels::page>
    @php
        $resourceKey = $this->getDataTableResourceKey();
        $columns = $this->getDataTableColumns();
        $defaultOrder = $this->getDataTableDefaultOrder();
        $dataUrl = route('admin.datatables.data', ['resource' => $resourceKey]);
        $bulkDeleteUrl = route('admin.datatables.bulk-delete', ['resource' => $resourceKey]);
        $actionBaseUrl = url('/admin/datatables/' . $resourceKey);
    @endphp

    <div
        wire:ignore
        x-data="adminDataTable({
            resourceKey: @js($resourceKey),
            dataUrl: @js($dataUrl),
            bulkDeleteUrl: @js($bulkDeleteUrl),
            actionBaseUrl: @js($actionBaseUrl),
            columns: @js($columns),
            defaultOrder: @js($defaultOrder),
            csrfToken: @js(csrf_token()),
            livewireId: @js($this->getId()),
        })"
        x-init="init()"
        class="fi-ta rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-4"
    >
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    x-show="selectedIds.length > 0"
                    x-cloak
                    @click="bulkDelete()"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-red-500 transition"
                >
                    <span>Hapus Terpilih (<span x-text="selectedIds.length"></span>)</span>
                </button>
            </div>
            <div x-show="statusMessage" x-cloak class="text-xs font-medium text-emerald-600 dark:text-emerald-400" x-text="statusMessage"></div>
        </div>

        <div class="overflow-x-auto">
            <table :id="tableId" class="display w-full text-sm" style="width: 100%">
                <thead>
                    <tr>
                        <th class="w-8 text-center">
                            <input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300 text-amber-600 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-800" />
                        </th>
                        @foreach ($columns as $col)
                            <th>{{ $col['title'] }}</th>
                        @endforeach
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    @once
        <style>
            .dt-container .dt-length select,
            .dt-container .dt-search input {
                border-radius: 0.5rem;
                border: 1px solid rgb(209 213 219);
                padding: 0.35rem 0.65rem;
                font-size: 0.875rem;
                background-color: #fff;
            }
            .dark .dt-container .dt-length select,
            .dark .dt-container .dt-search input {
                border-color: rgb(55 65 81);
                background-color: rgb(31 41 55);
                color: rgb(243 244 246);
            }
            .dark .dt-container,
            .dark .dt-container .dt-info,
            .dark .dt-container .dt-length label,
            .dark .dt-container .dt-search label {
                color: rgb(209 213 219);
            }
            .dark table.dataTable thead th,
            .dark table.dataTable thead td {
                border-bottom-color: rgb(55 65 81) !important;
                color: rgb(243 244 246);
            }
            .dark table.dataTable tbody td {
                border-top-color: rgb(31 41 55) !important;
                color: rgb(229 231 235);
            }
            .dark .dt-container .dt-paging .dt-paging-button {
                color: rgb(209 213 219) !important;
            }
            .dark .dt-container .dt-paging .dt-paging-button.current {
                background: rgb(245 158 11 / 0.2) !important;
                border-color: rgb(245 158 11 / 0.5) !important;
                color: rgb(251 191 36) !important;
            }
        </style>

        <script>
            window.__loadDataTablesAssets = window.__loadDataTablesAssets || function () {
                if (window.__dtAssetsPromise) {
                    return window.__dtAssetsPromise;
                }

                window.__dtAssetsPromise = new Promise((resolve, reject) => {
                    const loadCss = (href) => {
                        if (document.querySelector(`link[href="${href}"]`)) {
                            return;
                        }
                        const link = document.createElement('link');
                        link.rel = 'stylesheet';
                        link.href = href;
                        document.head.appendChild(link);
                    };

                    const loadScript = (src) => new Promise((res, rej) => {
                        if (document.querySelector(`script[src="${src}"]`)) {
                            res();
                            return;
                        }
                        const script = document.createElement('script');
                        script.src = src;
                        script.onload = res;
                        script.onerror = rej;
                        document.head.appendChild(script);
                    });

                    loadCss('https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css');

                    const ensureJquery = window.jQuery
                        ? Promise.resolve()
                        : loadScript('https://code.jquery.com/jquery-3.7.1.min.js');

                    ensureJquery
                        .then(() => window.jQuery?.fn?.DataTable
                            ? Promise.resolve()
                            : loadScript('https://cdn.datatables.net/2.1.8/js/dataTables.min.js'))
                        .then(resolve)
                        .catch(reject);
                });

                return window.__dtAssetsPromise;
            };

            window.adminDataTable = function (config) {
                return {
                    tableId: 'admin-dt-' + config.resourceKey,
                    dt: null,
                    selectedIds: [],
                    statusMessage: '',

                    async init() {
                        await window.__loadDataTablesAssets();

                        const $table = window.jQuery('#' + this.tableId);
                        if (window.jQuery.fn.DataTable.isDataTable($table)) {
                            $table.DataTable().destroy();
                        }

                        const dtColumns = [
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                className: 'text-center',
                                render: (data, type, row) => {
                                    const checked = this.selectedIds.includes(row.id) ? 'checked' : '';
                                    return `<input type="checkbox" class="dt-row-select rounded border-gray-300 text-amber-600 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-800" value="${row.id}" ${checked} />`;
                                },
                            },
                            ...config.columns.map((col) => ({
                                data: col.data,
                                name: col.name || col.data,
                                orderable: !!col.orderable,
                                searchable: !!col.searchable,
                            })),
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                className: 'text-right whitespace-nowrap',
                                render: (data, type, row) => this.renderActions(row),
                            },
                        ];

                        this.dt = $table.DataTable({
                            processing: true,
                            serverSide: true,
                            ajax: {
                                url: config.dataUrl,
                                type: 'GET',
                            },
                            columns: dtColumns,
                            order: [config.defaultOrder],
                            pageLength: 10,
                            lengthMenu: [10, 25, 50, 100],
                            language: {
                                search: 'Cari:',
                                lengthMenu: 'Tampilkan _MENU_ data',
                                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                                infoEmpty: 'Tidak ada data',
                                infoFiltered: '(difilter dari _MAX_ total data)',
                                zeroRecords: 'Data tidak ditemukan',
                                processing: 'Memuat...',
                            },
                        });

                        $table.on('change', '.dt-row-select', (e) => {
                            const id = Number(e.target.value) || e.target.value;
                            if (e.target.checked) {
                                if (!this.selectedIds.includes(id)) {
                                    this.selectedIds.push(id);
                                }
                            } else {
                                this.selectedIds = this.selectedIds.filter((item) => item !== id);
                            }
                        });

                        $table.on('click', '.dt-action-btn', (e) => {
                            const btn = e.currentTarget;
                            const id = btn.dataset.id;
                            const type = btn.dataset.type;

                            if (type === 'action') {
                                const action = btn.dataset.action;
                                const confirmMsg = btn.dataset.confirm;
                                if (confirmMsg && !window.confirm(confirmMsg)) {
                                    return;
                                }
                                this.runRowAction(id, action);
                            } else if (type === 'livewire') {
                                const method = btn.dataset.method;
                                const actionName = btn.dataset.actionName;
                                const lw = window.Livewire?.find(config.livewireId);
                                if (lw) {
                                    lw.call(method, actionName, id);
                                }
                            }
                        });

                        window.addEventListener('close-modal', () => {
                            if (this.dt) {
                                this.dt.ajax.reload(null, false);
                            }
                        });
                    },

                    renderActions(row) {
                        const actions = row._actions || [];
                        const variantClasses = {
                            primary: 'bg-amber-500/10 text-amber-600 hover:bg-amber-500/20 dark:text-amber-400',
                            danger: 'bg-red-500/10 text-red-600 hover:bg-red-500/20 dark:text-red-400',
                            success: 'bg-emerald-500/10 text-emerald-600 hover:bg-emerald-500/20 dark:text-emerald-400',
                            gray: 'bg-gray-500/10 text-gray-700 hover:bg-gray-500/20 dark:text-gray-300',
                        };

                        return actions.map((item) => {
                            const cls = variantClasses[item.variant || 'gray'] || variantClasses.gray;
                            const baseCls = `inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold transition mr-1 ${cls}`;

                            if (item.type === 'link') {
                                return `<a href="${item.url}" class="${baseCls}">${this.escapeHtml(item.label)}</a>`;
                            }

                            if (item.type === 'livewire') {
                                return `<button type="button" class="dt-action-btn ${baseCls}" data-type="livewire" data-id="${row.id}" data-method="${item.method}" data-action-name="${item.actionName}">${this.escapeHtml(item.label)}</button>`;
                            }

                            return `<button type="button" class="dt-action-btn ${baseCls}" data-type="action" data-id="${row.id}" data-action="${item.action}" data-confirm="${this.escapeHtml(item.confirm || '')}">${this.escapeHtml(item.label)}</button>`;
                        }).join('');
                    },

                    toggleAll(event) {
                        const checked = event.target.checked;
                        const checkboxes = document.querySelectorAll(`#${this.tableId} .dt-row-select`);
                        checkboxes.forEach((cb) => {
                            cb.checked = checked;
                            const id = Number(cb.value) || cb.value;
                            if (checked && !this.selectedIds.includes(id)) {
                                this.selectedIds.push(id);
                            } else if (!checked) {
                                this.selectedIds = this.selectedIds.filter((item) => item !== id);
                            }
                        });
                    },

                    async runRowAction(id, action) {
                        const response = await fetch(`${config.actionBaseUrl}/${id}/action/${action}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': config.csrfToken,
                                'Accept': 'application/json',
                            },
                        });

                        const result = await response.json();
                        if (response.ok) {
                            this.notify(result.message || 'Berhasil.');
                            this.dt.ajax.reload(null, false);
                        } else {
                            this.notify(result.message || 'Terjadi kesalahan.', true);
                        }
                    },

                    async bulkDelete() {
                        if (!this.selectedIds.length) {
                            return;
                        }
                        if (!window.confirm(`Hapus ${this.selectedIds.length} data terpilih?`)) {
                            return;
                        }

                        const response = await fetch(config.bulkDeleteUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ ids: this.selectedIds }),
                        });

                        const result = await response.json();
                        if (response.ok) {
                            this.selectedIds = [];
                            this.notify(result.message || 'Data berhasil dihapus.');
                            this.dt.ajax.reload(null, false);
                        } else {
                            this.notify(result.message || 'Gagal menghapus data.', true);
                        }
                    },

                    notify(message, isError = false) {
                        this.statusMessage = message;
                        if (window.FilamentNotification) {
                            const n = new window.FilamentNotification().title(message);
                            isError ? n.danger().send() : n.success().send();
                        }
                        setTimeout(() => {
                            this.statusMessage = '';
                        }, 4000);
                    },

                    escapeHtml(text) {
                        const div = document.createElement('div');
                        div.textContent = String(text);
                        return div.innerHTML;
                    },
                };
            };
        </script>
    @endonce
</x-filament-panels::page>
