<?php  
	class Login {
		private $mysqli;

		function __construct($conn) {
			$this->mysqli = $conn;
		}


		public function admin($username,$password) {
			$db = $this->mysqli->conn;
			$sql = "SELECT * FROM id_admin WHERE username='$username' AND password='$password'  ";
			$query = $db->query($sql) or die ($db->error);
			return $query;
		}

		public function staff($username,$password) {
			$db = $this->mysqli->conn;
			$sql = "SELECT * FROM id_staff WHERE username='$username' AND password='$password'  ";
			$query = $db->query($sql) or die ($db->error);
			return $query;
		}


		public function pelanggan($username,$password) {
			$db = $this->mysqli->conn;
			$sql = "SELECT * FROM pelanggan WHERE id_pelanggan='$username' AND password='$password'  ";
			$query = $db->query($sql) or die ($db->error);
			return $query;
		}
	}

	
 ?>