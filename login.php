<?php
// Cấu hình kết nối CSDL
$servername = "localhost";
$username   = "root";   // mặc định XAMPP
$password   = "";       // mật khẩu mặc định rỗng
$dbname     = "database";  // sửa lại đúng tên database của bạn

// Kết nối MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['user']);
    $pass = trim($_POST['password']);
}
    // Kiểm tra trống
    if (empty($user) || empty($pass)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin');</script>";
    } else {
        // Kiểm tra tài khoản đã tồn tại chưa
        $check = $conn->prepare("SELECT id FROM user WHERE user=?");
        $check->bind_param("s", $user);
        $check->execute();
        $result = $check->get_result();
        if ($result->num_rows > 0) {
            echo "<script>alert('Kết Nối Thành Công');</script>";
            echo "<a href='index.html'>Chuyển sang trang chính</a>";
        }
         else {
            // Thêm user mới
            $stmt = $conn->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $user, $pass);

            if ($stmt->execute()) {
                echo "<script>alert('Đăng ký thành công!'); window.location='http://localhost/thanhminh/login.php';</script>";
            } else {
                echo "<h3 style='color:red;'>Lỗi khi đăng ký: " . $stmt->error . "</h3>";
            }

            $stmt->close();
        }
        $check->close();
    }


$conn->close();
?>

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="base.css">
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Login</title>
    <style>
      header {
        height: 80px; 
        background: #a2d2ff;
        display: flex;
        align-items: center;
        padding: 0 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      }

      
      .background__img {
        position: relative;
        width: 100%;
        height: calc(100vh - 80px); 
        overflow: hidden;
      }

      .background__img img {
        width: 100%;
        height: 100%;
        object-fit: cover; 
      }
    </style>
  </head>
  <body>
    <header>
      <!-- <img src="" alt="" style="border-radius: 999px; height: 50px; width: 50px; margin-right:10px;"> -->
      <h3 class="log">Đăng nhập</h3>
      <a href="#" style="margin-left:auto; font-size:1.2em; font-weight:300; text-decoration: none;">Bạn cần giúp đỡ?</a>
    </header>

    <!-- phần nền login -->
    <div class="background__img">
      <!-- <img src="/img/background__login.jpg" alt="backgroundlogin"> -->
      
  </div>

  <div class="container">
      <h2 class="status">Đăng nhập</h2>
      <form action="login.php" method="POST">
          <div class="taikhoan">
              <input class="input-taikhoan" type="text" name="user"   placeholder="Email/Số điện thoại/Tên đăng nhập">
          </div>
          <div class="matkhau">
              <input class="input-matkhau" type="password" name="password"  required placeholder="Mật Khẩu">
              <button type="submit" name="submit" class="btn-log">Dang Nhap</button>
          </div>
      
      </form>
      <div class="forgot__pass">
        <div style="font-size: 0.9rem;">
          <input type="checkbox" name="" id=""> Nhớ mật khẩu cho tôi
        </div>
        <a href="" style=" color: #05a; font-size: 0.9rem; text-decoration: none;">Quên mật khẩu</a>
      </div>

      <div class="daugach">
        <p>Hoặc</p>

      </div>

      
      <div class="dangnhap">
          <div class="login-facebook">
              <i class="fa-brands fa-facebook facebook-icon"></i>
              <h3 style="margin-left: 8px ; font-size:1.2rem ; font-weight: 300;">Facebook</h3>
          </div>
          <div class="login-google">
              <i class="fa-brands fa-google goole-icon"></i>
              <a href=""></a>
              <h3 style="margin-left: 8px; font-size:1.2rem ; font-weight: 300;">Google</h3>
          </div>
      </div>
      <h3 style="margin: 40px 0px 0px 0px; font-size: 1rem; font-weight: 300;">Bạn chưa có tài khoản? <a style="text-decoration: none;" href="ref.php">Đăng ký</a></h3>
  </div>
  </body>
  </html>