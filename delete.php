<?php
require_once('db.php');
if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // الحصول على بيانات المهمة قبل الحذف لعرضها في رسالة التأكيد
    $sql_select = "SELECT * FROM todos WHERE id='$id'";
    $result = mysqli_query($conn, $sql_select);
    $todo = mysqli_fetch_assoc($result);
    
    if($todo) {
        $sql_delete = "DELETE FROM todos WHERE id='$id'";
        if(mysqli_query($conn, $sql_delete)){
            // عرض صفحة تأكيد الحذف
            displayDeleteConfirmation($todo, true);
        } else {
            // عرض صفحة خطأ
            displayDeleteConfirmation($todo, false);
        }
    } else {
        // المهمة غير موجودة
        displayNotFound();
    }
} else {
    // لم يتم تقديم معرف المهمة
    header('Location: index.php');
    exit();
}

function displayDeleteConfirmation($todo, $success) {
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $success ? 'تم الحذف بنجاح' : 'خطأ في الحذف'; ?> - تطبيق قائمة المهام</title>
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

            .confirmation-container {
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
            }

            .success .icon {
                color: var(--success);
            }

            .error .icon {
                color: var(--danger);
            }

            .not-found .icon {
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

            .todo-details {
                background: #f8f9fa;
                border-radius: var(--border-radius);
                padding: 20px;
                margin: 20px 0;
                text-align: right;
                border-right: 4px solid var(--primary);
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
                border: none;
                cursor: pointer;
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

            @media (max-width: 768px) {
                .confirmation-container {
                    padding: 30px 20px;
                }
                
                h1 {
                    font-size: 1.5rem;
                }
                
                .icon {
                    font-size: 3rem;
                }
            }
        </style>
    </head>
    <body class="<?php echo $success ? 'success' : 'error'; ?>">
        <div class="confirmation-container">
            <div class="icon">
                <?php if($success): ?>
                    <i class="fas fa-check-circle"></i>
                <?php else: ?>
                    <i class="fas fa-exclamation-circle"></i>
                <?php endif; ?>
            </div>
            
            <h1>
                <?php if($success): ?>
                    تم الحذف بنجاح!
                <?php else: ?>
                    خطأ في الحذف
                <?php endif; ?>
            </h1>
            
            <?php if($success): ?>
                <p>تم حذف المهمة بنجاح من قائمة المهام.</p>
                
                <div class="todo-details">
                    <div class="todo-title"><?php echo htmlspecialchars($todo['title']); ?></div>
                    <div class="todo-content"><?php echo htmlspecialchars($todo['todo']); ?></div>
                </div>
                
                <p>يمكنك العودة إلى القائمة الرئيسية أو إضافة مهمة جديدة.</p>
                
                <div class="actions">
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-list"></i> العودة إلى القائمة الرئيسية
                    </a>
                </div>
            <?php else: ?>
                <p>عذراً، حدث خطأ أثناء محاولة حذف المهمة. يرجى المحاولة مرة أخرى.</p>
                
                <div class="actions">
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-arrow-right"></i> العودة إلى القائمة الرئيسية
                    </a>
                    <button onclick="window.history.back()" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> المحاولة مرة أخرى
                    </button>
                </div>
            <?php endif; ?>
            
            <div class="auto-redirect">
                سيتم توجيهك تلقائياً إلى القائمة الرئيسية خلال <span class="countdown" id="countdown">5</span> ثوانٍ
            </div>
        </div>

        <script>
            // العد التنازلي للتوجيه التلقائي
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
            
            // إلغاء التوجيه التلقائي إذا قام المستخدم بالنقر على أي زر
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
    exit();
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
            /* نفس الأنماط السابقة */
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

            .confirmation-container {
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

            @media (max-width: 768px) {
                .confirmation-container {
                    padding: 30px 20px;
                }
                
                h1 {
                    font-size: 1.5rem;
                }
                
                .icon {
                    font-size: 3rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="confirmation-container">
            <div class="icon">
                <i class="fas fa-search"></i>
            </div>
            
            <h1>المهمة غير موجودة</h1>
            
            <p>عذراً، لم نتمكن من العثور على المهمة التي تحاول حذفها. قد تكون已被 حذف مسبقاً.</p>
            
            <a href="index.php" class="btn">
                <i class="fas fa-list"></i> العودة إلى القائمة الرئيسية
            </a>
        </div>
    </body>
    </html>
    <?php
    exit();
}
?>