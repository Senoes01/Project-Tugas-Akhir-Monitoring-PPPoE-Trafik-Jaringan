<!--   Core JS Files   -->
<script src="{{ asset('template-dashboard') }}/assets/js/core/jquery.3.2.1.min.js"></script>
<script src="{{ asset('template-dashboard') }}/assets/js/core/popper.min.js"></script>
<script src="{{ asset('template-dashboard') }}/assets/js/core/bootstrap.min.js"></script>

<!-- jQuery UI -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

<!-- jQuery Scrollbar -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>


<!-- Chart JS -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/chart.js/chart.min.js"></script>

<!-- jQuery Sparkline -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

<!-- Chart Circle -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/chart-circle/circles.min.js"></script>

<!-- Datatables -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/datatables/datatables.min.js"></script>

<!-- Bootstrap Notify -->
{{-- <script src="{{ asset('template-dashboard') }}/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script> --}}

<!-- jQuery Vector Maps -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/jqvmap/jquery.vmap.min.js"></script>
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

<!-- Sweet Alert -->
<script src="{{ asset('template-dashboard') }}/assets/js/plugin/sweetalert/sweetalert.min.js"></script>

<!-- Atlantis JS -->
<script src="{{ asset('template-dashboard') }}/assets/js/atlantis.min.js"></script>

<!-- Atlantis DEMO methods, don't include it in your project! -->
<script src="{{ asset('template-dashboard') }}/assets/js/setting-demo.js"></script>
<script src="{{ asset('template-dashboard') }}/assets/js/demo.js"></script>
<script>
    Circles.create({
        id:'circles-1',
        radius:45,
        value:60,
        maxValue:100,
        width:7,
        text: 5,
        colors:['#f1f1f1', '#FF9E27'],
        duration:400,
        wrpClass:'circles-wrp',
        textClass:'circles-text',
        styleWrapper:true,
        styleText:true
    })

    Circles.create({
        id:'circles-2',
        radius:45,
        value:70,
        maxValue:100,
        width:7,
        text: 36,
        colors:['#f1f1f1', '#2BB930'],
        duration:400,
        wrpClass:'circles-wrp',
        textClass:'circles-text',
        styleWrapper:true,
        styleText:true
    })

    Circles.create({
        id:'circles-3',
        radius:45,
        value:40,
        maxValue:100,
        width:7,
        text: 12,
        colors:['#f1f1f1', '#F25961'],
        duration:400,
        wrpClass:'circles-wrp',
        textClass:'circles-text',
        styleWrapper:true,
        styleText:true
    })

    var totalIncomeChart = document.getElementById('totalIncomeChart').getContext('2d');

    var mytotalIncomeChart = new Chart(totalIncomeChart, {
        type: 'bar',
        data: {
            labels: ["S", "M", "T", "W", "T", "F", "S", "S", "M", "T"],
            datasets : [{
                label: "Total Income",
                backgroundColor: '#ff9e27',
                borderColor: 'rgb(23, 125, 255)',
                data: [6, 4, 9, 5, 4, 6, 4, 3, 8, 10],
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                display: false,
            },
            scales: {
                yAxes: [{
                    ticks: {
                        display: false //this will remove only the label
                    },
                    gridLines : {
                        drawBorder: false,
                        display : false
                    }
                }],
                xAxes : [ {
                    gridLines : {
                        drawBorder: false,
                        display : false
                    }
                }]
            },
        }
    });

    $('#lineChart').sparkline([105,103,123,100,95,105,115], {
        type: 'line',
        height: '70',
        width: '100%',
        lineWidth: '2',
        lineColor: '#ffa534',
        fillColor: 'rgba(255, 165, 52, .14)'
    });

</script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Sukses!',
            text: '{{ session('success') }}',
            timer: 2500,
            showConfirmButton: false
        });
    @elseif(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif
</script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin hapus client?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Sukses!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    @elseif(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif
</script>
<script>
    function removeActive(id) {
        Swal.fire({
            title: 'Putuskan koneksi aktif?',
            text: "User akan terdiskonek dari jaringan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, putuskan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('remove-active-' + id).submit();
            }
        });
    }
</script>
<script>
        function fetchCpuLoad() {
        $.get('/cpu-load', function(data) {
            if (data.cpu !== null) {
                $('#cpu').text(data.cpu + '%');
            } else {
                $('#cpu').text('Error');
            }
            if (data.uptime !== null) {
                $('#uptime').text(data.uptime);
            } else {
                $('#uptime').text('Error');
            }
            if (data.free_hdd !== null) {
            $('#freeHdd').text(data.free_hdd);
            } else {
            $('#freeHdd').text('Error');
            }
            if (data.total_hdd !== null) {
            $('#totalHdd').text(data.total_hdd);
            } else {
            $('#totalHdd').text('Error');
            }
        }).fail(function() {
            $('#cpu').text('Error');
            $('#uptime').text('Error');
            $('#freeHdd').text('Error');
            $('#totalHdd').text('Error');

        });
    }
    fetchCpuLoad();
    setInterval(fetchCpuLoad, 1000);
</script>
<script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
        var filter = this.value.toLowerCase();
        var table = document.getElementById("pppoeSecretsTable");
        var rows = table.querySelectorAll("tbody tr:not(.no-data-row)");
        var noDataRow = table.querySelector(".no-data-row");

        var visibleRows = 0;
        rows.forEach(function (row) {
            var text = row.textContent.toLowerCase();
            var show = text.includes(filter);
            row.style.display = show ? "" : "none";
            if (show) visibleRows++;
        });

        if (noDataRow) {
            noDataRow.style.display = visibleRows === 0 ? "" : "none";
        }
    });
