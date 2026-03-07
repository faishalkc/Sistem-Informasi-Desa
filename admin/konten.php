<?php
    if (isset($_GET['halaman'])) {
        if ($_GET['halaman']=='home') {
            include "halaman/home.php";
        }



        elseif ($_GET['halaman']=='post') {
            include "halaman/post.php";
        }
        elseif ($_GET['halaman']=='post_tambah') {
            include "halaman/post_tambah.php";
        }
        elseif ($_GET['halaman']=='post_tambah_mudah') {
            include "halaman/post_tambah_mudah.php";
        }
        elseif ($_GET['halaman']=='post_hapus') {
            include "halaman/post_hapus.php";
        }
        elseif ($_GET['halaman']=='post_ubah') {
            include "halaman/post_ubah.php";
        }
        elseif ($_GET['halaman']=='post_ubah_mudah') {
            include "halaman/post_ubah_mudah.php";
        }



        elseif ($_GET['halaman']=='page') {
            include "halaman/page.php";
        }
        elseif ($_GET['halaman']=='page_tambah') {
            include "halaman/page_tambah.php";
        }
        elseif ($_GET['halaman']=='page_tambah_mudah') {
            include "halaman/page_tambah_mudah.php";
        }
        elseif ($_GET['halaman']=='page_hapus') {
            include "halaman/page_hapus.php";
        }
        elseif ($_GET['halaman']=='page_ubah') {
            include "halaman/page_ubah.php";
        }
        elseif ($_GET['halaman']=='page_ubah_mudah') {
            include "halaman/page_ubah_mudah.php";
        }



        elseif ($_GET['halaman']=='galeri') {
            include "halaman/galeri.php";
        }
        elseif ($_GET['halaman']=='galeri_tambah') {
            include "halaman/galeri_tambah.php";
        }
        elseif ($_GET['halaman']=='galeri_ubah') {
            include "halaman/galeri_ubah.php";
        }
        elseif ($_GET['halaman']=='galeri_hapus') {
            include "halaman/galeri_hapus.php";
        }



        elseif ($_GET['halaman']=='lembaga') {
            include "halaman/lembaga.php";
        }
        elseif ($_GET['halaman']=='lembaga_tambah') {
            include "halaman/lembaga_tambah.php";
        }
        elseif ($_GET['halaman']=='lembaga_hapus') {
            include "halaman/lembaga_hapus.php";
        }
        elseif ($_GET['halaman']=='lembaga_ubah') {
            include "halaman/lembaga_ubah.php";
        }



        elseif ($_GET['halaman']=='perangkat') {
            include "halaman/perangkat.php";
        }
        elseif ($_GET['halaman']=='perangkat_tambah') {
            include "halaman/perangkat_tambah.php";
        }
        elseif ($_GET['halaman']=='perangkat_hapus') {
            include "halaman/perangkat_hapus.php";
        }
        elseif ($_GET['halaman']=='perangkat_ubah') {
            include "halaman/perangkat_ubah.php";
        }



        elseif ($_GET['halaman']=='download') {
            include "halaman/download.php";
        }
        elseif ($_GET['halaman']=='download_tambah') {
            include "halaman/download_tambah.php";
        }
        elseif ($_GET['halaman']=='download_hapus') {
            include "halaman/download_hapus.php";
        }
        elseif ($_GET['halaman']=='download_ubah') {
            include "halaman/download_ubah.php";
        }



        elseif ($_GET['halaman']=='linmas') {
            include "halaman/linmas.php";
        }
        elseif ($_GET['halaman']=='linmas_tambah') {
            include "halaman/linmas_tambah.php";
        }
        elseif ($_GET['halaman']=='linmas_hapus') {
            include "halaman/linmas_hapus.php";
        }
        elseif ($_GET['halaman']=='linmas_ubah') {
            include "halaman/linmas_ubah.php";
        }



        elseif ($_GET['halaman']=='bpd') {
            include "halaman/bpd.php";
        }
        elseif ($_GET['halaman']=='bpd_tambah') {
            include "halaman/bpd_tambah.php";
        }
        elseif ($_GET['halaman']=='bpd_hapus') {
            include "halaman/bpd_hapus.php";
        }
        elseif ($_GET['halaman']=='bpd_ubah') {
            include "halaman/bpd_ubah.php";
        }



        elseif ($_GET['halaman']=='data_penduduk') {
            include "halaman/data_penduduk.php";
        }
        elseif ($_GET['halaman']=='data_penduduk_ubah') {
            include "halaman/data_penduduk_ubah.php";
        }



        elseif ($_GET['halaman']=='akun') {
            include "halaman/akun.php";
        }
        elseif ($_GET['halaman']=='akun_tambah') {
            include "halaman/akun_tambah.php";
        }
        elseif ($_GET['halaman']=='akun_hapus') {
            include "halaman/akun_hapus.php";
        }
        elseif ($_GET['halaman']=='logout') {
            include "logout.php";
        }
        else{
            echo "Halaman Tidak Ditemukan";
        }
    }
    else{
        include "halaman/home.php";
    }
?>