<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body {
                background-color: #f4f7fe;
                font-family: 'Plus Jakarta Sans', sans-serif !important;
            }
            .dashboard-container { padding: 2rem 0; }

            /* --- Card Container --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
                overflow: hidden;
            }

            /* --- Calendar Grid System --- */
            .calendar-wrapper { min-width: 800px; /* Force horizontal scroll on mobile */ }
            .calendar-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                border-top: 1px solid #e2e8f0;
                border-left: 1px solid #e2e8f0;
                background-color: #f8fafc;
            }
            .calendar-header-cell {
                padding: 1rem 0.5rem;
                text-align: center;
                font-weight: 700;
                font-size: 0.85rem;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                border-right: 1px solid #e2e8f0;
                border-bottom: 1px solid #e2e8f0;
                background-color: #ffffff;
            }
            .calendar-cell {
                min-height: 120px;
                background-color: #ffffff;
                border-right: 1px solid #e2e8f0;
                border-bottom: 1px solid #e2e8f0;
                padding: 0.5rem;
                transition: background-color 0.2s;
            }
            .calendar-cell:hover { background-color: #f8fafc; }
            
            /* Tanggal bulan lalu/depan */
            .calendar-cell.empty { background-color: #f1f5f9; } 
            .calendar-cell.empty .date-number { color: #cbd5e1; font-weight: 500; } 
            
            /* --- Date Number --- */
            .date-number {
                display: flex; justify-content: space-between; align-items: center;
                font-size: 0.95rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;
            }
            .calendar-cell.today { background-color: #eff6ff; }
            .calendar-cell.today .date-number span.num {
                background-color: #2563eb; color: #ffffff; width: 28px; height: 28px;
                display: flex; align-items: center; justify-content: center; border-radius: 50%;
            }

            /* --- Event Pill (Badge Cuti) --- */
            .event-pill {
                display: flex; align-items: center; gap: 6px;
                padding: 4px 8px; border-radius: 6px;
                font-size: 0.75rem; font-weight: 600;
                margin-bottom: 4px; cursor: pointer;
                border: 1px solid transparent;
                transition: transform 0.1s;
                white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            }
            .event-pill:hover { transform: scale(1.02); filter: brightness(0.95); }
            
            /* Warna khusus berdasarkan Unit/Divisi agar mudah dibedakan */
            .pill-it { background-color: #dcfce7; color: #16a34a; border-color: #bbf7d0; }
            .pill-hr { background-color: #f3e8ff; color: #9333ea; border-color: #e9d5ff; }
            .pill-finance { background-color: #dbeafe; color: #2563eb; border-color: #bfdbfe; }
            .pill-marketing { background-color: #ffedd5; color: #ea580c; border-color: #fed7aa; }
            .pill-default { background-color: #f1f5f9; color: #475569; border-color: #e2e8f0; }

            .avatar-xs {
                width: 18px; height: 18px; border-radius: 50%; background-color: rgba(0,0,0,0.1);
                display: inline-flex; align-items: center; justify-content: center; font-size: 0.6rem;
            }

            /* Filters */
            .filter-select { border-radius: 10px; border: 1px solid #cbd5e1; padding: 0.5rem 1rem; color: #334155; font-weight: 500; outline: none; }
            .filter-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
            
            /* Loading State */
            .loading-container { grid-column: span 7; text-align: center; padding: 4rem 0; background: #fff; }
        </style>
    @endsection

    <div class="dashboard-container container-pluid" style="max-width: 1400px; margin: 0 auto;">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">MONITORING</span>
                <h3 class="fw-bold text-dark mb-1">Kalender Cuti Karyawan 🗓️</h3>
                <p class="text-muted small mb-0">Pantau jadwal cuti yang telah disetujui untuk mencegah bentrok jadwal.</p>
            </div>

            <div class="d-flex gap-2">
                <select class="filter-select" id="filterDivisi" onchange="fetchCalendarData()">
                    <option value="">Semua Divisi</option>
                    <option value="IT">IT & Engineering</option>
                    <option value="HR">Human Resources</option>
                    <option value="Finance">Finance</option>
                </select>
                
                <select class="filter-select bg-white" id="filterBulan" onchange="fetchCalendarData()">
                    <option value="1">Januari</option>
                    <option value="2">Februari</option>
                    <option value="3">Maret</option>
                    <option value="4">April</option>
                    <option value="5">Mei</option>
                    <option value="6">Juni</option>
                    <option value="7">Juli</option>
                    <option value="8">Agustus</option>
                    <option value="9">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>

                <select class="filter-select bg-white" id="filterTahun" onchange="fetchCalendarData()">
                    </select>
                
                <button class="btn btn-primary rounded-3 px-3 fw-bold shadow-sm d-flex align-items-center" onclick="fetchCalendarData()">
                    <i class="bx bx-refresh me-1"></i> Segarkan
                </button>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card-clean p-3 d-flex align-items-center gap-3 border-start border-primary border-4">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle"><i class="bx bx-user-check fs-4"></i></div>
                    <div>
                        <h4 class="fw-bold text-dark mb-0" id="summaryHariIni">-</h4>
                        <span class="text-muted small fw-medium">Sedang cuti HARI INI</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-clean p-3 d-flex align-items-center gap-3 border-start border-success border-4">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle"><i class="bx bx-calendar-event fs-4"></i></div>
                    <div>
                        <h4 class="fw-bold text-dark mb-0" id="summaryBulanIni">-</h4>
                        <span class="text-muted small fw-medium">Total  cuti BULAN INI</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-clean p-3 d-flex align-items-center gap-3 border-start border-danger border-4">
                    <div class="bg-success bg-opacity-10 text-danger p-3 rounded-circle"><i class="bx bx-calendar-event fs-4"></i></div>
                    <div>
                        <h4 class="fw-bold text-dark mb-0" id="BelumApproveBulanIni">-</h4>
                        <span class="text-muted small fw-medium">Total cuti Belum di approve</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-clean">
            <div class="table-responsive">
                <div class="calendar-wrapper">
                    <div class="calendar-grid" id="calendarGrid">
                        </div>
                </div>
            </div>
        </div>
    </div>

    @section('js')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            $(document).ready(function() {
                // 1. Setup Dropdown Tahun & Bulan (Set Default ke Hari Ini)
                const currentDate = new Date();
                const currentYear = currentDate.getFullYear();
                const currentMonth = currentDate.getMonth() + 1; // JS month is 0-indexed

                for (let y = currentYear - 1; y <= currentYear + 2; y++) {
                    $('#filterTahun').append(new Option(y, y, false, y === currentYear));
                }
                $(`#filterBulan option[value="${currentMonth}"]`).prop('selected', true);

                // 2. Load Data Pertama Kali
                fetchCalendarData();
            });

            // --- Fungsi Simulasi AJAX ---
            function fetchCalendarData() {
                let month = parseInt($('#filterBulan').val());
                let year = parseInt($('#filterTahun').val());
                let divisi = $('#filterDivisi').val();

                // Munculkan Loading
                $('#calendarGrid').html(`
                    <div class="loading-container">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <h6 class="text-muted">Mencari data cuti...</h6>
                    </div>
                `);

                $.ajax({
                    url: '/monitoring/cuti/data',
                    headers:{ 'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content') },
                    method: 'GET',
                    data: { month: month, year: year, divisi: divisi },
                    success: function(response) {
                        console.log(response);
                        
                        renderCalendar(year, month, response);
                    }
                });

            }

            // --- Fungsi Inti: Menggambar Grid Kalender ---
            function renderCalendar(year, month, cutiData) {
                // JS Month 0-11
                const jsMonth = month - 1;
                
                // Cari hari pertama di bulan ini (0 = Minggu, 1 = Senin, ... 6 = Sabtu)
                let firstDay = new Date(year, jsMonth, 1).getDay();
                // Ubah format agar Senin = 0, Minggu = 6 (karena kalender kita dimulai Senin)
                let startDay = firstDay === 0 ? 6 : firstDay - 1;

                // Jumlah hari di bulan ini & bulan sebelumnya
                const daysInMonth = new Date(year, jsMonth + 1, 0).getDate();
                const daysInPrevMonth = new Date(year, jsMonth, 0).getDate();

                const today = new Date();
                let html = '';

                // 1. Gambar Header Hari (Senin - Minggu)
                html += `
                    <div class="calendar-header-cell">Senin</div>
                    <div class="calendar-header-cell">Selasa</div>
                    <div class="calendar-header-cell">Rabu</div>
                    <div class="calendar-header-cell">Kamis</div>
                    <div class="calendar-header-cell">Jumat</div>
                    <div class="calendar-header-cell text-danger">Sabtu</div>
                    <div class="calendar-header-cell text-danger">Minggu</div>
                `;

                // 2. Gambar Tanggal Abu-abu dari Bulan Sebelumnya
                for (let i = 0; i < startDay; i++) {
                    const prevDate = daysInPrevMonth - startDay + i + 1;
                    html += `
                        <div class="calendar-cell empty">
                            <div class="date-number"><span class="num">${prevDate}</span></div>
                        </div>`;
                }

                // Hitungan untuk Summary
                let countHariIni = 0;
                let countBulanIni = 0;
                let countBelumApprove = 0;

                // hitung data belumapprove
                if (cutiData.length) {
                    cutiData.forEach(evt => {
                        let isApprove = evt.status === 1 ? true : false;
                        if(!isApprove){
                            countBelumApprove = countBelumApprove + 1
                            console.log('approce ',countBelumApprove);
                        }
                    });
                }
                // 3. Gambar Tanggal Bulan Aktif
                for (let i = 1; i <= daysInMonth; i++) {
                    const strDate = String(i).padStart(2, '0');
                    const strMonth = String(month).padStart(2, '0');
                    const currentDateStr = `${year}-${strMonth}-${strDate}`;
                    
                    const isToday = (today.getDate() === i && today.getMonth() === jsMonth && today.getFullYear() === year);
                    
                    const dayOfWeek = (startDay + i - 1) % 7;
                    const isWeekend = (dayOfWeek === 5 || dayOfWeek === 6);

                    let cellClass = 'calendar-cell';
                    if (isToday) cellClass += ' today';
                    if (isWeekend) cellClass += ' text-danger';

                    let dateSpan = `<span class="num">${i}</span>`;
                    if (isToday) {
                        dateSpan += ` <span class="badge bg-primary rounded-pill" style="font-size: 0.6rem;">Hari Ini</span>`;
                    }

                    let eventsHtml = '';
                    
                    // 🔥 FIX DISINI
                    // console.log(cutiData[currentDateStr]);
                    // console.log(cutiData);
                    if (cutiData.length) {
                        countBulanIni = cutiData.length;
                        // if (isToday) countHariIni = cutiData.length;

                        cutiData.forEach(evt => {
                            let isApprove = evt.status === 1 ? true : false;
                            let tgl = evt.tanggal ? evt.tanggal.split(' ')[0] : null;
                            
                            if(currentDateStr === tgl){
                                eventsHtml += `
                                    <div class="event-pill ${isApprove? "pill-it":"pill-marketing"}" title="${evt.employee.name} (${evt.employee.unit.name})">
                                        ${evt.employee.name} <br/> ${evt.employee.unit.name}
                                    </div>
                                `;
                            }else{
                                eventsHtml +=''
                            }
                        });
                    }

                    html += `
                        <div class="${cellClass}">
                            <div class="date-number">${dateSpan}</div>
                            ${eventsHtml}
                        </div>
                    `;
                }

                // 4. Gambar Tanggal Abu-abu untuk Bulan Selanjutnya (Agar grid genap)
                const totalCellsRendered = startDay + daysInMonth;
                const remainingCells = (7 - (totalCellsRendered % 7)) % 7;
                
                if (remainingCells > 0 && remainingCells < 7) {
                    for (let i = 1; i <= remainingCells; i++) {
                        html += `
                            <div class="calendar-cell empty">
                                <div class="date-number"><span class="num">${i}</span></div>
                            </div>`;
                    }
                }

                // Terapkan HTML ke Grid & Update Summary Cards
                $('#calendarGrid').html(html);
                $('#summaryHariIni').text(`${countHariIni} Orang`);
                $('#summaryBulanIni').text(`${countBulanIni}`);
                $('#BelumApproveBulanIni').text(`${countBelumApprove}`);
            }
        </script>
    @endsection
</x-main-layout>