</script>
<script>
    // Fungsi polling log tiap 1 detik
    setInterval(() => {
        fetch("/simpan-log")
            .then(response => response.json())
            .then(data => {
                console.log("Log terbaru berhasil disimpan:", data);
            })
            .catch(error => {
                console.error("Gagal ambil log:", error);
            });
    }, 1000); // 1000 ms = 1 detik
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#pppoeActiveTable').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari total _MAX_ data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Berikutnya",
                    "previous": "Sebelumnya"
                }
            },
            "pageLength": 5,
            "lengthMenu": [5, 10, 25, 50, 100],
            "responsive": true,
        });
    });
</script>
<script>
    $(document).ready(function () {
        $('#pppoeSecretsTable').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari total _MAX_ data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Berikutnya",
                    "previous": "Sebelumnya"
                }
            },
            "pageLength": 5,
            "lengthMenu": [5, 10, 25, 50, 100],
            "responsive": true,
        });
    });
</script>
<script>
function toggleLocalInput(select) {
    const manualInput = document.getElementById('manual-local');
    if (select.value === 'manual') {
        manualInput.style.display = 'block';
        manualInput.name = "local_address_manual";
        select.name = "local_address_select";
    } else {
        manualInput.style.display = 'none';
        manualInput.value = "";
    }
}
</script>
<script>
function toggleRemoteInput(select) {
    const manualInput = document.getElementById('manual-remote');
    if (select.value === 'manual') {
        manualInput.style.display = 'block';
        manualInput.name = "remote_address_manual";
        select.name = "remote_address_select";
    } else {
        manualInput.style.display = 'none';
        manualInput.value = "";
    }
}
</script>
<script>
    function toggleManualInput(select) {
        let manualInput = document.getElementById('manual-limit');

        if (select.value === 'manual') {
            manualInput.style.display = 'block';
            manualInput.setAttribute('name', 'rate_limit');
            select.removeAttribute('name');
        } else {
            manualInput.style.display = 'none';
            manualInput.removeAttribute('name');
            select.setAttribute('name', 'rate_limit');
        }
    }
    </script>
<script>











