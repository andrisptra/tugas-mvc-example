<?php namespace Controllers;
use Models\Model_mhs;
class Mahasiswa
{
    public $mhs;

    public function __construct()
    {
        $this->mhs = new Model_mhs();
    }

    public function index()
    {
        require_once "app/Views/index.php";
    }

    public function show_data()
    {
        if (!isset($_GET["i"])) {
            //jika tidak ada parameter id yang dikirim, maka akan menampilkan semua data yang ada
            $rs = $this->mhs->lihatData();
            require_once "app/Views/mhsList.php";
        } else {
            //ada parameter id yang dikirim, tampilkan detail dari salah satu data yang dipilih
            $rs = $this->mhs->lihatDataDetail($_GET["i"]);
            require_once "app/Views/mhsDetail.php";
        }
    }

    public function save()
    {
        $nim = $_POST["nim"];
        $nama = $_POST["nama"];

        //penyimpanan data ke model
        $this->mhs->simpanData($nim, $nama);
        $this->index(); //controller dikembalikan ke method index setelah selesai mengakses method ini.
    }

    public function edit_data()
    {
        if (!isset($_GET["i"])) {
            $this->index();
        }
        $id = $_GET["i"];
        $rs = $this->mhs->lihatDataDetail($id);
        require_once "app/Views/mhsUpdate.php";
    }
    public function update_data()
    {
        $id = $_POST["id"];
        $nim = $_POST["nim"];
        $nama = $_POST["nama"];

        //penyimpanan data ke model
        $this->mhs->editData($id, $nim, $nama);
        $this->index(); //controller dikembalikan ke method index setelah selesai mengakses method ini.
    }
    public function delete_data()
    {
        if (!isset($_GET["i"])) {
            $this->index();
        }
        $this->mhs->hapusData($_GET["i"]);
        header("Location: /?act=tampil-data");
        exit();
    }
}
