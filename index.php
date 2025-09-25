    <?php
    // Cấu hình kết nối CSDL
    $servername = "localhost";
    $username   = "root";   // mặc định XAMPP
    $password   = "";       // mật khẩu mặc định rỗng
    $dbname     = "database";  // thay bằng tên database của bạn

    // Kết nối MySQL
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Kiểm tra kết nối
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = trim($_POST['user']);
        $pass = trim($_POST['password']);

        // Kiểm tra tài khoản đã tồn tại chưa
        $check = $conn->prepare("SELECT id FROM user WHERE user=?");
        $check->bind_param("s", $user);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
        echo "<script>alert('Kết nối thành công');</script>";
        echo "<a href='index.html'>Chuyển sang trang chính</a>";
        }
         else {
            // Thêm user mới (chưa mã hóa password, bạn có thể dùng password_hash để bảo mật hơn)
            $stmt = $conn->prepare("INSERT INTO user (user, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $user, $pass);

            if ($stmt->execute()) {
                echo "<h3 style='color:green;'>Đăng ký thành công! <a href='http://localhost/thanhminh/login.php'>Đăng nhập ngay</a></h3>";
            } else {
                echo "<h3 style='color:red;'>Lỗi khi đăng ký: " . $stmt->error . "</h3>";
            }

            $stmt->close();
        }
        $check->close();
    $conn->close();
    }
    ?>  