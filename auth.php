<?php
require_once "../config/Database.php";

class Auth extends Database {

    public function login($username, $password) {

        $query = $this->conn->prepare(
            "SELECT * FROM users WHERE username=?"
        );
        $query->bind_param("s", $username);
        $query->execute();

        $result = $query->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();

            if (password_verify($password, $data['password'])) {
                session_start();
                $_SESSION['username'] = $data['username'];
                $_SESSION['level']    = $data['level'];

                if ($data['level'] == 0) {
                    header("Location: ../admin.php");
                } else {
                    header("Location: ../user.php");
                }
            } else {
                echo "Password salah";
            }
        } else {
            echo "Username tidak ditemukan";
        }
    }
}
?>