
document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("searchArtikel");
    const daftar = document.getElementById("daftarArtikel");
    const status = document.getElementById("statusArtikel");
    const pagination = document.getElementById("paginationArtikel");

    let halaman = 1;
    let keyword = "";
    let timer;

    function tampilkanArtikel(page = 1) {
        halaman = page;

        status.textContent = "Memuat artikel...";

        fetch("api/artikel-list.php?q=" + encodeURIComponent(keyword) + "&page=" + halaman)
            .then(response => response.json())
            .then(hasil => {

                if (!hasil.success) {
                    throw new Error(hasil.message);
                }

                daftar.innerHTML = "";
                pagination.innerHTML = "";

                if (hasil.data.length === 0) {
                    daftar.innerHTML = `
                        <tr>
                            <td colspan="4">Artikel belum tersedia.</td>
                        </tr>
                    `;
                } else {

                    hasil.data.forEach(artikel => {

                        const baris = document.createElement("tr");

                        const id = document.createElement("td");
                        id.textContent = artikel.id;

                        const judul = document.createElement("td");
                        judul.textContent = artikel.judul;

                        const isi = document.createElement("td");
                        isi.textContent = artikel.isi;

                        const aksi = document.createElement("td");

                        const ubah = document.createElement("a");
                        ubah.href = "?route=artikel/ubah&id=" + encodeURIComponent(artikel.id);
                        ubah.textContent = "Ubah";

                        const hapus = document.createElement("form");
                        hapus.method = "post";
                        hapus.className = "inline";
                        hapus.action = "?route=artikel/hapus&id=" + encodeURIComponent(artikel.id);
                        hapus.innerHTML = '<input type="hidden" name="csrf"><button class="danger">Hapus</button>';
                        hapus.firstChild.value = daftar.dataset.csrf;
                        hapus.onsubmit = () => confirm("Yakin ingin menghapus artikel?");

                        if (daftar.dataset.admin === "1") aksi.append(ubah, " ", hapus);
                        else aksi.textContent = "-";

                        baris.append(id, judul, isi, aksi);

                        daftar.appendChild(baris);
                    });
                }

                status.textContent = "Total artikel: " + hasil.pagination.total;

                buatPagination(hasil.pagination);

            })
            .catch(error => {
                console.error(error);
                status.textContent = "Gagal mengambil data artikel.";
            });
    }

    function buatPagination(data) {

        pagination.innerHTML = "";

        if (data.total_pages <= 1) {
            return;
        }

        const sebelumnya = document.createElement("button");
        sebelumnya.textContent = "Sebelumnya";
        sebelumnya.disabled = halaman <= 1;
        sebelumnya.onclick = () => tampilkanArtikel(halaman - 1);

        const berikutnya = document.createElement("button");
        berikutnya.textContent = "Berikutnya";
        berikutnya.disabled = halaman >= data.total_pages;
        berikutnya.onclick = () => tampilkanArtikel(halaman + 1);

        const info = document.createElement("span");
        info.textContent = " Halaman " + halaman + " dari " + data.total_pages + " ";

        pagination.append(sebelumnya, info, berikutnya);
    }

    search.addEventListener("input", function () {

        clearTimeout(timer);

        timer = setTimeout(function () {
            keyword = search.value.trim();
            tampilkanArtikel(1);
        }, 500);

    });

    tampilkanArtikel();

});
