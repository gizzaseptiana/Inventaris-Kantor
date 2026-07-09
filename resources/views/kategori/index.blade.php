<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            Master Kategori
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white rounded-xl shadow-lg p-6">

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-2xl font-bold text-gray-700">
                        Data Kategori
                    </h3>
                    <button
                        id="btnTambah"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                        + Tambah Kategori
                    </button>
                </div>

                {{-- Search --}}
                <div class="mb-5">
                    <input
                        type="text"
                        id="searchKategori"
                        placeholder="Cari kategori..."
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
                                <th class="border p-3 w-20 text-center">No</th>
                                <th class="border p-3">Nama Kategori</th>
                                <th class="border p-3 w-56 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="kategoriBody">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div
        id="modalKategori"
        class="fixed inset-0 bg-black/40 hidden justify-center items-center z-50">

        <div class="bg-white rounded-xl w-full max-w-md p-6">
            <h2 id="modalTitle" class="text-xl font-bold mb-5">
                Tambah Kategori
            </h2>

            <input type="hidden" id="kategori_id">

            <div>
                <label class="font-semibold">Nama Kategori</label>
                <input
                    type="text"
                    id="nama_kategori"
                    class="w-full border rounded-lg px-4 py-2 mt-2">
                <small id="errorNama" class="text-red-500"></small>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button
                    id="btnBatal"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Batal
                </button>
                <button
                    id="btnSimpan"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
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
        const urlData = "{{ route('kategori.data') }}";
        const urlSearch = "{{ route('kategori.search') }}";
        const urlStore = "{{ route('kategori.store') }}";
        const urlEdit = "{{ route('kategori.edit', ['kategori' => ':id']) }}";

        // ==========================
        // RESET FORM
        // ==========================
        function resetForm() {
            $("#kategori_id").val("");
            $("#nama_kategori").val("");
            $("#errorNama").text("");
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
                        <td colspan="3" class="text-center p-5 text-gray-500">
                            Belum ada data.
                        </td>
                    </tr>
                `;
            } else {
                $.each(data, function(index, item) {
                    html += `
                        <tr>
                            <td class="border p-3 text-center">${index + 1}</td>
                            <td class="border p-3">${item.nama_kategori}</td>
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

            $("#kategoriBody").html(html);
        }

        // ==========================
        // DOCUMENT READY
        // ==========================
        $(document).ready(function() {
            loadData();
        });

        // ==========================
        // LIVE SEARCH (DEBOUNCE)
        // ==========================
        let searchTimeout;

        $("#searchKategori").keyup(function() {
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
            $("#modalTitle").text("Tambah Kategori");
            $("#btnSimpan").html("Simpan");
            $("#modalKategori").removeClass("hidden").addClass("flex");
        });

        // ==========================
        // TUTUP MODAL
        // ==========================
        $("#btnBatal").click(function() {
            $("#modalKategori").removeClass("flex").addClass("hidden");
            resetForm();
        });

        $(document).click(function(e) {
            if ($(e.target).is("#modalKategori")) {
                $("#modalKategori").removeClass("flex").addClass("hidden");
                resetForm();
            }
        });

        $(document).keydown(function(e) {
            if (e.key === "Escape") {
                $("#modalKategori").removeClass("flex").addClass("hidden");
                resetForm();
            }
        });

        // ==========================
        // SIMPAN
        // ==========================
        $("#btnSimpan").click(function() {
            let id = $("#kategori_id").val();
            let url = urlStore;
            let data = {
                nama_kategori: $("#nama_kategori").val()
            };

            if (id != "") {
                url = baseUrl + "/kategori/" + id;
                data._method = "PUT";
            }

            if (data.nama_kategori == "") {
                $("#errorNama").text("Nama kategori wajib diisi.");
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
                    $("#modalKategori").removeClass("flex").addClass("hidden");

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
                    $("#errorNama").text("");
                    if (xhr.status == 422) {
                        let e = xhr.responseJSON.errors;
                        if (e.nama_kategori) {
                            $("#errorNama").text(e.nama_kategori[0]);
                        }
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
                    $("#modalTitle").text("Edit Kategori");
                    $("#kategori_id").val(res.id);
                    $("#nama_kategori").val(res.nama_kategori);
                    $("#btnSimpan").html("Update");
                    $("#modalKategori").removeClass("hidden").addClass("flex");
                }
            });
        });

        // ==========================
        // DELETE
        // ==========================
        $(document).on("click", ".deleteBtn", function() {
            let id = $(this).data("id");
            let deleteUrl = baseUrl + "/kategori/" + id;

            Swal.fire({
                title: "Yakin ingin menghapus?",
                text: "Data tidak dapat dikembalikan!",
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