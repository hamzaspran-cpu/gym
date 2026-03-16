 <?php
session_start();

$servername = "localhost";
$username = "root";  
$password = "";  
$dbname = "learn"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// الصفحة الافتراضية
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// دالة عرض الصفحة
function showPage($title, $content) {
    echo "<!DOCTYPE html>
    <html lang='ar'>
    <head>
        <meta charset='UTF-8'>
        <title>$title</title>
        <style>
            body { 
                font-family: Arial, sans-serif; 
                text-align: center; 
                background-color:rgb(79, 16, 204); 
                margin: 0;
                padding: 0;
            }
            h1 {
                background-color:rgb(150, 40, 167);
                color: #fff;
                padding: 20px 0;
                margin: 0;
            }
            .container {
                max-width: 800px;
                margin: 30px auto;
                padding: 20px;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            a { 
                display: inline-block; 
                margin: 10px; 
                padding: 10px 20px; 
                background-color:rgb(180, 128, 69); 
                color: #fff; 
                text-decoration: none; 
                border-radius: 5px;
                font-size: 16px;
            }
            a:hover { 
                background-color:rgb(33, 95, 136); 
            }
            form {
                margin-top: 20px;
            }
            input[type='text'],input[type='email'],input[type='password'], input[type='number'], select {
                padding: 10px;
                width: 80%;
                margin: 10px 0;
                border-radius: 5px;
                border: 1px solid #ccc;
                font-size: 16px;
            }
            input[type='submit'] {
                background-color:rgb(134, 29, 29);
                color: white;
                border: none;
                padding: 10px 20px;
                font-size: 16px;
                border-radius: 5px;
                cursor: pointer;
            }
            input[type='submit']:hover {
                background-color:rgb(125, 181, 181);
            }
            .footer {
                font-size: 14px;
                color: #777;
                margin-top: 30px;
            }
            .footer p {
                margin: 0;
            }
            body {
                font-family: Arial, sans-serif;
                background-image: url('p5.jpg');  #اضافة صوره 
                background-color:rgb(255, 0, 0);
                text-align: center;
                padding: 20px;
            }
            table {
                width: 80%;
                margin: 0 auto;
                border-collapse: collapse;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            th, td {
                padding: 12px;
                text-align: center;
                border: 1px solid #ddd;
            }
            th {
                background-color:rgb(190, 42, 42);
                color: white;
            }
            tr:nth-child(even) {
                background-color: #f9f9f9;
            }
            tr:hover {
                background-color: #f1f1f1;
            }
            h1 {
                font-size: 2rem;
                margin-bottom: 30px;
            }
            hr {
                border: 1px solid #ddd;
                margin: 20px 0;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>$title</h1>
            $content
            <div class='footer'>
                <p>حقوق النشر &copy; 2025 جميع الحقوق محفوظة</p>
            </div>
        </div>
    </body>
    </html>";
}

// الصفحة الرئيسية
if ($page == 'home') {
    showPage("متتبع اللياقة البدنية", "
        <a href='?page=login'>تسجيل الدخول</a> | 
        <a href='?page=register'>تسجيل جديد</a>      
    ");
}

// صفحة تسجيل الدخول
elseif ($page == 'login') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];

        
        $sql = "SELECT * FROM users WHERE username = ? AND email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            header("Location: ?page=dashboard");
            exit();
        } else {
            $login_error = "اسم المستخدم أو البريد الإلكتروني غير صحيح.";
        }
    }

    showPage("تسجيل الدخول", "
        <form method='post'>
            اسم المستخدم: <input type='text' name='username' required><br>
            البريد الالكتروني : <input type='email' name='email' required><br>
            <input type='submit' value='دخول'>
        </form>
        <p style='color: red;'>$login_error</p>
    ");
}

// صفحة التسجيل
elseif ($page == 'register') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $password);
        
        if ($stmt->execute()) {
            $register_success = "تم التسجيل بنجاح. يمكنك الآن تسجيل الدخول.";
        } else {
            $register_error = "حدث خطأ أثناء التسجيل. يرجى المحاولة مرة أخرى.";
        }
    }

    showPage("التسجيل", "
        <form method='post'>
            اسم المستخدم: <input type='text' name='username' required><br>
            البريد الالكتروني : <input type='email' name='email' required><br>
            كلمة المرور: <input type='password' name='password' required><br>
            <input type='submit' value='تسجيل'>
        </form>
        <p style='color: green;'>$register_success</p>
        <p style='color: red;'>$register_error</p>
    ");
}

