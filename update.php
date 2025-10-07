<?php
include "db.php";

// التحقق من وجود المعرف ومعالجة الأخطاء
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$r = mysqli_query($conn, "SELECT * FROM todos WHERE id='$id'");

if(mysqli_num_rows($r) == 0) {
    // إذا لم توجد المهمة
    displayNotFound();
    exit();
}

$res = mysqli_fetch_assoc($r);
$title = $res['title'];
$todo = $res['todo'];

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $temp1 = mysqli_real_escape_string($conn, $_POST['todo']);
    $temp2 = mysqli_real_escape_string($conn, $_POST['title']);
    
    $sql = "UPDATE todos SET title ='$temp2', todo ='$temp1' WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    
    if($result){
        displaySuccessMessage($temp2, $temp1);
        exit();
    } else {
        displayErrorMessage();
        exit();
    }
}

function displayNotFound() {
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>المهمة غير موجودة - تطبيق قائمة المهام</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary: #4361ee;
                --primary-light: #4895ef;
                --secondary: #3f37c9;
                --success: #4cc9f0;
                --danger: #f72585;
                --warning: #f8961e;
                --light: #f8f9fa;
                --dark: #212529;
                --gray: #6c757d;
                --border-radius: 12px;
                --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                --transition: all 0.3s ease;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            body {
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .error-container {
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--box-shadow);
                padding: 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
                animation: fadeIn 0.5s ease;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .icon {
                font-size: 4rem;
                margin-bottom: 20px;
                color: var(--warning);
            }

            h1 {
                color: var(--dark);
                margin-bottom: 15px;
                font-size: 1.8rem;
            }

            p {
                color: var(--gray);
                margin-bottom: 25px;
                line-height: 1.6;
            }

            .btn {
                display: inline-block;
                padding: 12px 25px;
                border-radius: var(--border-radius);
                font-size: 1rem;
                font-weight: 600;
                text-decoration: none;
                transition: var(--transition);
                background: linear-gradient(to right, var(--primary), var(--secondary));
                color: white;
                box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 14px rgba(67, 97, 238, 0.4);
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="icon">
                <i class="fas fa-search"></i>
            </div>
            <h1>المهمة غير موجودة</h1>
            <p>عذراً، لم نتمكن من العثور على المهمة التي تحاول تعديلها.</p>
            <a href="index.php" class="btn">
                <i class="fas fa-arrow-right"></i> العودة إلى القائمة الرئيسية
            </a>
        </div>
    </body>
    </html>
    <?php
}

function displaySuccessMessage($title, $todo) {
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>تم التحديث بنجاح - تطبيق قائمة المهام</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary: #4361ee;
                --primary-light: #4895ef;
                --secondary: #3f37c9;
                --success: #4cc9f0;
                --danger: #f72585;
                --warning: #f8961e;
                --light: #f8f9fa;
                --dark: #212529;
                --gray: #6c757d;
                --border-radius: 12px;
                --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                --transition: all 0.3s ease;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            body {
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .success-container {
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--box-shadow);
                padding: 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
                animation: fadeIn 0.5s ease;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .icon {
                font-size: 4rem;
                margin-bottom: 20px;
                color: var(--success);
            }

            h1 {
                color: var(--dark);
                margin-bottom: 15px;
                font-size: 1.8rem;
            }

            p {
                color: var(--gray);
                margin-bottom: 25px;
                line-height: 1.6;
            }

            .todo-details {
                background: #f8f9fa;
                border-radius: var(--border-radius);
                padding: 20px;
                margin: 20px 0;
                text-align: right;
                border-right: 4px solid var(--success);
            }

            .todo-title {
                font-weight: bold;
                color: var(--dark);
                margin-bottom: 8px;
                font-size: 1.1rem;
            }

            .todo-content {
                color: var(--gray);
            }

            .btn {
                display: inline-block;
                padding: 12px 25px;
                border-radius: var(--border-radius);
                font-size: 1rem;
                font-weight: 600;
                text-decoration: none;
                transition: var(--transition);
                margin: 5px;
            }

            .btn-primary {
                background: linear-gradient(to right, var(--primary), var(--secondary));
                color: white;
                box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 14px rgba(67, 97, 238, 0.4);
            }

            .btn-secondary {
                background: #e9ecef;
                color: var(--dark);
            }

            .btn-secondary:hover {
                background: #dee2e6;
                transform: translateY(-2px);
            }

            .auto-redirect {
                margin-top: 20px;
                color: var(--gray);
                font-size: 0.9rem;
            }

            .countdown {
                font-weight: bold;
                color: var(--primary);
            }
        </style>
    </head>
    <body>
        <div class="success-container">
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>تم التحديث بنجاح!</h1>
            <p>تم تحديث المهمة بنجاح في قائمة المهام.</p>
            
            <div class="todo-details">
                <div class="todo-title"><?php echo htmlspecialchars($title); ?></div>
                <div class="todo-content"><?php echo htmlspecialchars($todo); ?></div>
            </div>
            
            <div class="actions">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-list"></i> العودة إلى القائمة
                </a>
                <a href="update.php?id=<?php echo $_GET['id']; ?>" class="btn btn-secondary">
                    <i class="fas fa-edit"></i> تعديل مرة أخرى
                </a>
            </div>
            
            <div class="auto-redirect">
                سيتم توجيهك تلقائياً إلى القائمة خلال <span class="countdown" id="countdown">5</span> ثوانٍ
            </div>
        </div>

        <script>
            let seconds = 5;
            const countdownElement = document.getElementById('countdown');
            const countdownInterval = setInterval(() => {
                seconds--;
                countdownElement.textContent = seconds;
                
                if (seconds <= 0) {
                    clearInterval(countdownInterval);
                    window.location.href = 'index.php';
                }
            }, 1000);
            
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', () => {
                    clearInterval(countdownInterval);
                    document.querySelector('.auto-redirect').style.display = 'none';
                });
            });
        </script>
    </body>
    </html>
    <?php
}

