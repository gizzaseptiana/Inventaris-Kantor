<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            Master Barang
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white shadow-lg rounded-xl p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-700">
                        Data Barang
                    </h3>

                    <button
                        id="btnTambah"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                        + Tambah Barang
                    </button>
                </div>

                {{-- Search --}}
                <div class="mb-5">
                    <input
                        type="text"
                        id="searchBarang"
                        placeholder="Cari barang..."
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                {{-- Loading Indicator --}}
                <div id="loadingIndicator" class="hidden text-center py-4">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <p class="text-gray-500 mt-2">Memuat data...</p>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table id="barangTable" class="w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3 text-center w-16">No</th>
                                <th class="border p-3 text-center w-24">Kode</th>
                                <th class="border p-3">Nama Barang</th>
                                <th class="border p-3">Kategori</th>
                                <th class="border p-3 text-center w-20">Stok</th>
                                <th class="border p-3 text-center w-24">Satuan</th>
                                <th class="border p-3 text-center w-56">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="barangBody">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div
        id="modalBarang"
        class="fixed inset-0 bg-black/40 hidden justify-center items-center z-50">

        <div class="bg-white w-full max-w-xl rounded-xl p-6">
            <h2
                id="modalTitle"
                class="text-xl font-bold mb-5">
                Tambah Barang
            </h2>

            <input
                type="hidden"
                id="barang_id">

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-semibold">Kode Barang</label>
                    <input
                        type="text"
                        id="kode_barang"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                    <small
                        id="errorKode"
                        class="text-red-500"></small>
                    <small
                        id="cekKode"
                        class="text-green-600"></small>
                </div>

                <div>
                    <label class="font-semibold">Nama Barang</label>
                    <input
                        type="text"
                        id="nama_barang"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                    <small
                        id="errorNama"
                        class="text-red-500"></small>
                </div>

                <div>
                    <label class="font-semibold">Kategori</label>
                    <select
                        id="kategori_id"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                        <option value="">
                            Pilih Kategori
                        </option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <small
                        id="errorKategori"
                        class="text-red-500"></small>
                </div>

                <div>
                    <label class="font-semibold">Stok</label>
                    <input
                        type="number"
                        id="stok"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                    <small
                        id="errorStok"
                        class="text-red-500"></small>
                </div>

                <div>
                    <label class="font-semibold">Satuan</label>
                    <select
                        id="satuan"
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                        <option value="">Pilih</option>
                        <option>Pcs</option>
                        <option>Unit</option>
                        <option>Box</option>
                        <option>Pack</option>
                        <option>Kg</option>
                        <option>Liter</option>
                        <option>Meter</option>
                        <option>Lusin</option>
                        <option>Rim</option>
                    </select>
                    <small
                        id="errorSatuan"
                        class="text-red-500"></small>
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

        // Base URL untuk menghindari hardcode
        const baseUrl = "{{ url('/') }}";
        const urlData = "{{ route('barang.data') }}";
        const urlSearch = "{{ route('barang.search') }}";
        const urlStore = "{{ route('barang.store') }}";
        const urlCekKode = "{{ route('barang.cekKode') }}";

        // ==========================
        // RESET FORM
        // ==========================
        function resetForm() {
            $("#barang_id").val("");
            $("#kode_barang").val("");
            $("#nama_barang").val("");
            $("#kategori_id").val("");
            $("#stok").val("");
            $("#satuan").val("");
            $("small").text("");
            $("#cekKode").text("");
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
                        <td colspan="7" class="text-center p-5 text-gray-500">
                            Belum ada data.
                        </td>
                    </tr>
                `;
            } else {
                $.each(data, function(index, item) {
                    html += `
                        <tr>
                            <td class="border p-3 text-center">
                                ${index + 1}
                            </td>
                            <td class="border p-3 text-center">
                                ${item.kode_barang}
                            </td>
                            <td class="border p-3">
                                ${item.nama_barang}
                            </td>
                            <td class="border p-3">
                                ${item.kategori.nama_kategori}
                            </td>
                            <td class="border p-3 text-center">
                                ${item.stok}
                            </td>
                            <td class="border p-3 text-center">
                                ${item.satuan}
                            </td>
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

            $("#barangBody").html(html);
        }

        // ==========================
        // DOCUMENT READY
        // ==========================
        $(document).ready(function() {
            loadData();
        });

        // ==========================
        // LIVE SEARCH
        // ==========================
        $("#searchBarang").keyup(function() {
            let keyword = $(this).val();

            $.ajax({
                url: urlSearch,
                type: "GET",
                data: {
                    keyword: keyword
                },
                success: function(response) {
                    renderTable(response);
                }
            });
        });

        // ==========================
        // MODAL TAMBAH
        // ==========================
        $("#btnTambah").click(function() {
            resetForm();
            $("#modalTitle").text("Tambah Barang");
            $("#btnSimpan").text("Simpan");
            $("#modalBarang")
                .removeClass("hidden")
                .addClass("flex");
        });

        // ==========================
        // TUTUP MODAL
        // ==========================
        $("#btnBatal").click(function() {
            $("#modalBarang")
                .removeClass("flex")
                .addClass("hidden");
            resetForm();
        });

        // ==========================
        // TUTUP MODAL (KLIK LUAR & ESC)
        // ==========================
        $(document).click(function(e) {
            if ($(e.target).is("#modalBarang")) {
                $("#modalBarang").removeClass("flex").addClass("hidden");
                resetForm();
            }
        });

        $(document).keydown(function(e) {
            if (e.key === "Escape") {
                $("#modalBarang").removeClass("flex").addClass("hidden");
                resetForm();
            }
        });

        // ==========================
        // VALIDASI KODE BARANG REALTIME
        // ==========================
        $("#kode_barang").keyup(function() {
            let kode = $(this).val();
            let id = $("#barang_id").val();

            if (kode == "") {
                $("#cekKode").text("");
                return;
            }

            $.ajax({
                url: urlCekKode,
                data: {
                    kode_barang: kode,
                    id: id
                },
                success: function(res) {
                    if (res.status) {
                        $("#cekKode")
                            .removeClass("text-green-600")
                            .addClass("text-red-600")
                            .text("Kode sudah digunakan");
                    } else {
                        $("#cekKode")
                            .removeClass("text-red-600")
                            .addClass("text-green-600")
                            .text("Kode tersedia");
                    }
                }
            });
        });

        // ==========================
        // SIMPAN & UPDATE BARANG
        // ==========================
        $("#btnSimpan").click(function() {
            let id = $("#barang_id").val();
            let url = urlStore;
            let data = {
                kode_barang: $("#kode_barang").val(),
                nama_barang: $("#nama_barang").val(),
                kategori_id: $("#kategori_id").val(),
                stok: $("#stok").val(),
                satuan: $("#satuan").val()
            };

            if (id != "") {
                url = baseUrl + "/barang/" + id;
                data._method = "PUT";
            }

            $("#btnSimpan")
                .prop("disabled", true)
                .text("Menyimpan...");

            $.ajax({
                url: url,
                type: "POST",
                data: data,
                success: function(res) {
                    resetForm();

                    $("#modalBarang")
                        .removeClass("flex")
                        .addClass("hidden");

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
                    $("small").text("");

                    if (xhr.status == 422) {
                        let e = xhr.responseJSON.errors;

                        if (e.kode_barang)
                            $("#errorKode").text(e.kode_barang[0]);

                        if (e.nama_barang)
                            $("#errorNama").text(e.nama_barang[0]);

                        if (e.kategori_id)
                            $("#errorKategori").text(e.kategori_id[0]);

                        if (e.stok)
                            $("#errorStok").text(e.stok[0]);

                        if (e.satuan)
                            $("#errorSatuan").text(e.satuan[0]);
                    }
                },
                complete: function() {
                    $("#btnSimpan")
                        .prop("disabled", false)
                        .text("Simpan");
                }
            });
        });

        // ==========================
        // EDIT BARANG
        // ==========================
        $(document).on("click", ".editBtn", function() {
            let id = $(this).data("id");

            $.ajax({
                url: baseUrl + "/barang/" + id + "/edit",
                type: "GET",
                success: function(res) {
                    resetForm();

                    $("#modalTitle").text("Edit Barang");
                    $("#barang_id").val(res.id);
                    $("#kode_barang").val(res.kode_barang);
                    $("#nama_barang").val(res.nama_barang);
                    $("#kategori_id").val(res.kategori_id);
                    $("#stok").val(res.stok);
                    $("#satuan").val(res.satuan);
                    $("#btnSimpan").text("Update");

                    // Trigger cek kode untuk validasi realtime
                    $("#kode_barang").trigger("keyup");

                    $("#modalBarang")
                        .removeClass("hidden")
                        .addClass("flex");
                }
            });
        });

        // ==========================
        // DELETE BARANG
        // ==========================
        $(document).on("click", ".deleteBtn", function() {
            let id = $(this).data("id");

            Swal.fire({
                title: "Yakin ingin menghapus?",
                text: "Data tidak dapat dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: baseUrl + "/barang/" + id,
                        type: "POST",
                        data: {
                            _method: "DELETE"
                        },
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