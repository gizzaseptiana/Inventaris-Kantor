<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            Transaksi Barang Keluar
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white rounded-xl shadow-lg p-6">

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-2xl font-bold text-gray-700">
                        Data Barang Keluar
                    </h3>
                    <button
                        id="btnTambah"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                        + Tambah Barang Keluar
                    </button>
                </div>

                {{-- Search --}}
                <div class="mb-5">
                    <input
                        type="text"
                        id="searchBarangKeluar"
                        placeholder="Cari kode atau nama barang..."
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                {{-- Loading Indicator --}}
                <div id="loadingIndicator" class="hidden text-center py-4">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <p class="text-gray-500 mt-2">Memuat data...</p>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3 text-center w-16">No</th>
                                <th class="border p-3 text-center w-32">Tanggal</th>
                                <th class="border p-3 text-center w-24">Kode</th>
                                <th class="border p-3">Nama Barang</th>
                                <th class="border p-3">Kategori</th>
                                <th class="border p-3 text-center w-20">Jumlah</th>
                                <th class="border p-3 text-center w-24">Satuan</th>
                                <th class="border p-3">Keterangan</th>
                                <th class="border p-3 text-center w-56">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="barangKeluarBody">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div
        id="modalBarangKeluar"
        class="fixed inset-0 bg-black/40 hidden justify-center items-start pt-10 overflow-y-auto z-50">

        <div class="bg-white w-full max-w-xl rounded-xl p-6 max-h-[90vh] overflow-y-auto">
            <h2 id="modalTitle" class="text-xl font-bold mb-5">
                Tambah Barang Keluar
            </h2>

            <input type="hidden" id="transaksi_id">

            <div class="space-y-4">
                <div>
                    <label class="font-semibold">Barang</label>
                    <select
                        id="barang_id"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                        <option value="">Pilih Barang</option>
                        @foreach($barangs as $barang)
                            <option
                                value="{{ $barang->id }}"
                                data-kode="{{ $barang->kode_barang }}"
                                data-stok="{{ $barang->stok }}"
                                data-kategori="{{ $barang->kategori->nama_kategori ?? '-' }}"
                                data-satuan="{{ $barang->satuan }}">
                                {{ $barang->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    <small id="errorBarang" class="text-red-500"></small>
                </div>

                <div>
                    <label class="font-semibold">Kode Barang</label>
                    <input
                        id="kode_barang"
                        readonly
                        class="w-full bg-gray-100 border rounded-lg px-3 py-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">Kategori</label>
                    <input
                        id="kategori"
                        readonly
                        class="w-full bg-gray-100 border rounded-lg px-3 py-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">Satuan</label>
                    <input
                        id="satuan"
                        readonly
                        class="w-full bg-gray-100 border rounded-lg px-3 py-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">Stok Saat Ini</label>
                    <input
                        id="stok_sekarang"
                        readonly
                        class="w-full bg-gray-100 border rounded-lg px-3 py-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">Tanggal</label>
                    <input
                        type="date"
                        id="tanggal"
                        value="{{ date('Y-m-d') }}"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">Jumlah Keluar</label>
                    <input
                        type="number"
                        id="jumlah"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                    <small id="errorJumlah" class="text-red-500"></small>
                </div>

                <div>
                    <label class="font-semibold">Keterangan</label>
                    <textarea
                        id="keterangan"
                        class="w-full border rounded-lg px-3 py-2 mt-1"
                        rows="2"></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button
                    id="btnBatal"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    Batal
                </button>
                <button
                    id="btnSimpan"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </div>
        </div>
    </div>

    {{-- Script --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // ==========================
        // ROUTE
        // ==========================
        const baseUrl = "{{ url('/') }}";
        const urlData = "{{ route('barang-keluar.data') }}";
        const urlSearch = "{{ route('barang-keluar.search') }}";
        const urlStore = "{{ route('barang-keluar.store') }}";
        const urlEdit = "{{ route('barang-keluar.edit', ['barangKeluar' => ':id']) }}";

        // ==========================
        // AMBIL DATA BARANG
        // ==========================
        function getDataBarang() {
            let selected = $("#barang_id option:selected");
            let kode = selected.data('kode') || '';
            let stok = selected.data('stok') || 0;
            let kategori = selected.data('kategori') || '-';
            let satuan = selected.data('satuan') || '';

            $("#kode_barang").val(kode);
            $("#stok_sekarang").val(stok);
            $("#kategori").val(kategori);
            $("#satuan").val(satuan);
        }

        // ==========================
        // RESET FORM
        // ==========================
        function resetForm() {
            $("#transaksi_id").val("");
            $("#barang_id").val("");
            $("#tanggal").val("{{ date('Y-m-d') }}");
            $("#jumlah").val("");
            $("#keterangan").val("");
            $("#kode_barang").val("");
            $("#stok_sekarang").val("");
            $("#kategori").val("");
            $("#satuan").val("");
            $("#errorBarang").text("");
            $("#errorJumlah").text("");
        }

        // ==========================
        // LOAD DATA
        // ==========================
        function loadData() {
            $("#loadingIndicator").removeClass("hidden");

            $.ajax({
                url: urlData,
                type: "GET",
                success: function(response) {
                    renderTable(response);
                },
                complete: function() {
                    $("#loadingIndicator").addClass("hidden");
                }
            });
        }

        // ==========================
        // RENDER TABLE
        // ==========================
        function renderTable(data) {
            let html = '';

            if (data.length == 0) {
                html += `
                    <tr>
                        <td colspan="9" class="text-center p-5 text-gray-500">
                            Belum ada transaksi barang keluar.
                        </td>
                    </tr>
                `;
            } else {
                $.each(data, function(index, item) {
                    html += `
                        <tr>
                            <td class="border p-3 text-center">${index + 1}</td>
                            <td class="border p-3 text-center">${item.tanggal}</td>
                            <td class="border p-3 text-center">${item.barang.kode_barang}</td>
                            <td class="border p-3">${item.barang.nama_barang}</td>
                            <td class="border p-3">${item.barang.kategori ? item.barang.kategori.nama_kategori : '-'}</td>
                            <td class="border p-3 text-center">${item.jumlah}</td>
                            <td class="border p-3 text-center">${item.barang.satuan}</td>
                            <td class="border p-3">${item.keterangan || '-'}</td>
                            <td class="border p-3">
                                <div class="flex justify-center gap-2">
                                    <button
                                        class="editBtn bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded"
                                        data-id="${item.id}">
                                        Edit
                                    </button>
                                    <button
                                        class="deleteBtn bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded"
                                        data-id="${item.id}">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $("#barangKeluarBody").html(html);
        }

        // ==========================
        // DOCUMENT READY
        // ==========================
        $(document).ready(function() {
            loadData();

            $("#barang_id").change(function() {
                getDataBarang();
            });
        });

        // ==========================
        // LIVE SEARCH (DEBOUNCE)
        // ==========================
        let searchTimeout;

        $("#searchBarangKeluar").keyup(function() {
            clearTimeout(searchTimeout);
            let keyword = $(this).val();

            searchTimeout = setTimeout(function() {
                $.ajax({
                    url: urlSearch,
                    type: "GET",
                    data: { keyword: keyword },
                    success: function(response) {
                        renderTable(response);
                    }
                });
            }, 300);
        });

        // ==========================
        // MODAL TAMBAH
        // ==========================
        $("#btnTambah").click(function() {
            resetForm();
            $("#modalTitle").text("Tambah Barang Keluar");
            $("#btnSimpan").html("Simpan");
            $("#modalBarangKeluar").removeClass("hidden").addClass("flex");
        });

        // ==========================
        // TUTUP MODAL
        // ==========================
        $("#btnBatal").click(function() {
            $("#modalBarangKeluar").removeClass("flex").addClass("hidden");
            resetForm();
        });

        $(document).click(function(e) {
            if ($(e.target).is("#modalBarangKeluar")) {
                $("#modalBarangKeluar").removeClass("flex").addClass("hidden");
                resetForm();
            }
        });

        $(document).keydown(function(e) {
            if (e.key === "Escape") {
                $("#modalBarangKeluar").removeClass("flex").addClass("hidden");
                resetForm();
            }
        });

        // ==========================
        // SIMPAN
        // ==========================
        $("#btnSimpan").click(function() {
            let id = $("#transaksi_id").val();
            let url = urlStore;
            let data = {
                barang_id: $("#barang_id").val(),
                tanggal: $("#tanggal").val(),
                jumlah: $("#jumlah").val(),
                keterangan: $("#keterangan").val()
            };

            if (id != "") {
                url = baseUrl + "/barang-keluar/" + id;
                data._method = "PUT";
            }

            if (data.barang_id == "") {
                $("#errorBarang").text("Barang wajib dipilih.");
                return;
            }

            if (data.jumlah == "" || data.jumlah <= 0) {
                $("#errorJumlah").text("Jumlah harus lebih dari 0.");
                return;
            }

            $("#btnSimpan")
                .prop("disabled", true)
                .html('<span class="inline-block animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></span> Menyimpan...');

            $.ajax({
                url: url,
                type: "POST",
                data: data,
                success: function(res) {
                    resetForm();
                    $("#modalBarangKeluar").removeClass("flex").addClass("hidden");

                    Swal.fire({
                        icon: "success",
                        title: "Berhasil",
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    });

                    loadData();
                },
                error: function(xhr) {
                    $("#errorBarang").text("");
                    $("#errorJumlah").text("");

                    if (xhr.status == 422) {
                        let e = xhr.responseJSON.errors;
                        if (e.barang_id) $("#errorBarang").text(e.barang_id[0]);
                        if (e.jumlah) $("#errorJumlah").text(e.jumlah[0]);
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal",
                            text: xhr.responseJSON.message || "Terjadi kesalahan.",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                complete: function() {
                    $("#btnSimpan").prop("disabled", false).html("Simpan");
                }
            });
        });

        // ==========================
        // EDIT
        // ==========================
        $(document).on("click", ".editBtn", function() {
            let id = $(this).data("id");
            let editUrl = urlEdit.replace(':id', id);

            $.ajax({
                url: editUrl,
                type: "GET",
                success: function(res) {
                    resetForm();
                    $("#modalTitle").text("Edit Barang Keluar");
                    $("#transaksi_id").val(res.id);
                    $("#barang_id").val(res.barang_id);
                    $("#tanggal").val(res.tanggal);
                    $("#jumlah").val(res.jumlah);
                    $("#keterangan").val(res.keterangan);
                    $("#btnSimpan").html("Update");

                    $("#barang_id").trigger("change");

                    $("#modalBarangKeluar").removeClass("hidden").addClass("flex");
                }
            });
        });

        // ==========================
        // DELETE
        // ==========================
        $(document).on("click", ".deleteBtn", function() {
            let id = $(this).data("id");
            let deleteUrl = baseUrl + "/barang-keluar/" + id;

            Swal.fire({
                title: "Yakin ingin menghapus?",
                text: "Stok barang akan ikut bertambah.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc2626",
                cancelButtonColor: "#6b7280",
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl,
                        type: "POST",
                        data: { _method: "DELETE" },
                        success: function(res) {
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: res.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadData();
                        }
                    });
                }
            });
        });
    </script>

</x-app-layout>