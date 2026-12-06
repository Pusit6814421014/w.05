<?php
$pageTitle = "หน้าแรก - MyWebsite";
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/footer.php';
?>

<div class="flex flex-col">
    <h1 class="text-4xl text-emerald-500">ยินดีต้อนรับสู่หน้าแรก</h1>
    <div>
        <?php
           function test_input($data) {
                $data = trim($data);
                $data = stripslashes($data);
                $data = htmlspecialchars($data);
                return $data;
            }
            $fullname = $email = $phone = $member_type = "";
            if($_SERVER["REQUEST_METHOD"] == "POST") { 
                $fullname = test_input($_POST["fullname"]);
                $age = test_input($_POST["age"]);
                $weight = test_input($_POST["weight"]);
                $height = test_input($_POST["height"]);
                $email    = test_input($_POST["email"]);
                $phone    = test_input($_POST["phone"]);
                $_POST["member_type"] ?? "";
                echo "ข้อมูลจากฟอร์ม<br>";
                echo "fullname : $fullname <br>";
                echo "age : $age <br>";
                echo "weight : $weight <br>";
                echo "height : $height <br>";
                echo "email : $email <br>";
                echo "phone : $phone <br>";
                echo "member_type : $member_type";
            }else{
        ?>
        <h2>แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชป๋</h2>
        <form action="index.php" method="post">
            <label for="email" >ชื่อ</label>
            <input type="text" name="fullname" id="fullname" placeholder="กรอกชื่อสกุล"><br>
            <label for="email" >อายุ</label>
            <input type="text" name="age" id="age" placeholder="กรอกอายุ"><br>
            <label for="email" >น้ำหนัก</label>
            <input type="text" name="weight" id="weight" placeholder="กรอกน้ำหนัก"><br>
            <label for="email" >ส่วนสูง</label>
            <input type="text" name="height" id="height" placeholder="กรอกส่วนสูง"><br>
            <label for="email" >อีเมลล์</label>
            <input type="text" name="email" id="email" placeholder="กรอกเมล" ><br>
            <label for="phone" >โทรศัพท์</label>
            <input type="tel" name="phone" id="phone" placeholder="กรอกเบอร์โทรศัพท์" ><br>
            <label>ประเภทสมาชิก</label>
            <input type="radio" name="member_type" id="member-normal" value="2000" >
            <label for="doc-true" >ประเภทสมาชิกปกติ ปีละ 2,000 บาท</label>
            <input type="radio" name="member_type" id="member-premium" value="10000">
            <label for="doc-false">ประเภทสมาชิกพรีเมียม ปีละ 10,000 บาท</label><br>

            <input type="submit" value="Register">
        </form>
        <?php
            }
        ?>
    </div>
</div>

<?php