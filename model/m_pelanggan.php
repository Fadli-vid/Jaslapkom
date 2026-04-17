<?php  
	class Pelanggan {
		private $mysqli;

		function __construct($conn) {
			$this->mysqli = $conn;
		}

		public function tampil($id_pelanggan = null) {
			$db = $this->mysqli->conn;
			$sql = "SELECT * FROM pelanggan";
			if($id_pelanggan != null){
				$sql .= " WHERE id_pelanggan = '$id_pelanggan'";
			}
			$query = $db->query($sql) or die ($db->error);
			return $query;
		}

		public function tambah($id_pelanggan, $nama, $alamat, $no_hp, $password){
			$db = $this->mysqli->conn;
			$db->query ("INSERT INTO pelanggan VALUES ('$id_pelanggan','$nama', '$alamat', '$no_hp','$password')") or die ($db->error);
		}

		public function edit($sql){
			$db = $this->mysqli->conn;
			$db->query($sql) or die ($db->error);
		}

		public function hapus ($id_pelanggan){
			$db = $this->mysqli->conn;
			// Hapus riwayat terlebih dahulu agar tidak melanggar foreign key
			$db->query ("DELETE FROM riwayat WHERE no_pelanggan = '$id_pelanggan' ") or die ($db->error);
			$db->query ("DELETE FROM pelanggan WHERE id_pelanggan = '$id_pelanggan' ") or die ($db->error);
		}

		function __destruct(){
			// $db = $this->mysqli->conn;
			// $db->close();
		}
	}
 ?>

