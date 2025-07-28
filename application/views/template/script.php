<script>
function tambahKeKeranjang() {
    var checkboxes = document.getElementsByName("selected_barang[]");
    var keranjang = document.getElementById("keranjang_pengadaan");
    
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            var kode_barang = checkboxes[i].value;
            var nama_barang = checkboxes[i].parentNode.nextElementSibling.textContent;
            var stok = checkboxes[i].parentNode.nextElementSibling.nextElementSibling.textContent;
            
            var newRow = "<tr>" +
                "<td>" + kode_barang + "</td>" +
                "<td>" + nama_barang + "</td>" +
                "<td>" + stok + "</td>" +
                "<td><button type='button' class='btn btn-danger' onclick='hapusBarang(this)'>Hapus</button></td>" +
                "</tr>";
            
            keranjang.innerHTML += newRow;
        }
    }
}

</script>