function displayErrorMessage() {
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>خطأ في التحديث - تطبيق قائمة المهام</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            /* نفس أنماط الصفحة السابقة مع تعديلات طفيفة */
            :root {
                --primary: #4361ee;
                --primary-light: #4895ef;
                --secondary: #3f37c9;
                --success: #4cc9f0;
                --danger: #f72585;
                --warning: #f8961e;
                --light: #f8f9fa;
                --dark: #212529;
                --gray: #6c757d;
                --border-radius: 12px;
                --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                --transition: all 0.3s ease;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            body {
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .error-container {
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--box-shadow);
                padding: 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
                animation: fadeIn 0.5s ease;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .icon {
                font-size: 4rem;
                margin-bottom: 20px;
                color: var(--danger);
            }

            h1 {
                color: var(--dark);
                margin-bottom: 15px;
                font-size: 1.8rem;
            }

            p {
                color: var(--gray);
                margin-bottom: 25px;
                line-height: 1.6;
            }

            .btn {
                display: inline-block;
                padding: 12px 25px;
                border-radius: var(--border-radius);
                font-size: 1rem;
                font-weight: 600;
                text-decoration: none;
                transition: var(--transition);
                margin: 5px;
            }

            .btn-primary {
                background: linear-gradient(to right, var(--primary), var(--secondary));
                color: white;
                box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 14px rgba(67, 97, 238, 0.4);
            }

            .btn-secondary {
                background: #e9ecef;
                color: var(--dark);
            }

            .btn-secondary:hover {
                background: #dee2e6;
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h1>خطأ في التحديث</h1>
            <p>عذراً، حدث خطأ أثناء محاولة تحديث المهمة. يرجى المحاولة مرة أخرى.</p>
            
            <div class="actions">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> العودة إلى القائمة
                </a>
                <button onclick="window.history.back()" class="btn btn-secondary">
                    <i class="fas fa-undo"></i> المحاولة مرة أخرى
                </button>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المهمة - تطبيق قائمة المهام</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border-radius: 12px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
            color: var(--dark);
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
        }

        h1 {
            color: var(--primary);
            font-size: 2.2rem;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
        }

        h1:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--warning));
            border-radius: 2px;
        }

        .subtitle {
            color: var(--gray);
            font-size: 1.1rem;
        }

        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.1rem;
        }

        .input-field {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e5ee;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: #f8f9fa;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--primary);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to right, var(--warning), #f9c74f);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: var(--border-radius);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            box-shadow: 0 4px 10px rgba(248, 150, 30, 0.3);
            margin: 10px 5px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(248, 150, 30, 0.4);
        }

        .btn i {
            margin-left: 8px;
        }

        .btn-secondary {
            background: #6c757d;
            box-shadow: 0 4px 10px rgba(108, 117, 125, 0.3);
        }

        .btn-secondary:hover {
            box-shadow: 0 6px 14px rgba(108, 117, 125, 0.4);
        }

        .actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .current-task {
            background: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 25px;
            border-right: 4px solid var(--warning);
        }

        .current-task h3 {
            color: var(--dark);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .current-task h3 i {
            margin-left: 10px;
            color: var(--warning);
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 10px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .card {
                padding: 20px;
            }
            
            .actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-edit"></i> تعديل المهمة</h1>
            <p class="subtitle">قم بتعديل المهمة الحالية واضغط على تحديث</p>
        </header>

        <div class="card">
            <div class="current-task">
                <h3><i class="fas fa-info-circle"></i> المهمة الحالية</h3>
                <p><strong>العنوان:</strong> <?php echo htmlspecialchars($title); ?></p>
                <p><strong>التفاصيل:</strong> <?php echo htmlspecialchars($todo); ?></p>
            </div>

            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . '?id=' . $id); ?>" method="post">
                <div class="form-group">
                    <label for="title"><i class="fas fa-heading"></i> عنوان المهمة الجديد</label>
                    <input type="text" id="title" name="title" class="input-field" 
                           placeholder="أدخل العنوان الجديد للمهمة" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="todo"><i class="fas fa-sticky-note"></i> تفاصيل المهمة الجديدة</label>
                    <input type="text" id="todo" name="todo" class="input-field" 
                           placeholder="أدخل التفاصيل الجديدة للمهمة" value="<?php echo htmlspecialchars($todo); ?>" required>
                </div>
                
                <div class="actions">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> تحديث المهمة
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> إلغاء والعودة
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>