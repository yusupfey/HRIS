<x-main-layout>
    <div class="py-12">
        <div>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <section class="section">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                    <h5 class="card-title">Data Izin</h5>
                                    <div class="col-md-4" style="text-align: right;">
                                        <div style="text-align: right;">
                                            <a href="/ajukanizin" class="btn btn-success btn-sm" style="margin-top: 10px"><i class="bx bx-highlight"></i> Izin</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive" style="overflow-x: auto;">
                                    <table class="table table-striped table-border table-collapse" style="border:none" id="datatable">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>start time</th>
                                                <th>end time</th>
                                                <th>Alasan</th>
                                                <th>status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-light">
                                            @foreach ($izin as $izin)
                                            <tr>
                                                <td>{{ $izin->name }}</td>
                                                <td>{{ $izin->start_time }}</td>
                                                <td>{{ $izin->end_time }}</td>
                                                <td>{{ $izin->alasan }}</td>
                                                <td><span class=" badge {{ $izin->status == 1   ? "badge bg-success":"bg-danger"}}">
                                                    {{ $izin->status == 1   ? 'Disetujui':'Belum Disetujui'}}    
                                                </span></td>
                                                <td>
                                                    @if($izin->status == 0)
                                                    <a href="/updateizin/{{$izin->id}}" class="btn btn-warning"><i class="tf-icons bx bx-edit"></i></a>
                                                    <button onclick="modalApprove({{$izin->id}}, 3)" class="btn btn-info"><i class="tf-icons bx bx-info-circle"></i></button>
                                                    <a href="javascript:void(0)" class="btn btn-danger" onclick="confirmDelete({{ $izin->id}})"><i class="tf-icons bx bx-trash"></i></a>
                                                        <form id="delete-form-{{ $izin->id}}" action="/izin/delete/{{ $izin->id }}" method="POST" style="display: none;">@csrf @method('DELETE')
                                                        </form>
                                                        @else
                                                    <button onclick="modalApprove({{$izin->id}}, 3)" class="btn btn-info"><i class="tf-icons bx bx-info-circle"></i></button>
                                                        @endif

                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalApprove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal-xl">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel"><i class="bx bx-book"></i> <span id="title-modal"></span> Persetujuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('/jquery-3.7.1.min.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                pageLength: 10,
                language: {
                    search: "",
                    lengthMenu: "_MENU_",
                    info: "showing _START_ To _END_ Of _TOTAL_ entries",
                    paginate: {
                        next: "next", previous: "previous"
                    }
                }
            });
            
        });
        function modalApprove(id, type, mode=null) {
                switch (type) {
                    case 1://cuti
                        $('#modalApprove h5 #title-modal').html('Cuti')
                        data(id,'cuti', function(response){
                            let cuti = '';
                            $.each(response.cuti, function(x, val){
                            console.log(val);

                                cuti = `
                                    <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                    <input type="hidden" readonly name="jenis_permohonan" value="1">
                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <div class="text-muted" style="font-size:13px; ">Name</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.name}</div>
                                        </div>
                                         <div class="col-6 mb-2">
                                            <div class="text-muted" style="font-size:13px;">Unit</div>
                                            <div style="font-size:13px; font-weight:semibold;">${val.unit}</div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="text-muted" style="font-size:13px; ">Jenis Cuti</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.val_name}</div>
                                        </div>
                                        
                                        <div class="col-6 mb-2">
                                            <div class="text-muted" style="font-size:13px; ">Jumlah Cuti</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.jumlah}</div>
                                        </div>
                                        
                                       <div class="col-6 mb-2">
                                            <div class="text-muted" style="font-size:13px;">Pengganti</div>
                                            <div style="font-size:13px; font-weight:semibold;">
                                                ${val.pengganti_name ?? 'Tanpa Pengganti'}
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="text-muted" style="font-size:13px; ">Keterangan</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.keterangan}</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-muted" style="font-size:13px; ">Approve Pengganti</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.approve_pengganti === undefined ? 'Belum disetujui': 'Telah disetujui'+val.approve_pengganti}</div>
                                        </div>
                                    </div>
                                `;
                            })
                            let approve='<div class="row">';
                            $.each(response.approve, function(x, val){

                                approve += `
                                        <div class="col-4">
                                            <div style="font-size:13px; font-weight:bold;">${val.name}</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.unit}</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.approve_date === null ? '<span class="text-danger">Belum disetujui</span>' : val.approve === 1 ? '<span class="text-success">Telah disetujui ' + val.approve_date +'</span>' : '<div class="badge bg-danger">Tidak disetujui</div>'}</div>
                                        </div>
                                    
                                `;
                            })
                            approve +='</div>';
                            $('#modalApprove .modal-body').html(`
                                ${cuti}
                                <hr/>
                                <i class='bx bx-pencil'  ></i> Persetujuan
                                <hr>
                                ${approve}
                            `)
                        })
                        break;
                        case 3:
                            $('#modalApprove h5 #title-modal').html('Izin')

                            data(id, 'izin', function(res){
                                let izin = '';
                                    $.each(res.izin, function(x, val){
                                        izin = `
                                            <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                            <input type="hidden" readonly name="jenis_permohonan" value="3">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div style="font-size:13px; ">Name</div>
                                                    <div style="font-size:13px;font-weight:bold">${val.name}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div style="font-size:13px; ">Unit</div>
                                                    <div style="font-size:13px;font-weight:bold">${val.unit}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div style="font-size:13px;">Dari</div>
                                                    <div style="font-size:13px;font-weight:bold">${val.start_time}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div style="font-size:13px; ">Sampai</div>
                                                    <div style="font-size:13px;font-weight:bold">${val.end_time}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div style="font-size:13px;">Alasan</div>
                                                    <div style="font-size:13px; font-weight:bold">${val.alasan}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div style="font-size:13px;">NoTelp</div>
                                                    <div style="font-size:13px;font-weight:bold;" >${val.notelpon}</div>
                                                </div>
                                                
                                            </div>
                                        `;
                                    })
                                    let approve='<div class="row">';
                                    $.each(res.approve, function(x, val){
                                        approve += `
                                                <div class="col-4">
                                                    <div style="font-size:13px; font-weight:bold">${val.name}</div>
                                                    <div style="font-size:10px;font-weight:bold">${val.unit}</div>
                                                     <div style="font-size:13px;font-weight:bold">${val.approve_date === null ? 'Belum disetujui' : val.approve === 1 ? 'Telah disetujui ' + val.approve_date : '<div class="badge bg-danger">Tidak disetujui</div>'}</div>
                                                </div>
                                            
                                        `;
                                    })
                                    approve +='</div>';
                                    $('#modalApprove .modal-body').html(`
                                        ${izin}
                                        <hr/>
                                        <i class='bx bx-pencil'  ></i> Persetujuan
                                        <hr>
                                        ${approve}
                                    `)
                            })
                        break;
                        case 2:
                            $('#modalApprove h5 #title-modal').html('Tukar Dinas')
                            data(id, 'ubahjadwal', function(response){
                                let ubahjadwal = '';
                                $.each(response.ubahjadwal, function(x, val){
                                    console.log(val);

                                    ubahjadwal = `
                                        <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                        <input type="hidden" readonly name="jenis_permohonan" value="2">
                                        <div class="row">
                                            <div class="col-6">
                                                <div style="font-size:13px;">Nama Pemohon</div>
                                                <div style="font-size:13px;font-weight:bold">${val.name}</div>
                                            </div>
                                            <div class="col-6">
                                                <div style="font-size:13px;">Unit</div>
                                                <div style="font-size:13px;font-weight:bold">${val.unit}</div>
                                            </div>
                                             <div class="col-6">
                                                <div style="font-size:13px;">Shift Awal</div>
                                                <div style="font-size:13px;font-weight:bold">${val.shift_name}</div>
                                            </div>
                                            <div class="col-6">
                                                <div style="font-size:13px;">Shift Pengganti</div>
                                                <div style="font-size:13px;font-weight:bold">${val.shift_names}</div>
                                            </div>
                                            <div class="col-6">
                                                <div style="font-size:13px;">Tanggal Perubahan</div>
                                                <div style="font-size:13px;font-weight:bold">${val.tanggal_perubahan}</div>
                                            </div>
                                            <div class="col-6">
                                                <div style="font-size:13px; ">Pengganti</div>
                                                <div style="font-size:13px;font-weight:bold">${val.pengganti}</div>
                                            </div>
                                            <div class="col-6">
                                                <div style="font-size:13px; ">Status Persetujuan</div>
                                                <div style="font-size:13px;font-weight:bold">${val.approved_pengganti === undefined ? 'Belum disetujui' : 'Telah disetujui ' + val.approve_status}</div>
                                            </div>
                                        </div>
                                    `;
                                });
                                
                                let approve = '<div class="row">';
                                $.each(response.approve, function(x, val){
                                    approve += `
                                        <div class="col-4">
                                            <div style="font-size:13px; font-weight:bold">${val.name}</div>
                                            <div style="font-size:10px;font-weight:bold">${val.unit}</div>
                                             <div style="font-size:13px;font-weight:bold">${val.approve_date === null ? 'Belum disetujui' : val.approve === 1 ? 'Telah disetujui ' + val.approve_date : '<div class="badge bg-danger">Tidak disetujui</div>'}</div>
                                        </div>
                                    `;
                                });
                                approve += '</div>';

                                $('#modalApprove .modal-body').html(`
                                    ${ubahjadwal}
                                    <hr/>
                                    <i class='bx bx-pencil'  ></i> Persetujuan
                                    <hr>
                                    ${approve}
                                `);
                            });
                            break;
                            case 4:
                            $('#modalApprove h5 #title-modal').html('Sakit')
                            data(id, 'sakit', function(response){
                                let sakit = '';
                                $.each(response.sakit, function(x, val){
                                    console.log(val);

                                    sakit = `
                                        <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                        <input type="hidden" readonly name="jenis_permohonan" value="4">
                                        <div class="row">
                                             <div class="col-6">
                                                <div style="font-size:13px;">Nama</div>
                                                <div style="font-size:13px;font-weight:normal">${val.karyawan_name}</div>
                                            </div>
                                             <div class="col-6">
                                                <div style="font-size:13px;">Unit</div>
                                                <div style="font-size:13px;font-weight:normal">${val.unit_name}</div>
                                            </div>
                                           
                                            <div class="col-6">
                                                <div style="font-size:13px;">tanggal</div>
                                                <div style="font-size:13px;font-weight:normal">${val.tanggal}</div>
                                            </div>
                                           
                                            <div class="col-6">
                                                <div style="font-size:13px;">keterangan</div>
                                                <div style="font-size:13px;font-weight:normal">${val.keterangan}</div>
                                            </div>
                                            <div class="col-6">
                                                <div style="font-size:13px; ">Hari</div>
                                                <div style="font-size:13px;font-weight:normal">${val.days}</div>
                                            </div>
                                             <div class="col-6">
                                                <div style="font-size:13px;">Dokument:</div>
                                                <img src="{{ asset('storage') }}/${val.path}" style="max-width: 80px; cursor: pointer;" onclick="viewImage('{{ asset('storage') }}/${val.path}')">
                                            </div>
                                        </div>
                                    `;
                                });
                                
                                let approve = '<div class="row">';
                                $.each(response.approve, function(x, val){
                                    approve += `
                                        <div class="col-4">
                                            <div style="font-size:13px; font-weight:bold">${val.name}</div>
                                            <div style="font-size:12px;font-weight:normal">${val.unit}</div>
                                            <div style="font-size:13px;font-weight:semibold;">${val.approve_date === null ? '<span class="text-danger">Belum disetujui</span>' : val.approve === 1 ? '<span class="text-success">Telah disetujui ' + val.approve_date +'</span>' : '<div class="badge bg-danger">Tidak disetujui</div>'}</div>

                                        </div>
                                    `;
                                });
                                approve += '</div>';

                                $('#modalApprove .modal-body').html(`
                                    ${sakit}
                                    <hr/>
                                    <i class='bx bx-pencil'  ></i> Persetujuan
                                    <hr>
                                    ${approve}
                                `);
                            });
                            break;

                    default:
                        break;
                }
                $('#modalApprove').modal('show')
                if(mode==='info'){
                    $('#modalApprove .modal-footer').css('display', 'none')

                }else{
                    $('#modalApprove .modal-footer').css('display', 'block')

                }
                function viewImage(path) {
                    Swal.fire({
                        imageUrl: path,
                        imageAlt: 'Dokumen',
                        showCloseButton: true,
                        showConfirmButton: false,
                        width: '100%',
                        height:'100%'
                        
                    });
                    @if(session('success'))
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: '{{ session('success') }}',
                            confirmButtonText: 'OK'
                        });
                    @endif
                }

        }
        function dataizin(id, callback) {
            $.ajax({
                url: "/approve/data/izin",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: 'post',
                data: { 'id': id },
                success: function(res) {
                    callback(res);
                },
            });
        }
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK'
        });
    @endif
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Cancel Pengajuan Izin",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Cancel',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
               
            });
        }
        function data(id,type, callback){
            $.ajax({
                url: "/approve/data/"+type,
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                
                },
                method: 'post',
                data:{'id':id},
                success:function(res){
                    console.log(res);
                    callback(res)
                },
            })
        }
    </script>
    @endsection
</x-main-layout>
