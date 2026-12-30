    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{asset('assets/vendor/nestable/nestable.css')}}">
        
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                background-color: #f4f7fe;
            }

            .main-wrapper {
                min-height: 100vh;
                padding-bottom: 3rem;
            }

            /* --- Card Clean --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            }

            /* --- Nestable Customization (SaaS Look) --- */
            .dd { max-width: 100%; }
            .dd-list { padding-left: 25px; }
            .dd-list.outer { padding-left: 0; }
            
            .dd-item { margin-bottom: 12px; }
            
            /* The Draggable Handle (The Bar) */
            .dd-handle {
                display: flex;
                align-items: center;
                background: #ffffff;
                border: 1px solid #cbd5e1;
                border-radius: 10px;
                padding: 12px 16px;
                color: #334155;
                font-weight: 600;
                font-size: 0.95rem;
                cursor: grab;
                transition: all 0.2s;
                height: auto;
                box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            }
            .dd-handle:hover {
                background: #f8fafc;
                border-color: #94a3b8;
                box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            }
            .dd-handle:active {
                cursor: grabbing;
                background: #eff6ff;
                border-color: #3b82f6;
            }

            /* Customizing the collapse/expand button */
            .dd-item > button {
                margin-top: 10px;
                margin-left: -20px;
                width: 24px;
                height: 24px;
                font-size: 16px;
                color: #64748b;
                background: #f1f5f9;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s;
            }
            .dd-item > button:hover { background: #e2e8f0; color: #0f172a; }

            /* Placeholder when dragging */
            .dd-placeholder {
                background: #f8fafc;
                border: 2px dashed #cbd5e1;
                border-radius: 10px;
                margin-bottom: 12px;
            }
            
            .dd-dragel > .dd-item > .dd-handle {
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                opacity: 0.9;
            }

            /* Action Buttons (Edit/Delete) inside Handle */
            .node-actions {
                position: absolute;
                right: 15px;
                display: flex;
                gap: 8px;
            }
            .btn-node {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: 8px;
                background: #f1f5f9;
                color: #64748b;
                border: 1px solid transparent;
                transition: all 0.2s;
                text-decoration: none;
                z-index: 10;
                cursor: pointer;
            }
            .btn-node:hover {
                background: #ffffff;
                color: #3b82f6;
                border-color: #cbd5e1;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            }

            /* Icon Drag Handle */
            .drag-icon {
                color: #94a3b8;
                margin-right: 12px;
                font-size: 1.2rem;
            }

        </style>
    @endsection

    <div class="py-4 main-wrapper">
        <div class="container-fluid" style="max-width: 1000px; margin: 0 auto;">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">STRUKTUR ORGANISASI</span>
                    <h3 class="fw-bold text-dark mb-1">Manajemen Unit & Hierarki 🏢</h3>
                    <p class="text-muted small mb-0">Atur susunan hirarki unit dengan cara drag-and-drop.</p>
                </div>
                
                <a href="/master/form-input/unit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center">
                    <i class="bx bx-plus me-2 fs-5"></i> Tambah Unit Baru
                </a>
            </div>

            <div class="card p-4 p-md-5">
                
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="bx bx-network-chart text-primary me-2"></i> Susunan Unit</h6>
                    <div id="saveIndicator" class="text-muted small fw-medium" style="display: none;">
                        <span class="spinner-border spinner-border-sm text-primary me-1" role="status"></span> Menyimpan susunan...
                    </div>
                </div>

                <div class="dd" id="nestable-area">
                    <ol class="dd-list outer" id="header-dd-list">
                        <div class="text-center py-5 text-muted">
                            <div class="spinner-border text-primary spinner-border-sm me-2"></div> Memuat struktur unit...
                        </div>
                    </ol>
                </div>
                
            </div>
            
        </div>
    </div>

    @section('jsMaster')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="{{asset('assets/vendor/nestable/jquery.nestable.js')}}"></script>
        
        <script>
            let token = $('meta[name="csrf-token"]').attr('content');

            $(document).ready(function () {
                // Ambil data pertama kali
                getData(); 

                // Event listener saat drag and drop selesai
                $('#nestable-area').on('change', function () {
                    let data = $('.dd').nestable('serialize');
                    let param = JSON.stringify(data);

                    // Tampilkan indikator loading kecil di kanan atas
                    $('#saveIndicator').fadeIn('fast');

                    $.ajax({
                        url: "/master/process/head-unit",
                        method: 'POST',
                        data: { data: param },
                        headers: { 'X-CSRF-TOKEN': token },
                        success: function (res) {
                            console.log('Update sukses:', res);
                            // Sembunyikan indikator
                            setTimeout(() => { 
                                $('#saveIndicator').fadeOut('fast'); 
                            }, 500);
                        },
                        error: function (err) {
                            console.error('Error:', err);
                            $('#saveIndicator').fadeOut('fast');
                            Swal.fire({
                                title: "Gagal!",
                                text: "Terjadi kesalahan saat menyimpan susunan.",
                                icon: "error",
                                borderRadius: "16px"
                            });
                        }
                    });
                });
            });

            // --- FUNGSI RENDER DATA UTAMA (Parent) ---
            function getData() {
                $.ajax({
                    url: "/master/data/unit",
                    method: 'GET',
                    success: function (res) {
                        let html = '';
                        res.forEach(element => {
                            // Render hanya Parent (yang tidak punya parent / id_head_unit = null)
                            if (element.id_head_unit === null) {
                                html += `
                                    <li class="dd-item" data-id="${element.id}">
                                        <div class="dd-handle">
                                            <i class="bx bx-grid-vertical drag-icon"></i>
                                            ${element.name}
                                            
                                            <div class="node-actions" onmousedown="event.stopPropagation();" onclick="event.stopPropagation();">
                                                <a href="/master/form-update/unit/${element.id}" class="btn-node" title="Edit Unit">
                                                    <i class="bx bx-pencil"></i>
                                                </a>
                                            </div>
                                        </div>
                                        
                                        ${getChild(element.id, res)}
                                    </li>
                                `;
                            }
                        });
                        
                        $('#header-dd-list').html(html);

                        // Inisialisasi plugin Nestable
                        $('#nestable-area').nestable({
                            maxDepth: 5, // Batasi kedalaman maksimal (opsional)
                            expandBtnHTML: '<button data-action="expand" type="button"><i class="bx bx-plus"></i></button>',
                            collapseBtnHTML: '<button data-action="collapse" type="button"><i class="bx bx-minus"></i></button>',
                        });
                    },
                    error: function (err) {
                        console.error('Gagal mengambil data:', err);
                        $('#header-dd-list').html('<div class="text-center py-4 text-danger"><i class="bx bx-error-circle"></i> Gagal memuat data dari server.</div>');
                    }
                });
            }

            // --- FUNGSI RENDER REKURSIF (Child) ---
            function getChild(parentId, allData) {
                let list = '';
                let hasChild = false;

                $.each(allData, function (x, val) {
                    if (val.id_head_unit === parentId) {
                        if (!hasChild) {
                            list += '<ol class="dd-list">';
                            hasChild = true;
                        }
                        
                        list += `
                            <li class="dd-item" data-id="${val.id}">
                                <div class="dd-handle">
                                    <i class="bx bx-grid-vertical drag-icon"></i>
                                    ${val.name}
                                    
                                    <div class="node-actions" onmousedown="event.stopPropagation();" onclick="event.stopPropagation();">
                                        <a href="/master/form-update/unit/${val.id}" class="btn-node" title="Edit Unit">
                                            <i class="bx bx-pencil"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                ${getChild(val.id, allData)}
                            </li>
                        `;
                    }
                });
                
                if (hasChild) {
                    list += '</ol>';
                }
                
                return list;
            }

        </script>
    @endsection