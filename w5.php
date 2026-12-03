<?php
$psageTitle = $pageTitle ?? "เว็บไซต์ของฉัน";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="flex flex-col">
   <h1>ยินดีต้อนรับสู่หน้าแรก</h1>
   <div> 
       <?php
           function test_input($data) {
               $data = trim($data);
               $data = stripslashes($data);
               $data = htmlspecialchars($data);
               return $data;
           }
           $full_name = $email = $phone = $member_type = "";
           if ($_SERVER["REQUEST_METHOD"] == "POST") {
               $full_name = test_input($_POST["full_name"]);
               $email     = test_input($_POST["email"]);
               $phone     = test_input($_POST["phone"]);
               $member_type = $_POST["member_type"];
               echo "<h3>ข้อมูลที่คุณกรอก:</h3>";
               echo "full_name: $full_name <br>";
               echo "email: $email <br>";
               echo "phone: $phone <br>";
               echo "member_type: $member_type";
           }else{
        ?>
             <h2>แนนฟอร์มสมัตรสมาชิกสระว่ายน้ำชลเลชน์</h2>
             <form action="w5.php" method="post">
                 <label for="mame">ชื่อ:</label>
                <input type="text" name="full_name" id="fullname" placeholder="กรอกชื่อของคุณ"><br>
                <label for="email">อีเมล:</label>
                <input type="email" name="email" id="email" placeholder="กรอกอีเมลของคุณ"><br>
                <label for="phone">เบอร์โทร:</label>
                <input type="tel" name="phone" id="phone" placeholder="กรอกเบอร์โทรของคุณ"><br>
                <label>ประเภทสมาชิก:</label>
                <input type="radio" name="membership_type" id ="memeber-normal" value="2000">
                <label for="doc-true">สมาชิกปกติ ปีละ 2000 บาท</label>
                <input type="radio" name="membership_type" id ="memeber-premium" value="10000">
                <label for="doc-false">สมาชิกพรีเมี่ยม ปีละ 10000 บาท</label><br>
                
                <Input type="submit" value="Register">
            </form>
            <?php
                }
            ?>
   </div>
</div>

<?php
include 'includes/footer.php';
?>
   