// لوحة التحكم
elseif ($page == 'dashboard') {
    if (!isset($_SESSION['username'])) {
        header("Location: ?page=login");
        exit();
    }
    showPage("لوحة التحكم", "
        <p>مرحبًا، {$_SESSION['username']}!</p> 
        <a href='?page=calories'>حاسبة السعرات</a> | 
        <a href='?page=goals'>تحديد الأهداف</a> | 
        <a href='?page=logout'>تسجيل الخروج</a>
    ");
}
//صفحة حساب السعرات الحراريه 
elseif ($page == 'calories') {
    $result = ""; // متغير لحفظ النتيجة
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $weight = $_POST['weight'];
        $height = $_POST['height'];
        $age = $_POST['age'];
        $activity = $_POST['activity'];

    
        $bmr = 10 * $weight + 6.25 * $height - 5 * $age + 5;
        $calories = round($bmr * $activity); 

        // تخزين البيانات في قاعدة البيانات
        if (isset($_SESSION['username'])) {
            $username = $_SESSION['username'];

            // تأكد من وجود جدول `user_calories` في قاعدة البيانات مع الأعمدة المناسبة.
            $sql = "INSERT INTO user_calories (username, weight, height, age, activity, calories) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                $result = "<p style='color: red;'>حدث خطأ في التحضير للاستعلام.</p>";
            } else {
                // استخدم الـ `bind_param` مع الأنواع الصحيحة (s = string، i = integer)
                $stmt->bind_param("siiiii", $username, $weight, $height, $age, $activity, $calories);

                if ($stmt->execute()) {
                    $result = "<h2> احتياجك اليومي من السعرات: " . $calories . " سعرة حرارية</h2>";
                } else {
                    $result = "<p style='color: red;'>حدث خطأ أثناء حفظ البيانات. يرجى المحاولة مرة أخرى.</p>";
                }
            }
        } else {
            $result = "<p style='color: red;'>يجب أن تكون مسجلًا للدخول لحفظ بياناتك.</p>";
        }
    }

    showPage("حاسبة السعرات الحرارية", "
        <form method='post'>
            الوزن: <input type='number' name='weight' required><br>
            الطول: <input type='number' name='height' required><br>
            العمر: <input type='number' name='age' required><br>
            مستوى النشاط البدني :<select name='activity'>
                <option value='1'>قليل الحركة</option>
                <option value='2'>نشاط خفيف</option>
                <option value='3'>نشاط متوسط</option>
                <option value='4'>نشاط عالي</option>
                <option value='5'>نشاط مكثف</option>
            </select><br>
            <input type='submit' value='احسب'>
        </form>
        $result
    ");
}
// صفحة تفاصيل التمارين
elseif ($page == 'exercise_details') {
    if (!isset($_SESSION['goal'])) {
        header("Location: ?page=goals");
        exit();
    }

    $goal = $_SESSION['goal'];

    $exercises = [
        "زيادة الوزن" => "
            <table>
                <thead>
                    <tr>
                        <th>اليوم</th>
                        <th>التمرين</th>
                        <th>المجموعة</th>
                        <th>التكرارات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>اليوم 1</td><td>تمرين السكوات (Squats)</td><td>4</td><td>8-10</td></tr>
                    <tr><td>اليوم 1</td><td>تمرين البنش برس (Bench Press)</td><td>4</td><td>8-10</td></tr>
                    <tr><td>اليوم 2</td><td>تمرين العقلة (Pull-ups)</td><td>4</td><td>8-10</td></tr>
                    <tr><td>اليوم 2</td><td>تمرين الكتف (Shoulder Press)</td><td>4</td><td>8-10</td></tr>
                </tbody>
            </table>",

        "فقدان الوزن" => "
            <table>
                <thead>
                    <tr>
                        <th>اليوم</th>
                        <th>التمرين</th>
                        <th>المجموعة</th>
                        <th>التكرارات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>اليوم 1</td><td>تمرين السكوات (Squats)</td><td>3</td><td>15-20</td></tr>
                    <tr><td>اليوم 1</td><td>تمرين القفز (Jumping Jacks)</td><td>3</td><td>15-20</td></tr>
                    <tr><td>اليوم 2</td><td>تمرين العقلة (Pull-ups)</td><td>3</td><td>15-20</td></tr>
                    <tr><td>اليوم 2</td><td>تمرين الكتف (Shoulder Press)</td><td>3</td><td>15-20</td></tr>
                </tbody>
            </table>",

        "زيادة القوة" => "
            <table>
                <thead>
                    <tr>
                        <th>اليوم</th>
                        <th>التمرين</th>
                        <th>المجموعة</th>
                        <th>التكرارات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>اليوم 1</td><td>تمرين السكوات (Squats)</td><td>5</td><td>5-8</td></tr>
                    <tr><td>اليوم 1</td><td>تمرين البنش برس (Bench Press)</td><td>5</td><td>5-8</td></tr>
                    <tr><td>اليوم 2</td><td>تمرين العقلة (Pull-ups)</td><td>5</td><td>5-8</td></tr>
                    <tr><td>اليوم 2</td><td>تمرين الكتف (Shoulder Press)</td><td>5</td><td>5-8</td></tr>
                </tbody>
            </table>"
    ];

    showPage("تفاصيل التمارين ل $goal", $exercises[$goal] ?? "<p>الهدف غير معروف.</p>");
}
// صفحة تحديد الأهداف
elseif ($page == 'goals') {
    if (!isset($_SESSION['username'])) {
        header("Location: ?page=login");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $goal = $_POST['goal'];
        
        // تحديث الهدف في قاعدة البيانات
        $sql = "UPDATE users SET goal = ? WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $goal, $_SESSION['username']);
        
        if ($stmt->execute()) {
            $_SESSION['goal'] = $goal;  // حفظ الهدف في الجلسة
            header("Location: ?page=exercise_details&goal=" . urlencode($goal)); // التوجيه إلى صفحة التمارين الخاصة بالهدف
            exit();
        } else {
            $goal_error = "حدث خطأ أثناء حفظ الهدف. يرجى المحاولة مرة أخرى.";
        }
    }

    showPage("تحديد الأهداف", "
        <form method='post'>
            <label><h3>اختر هدفك </h3></label><br>
            <select name='goal'>
                <option value='زيادة الوزن'>زيادة الوزن</option>
                <option value='فقدان الوزن'>فقدان الوزن</option>
                <option value='زيادة القوة'>زيادة القوة</option>
            </select><br>
            <input type='submit' value='حفظ الهدف'>
        </form>
        <p style='color: red;'>$goal_error</p>
    ");
}
// تسجيل الخروج
elseif ($page == 'logout') {
    session_destroy();
    header("Location: ?page=home");
    exit();
}

// إغلاق الاتصال
$conn->close();
?>