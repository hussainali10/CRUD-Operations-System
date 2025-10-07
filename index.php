<?php
include "db.php";
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $todo = $_POST['todo'];
    $title = $_POST['title'];
    $sql = "INSERT INTO todos (title , todo) VALUES('$title' , '$todo')";
    $result = mysqli_query($conn , $sql);
    if($result){
        echo "<div class='alert success' id='alert'>
                <i class='fas fa-check-circle'></i>
                <span>تم إضافة المهمة بنجاح!</span>
                <button onclick='closeAlert()'><i class='fas fa-times'></i></button>
              </div>";
    } else {
        echo "<div class='alert error' id='alert'>
                <i class='fas fa-exclamation-circle'></i>
                <span>حدث خطأ أثناء إضافة المهمة!</span>
                <button onclick='closeAlert()'><i class='fas fa-times'></i></button>
              </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق قائمة المهام</title>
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
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
        }

        h1 {
            color: var(--primary);
            font-size: 2.5rem;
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
            background: linear-gradient(to right, var(--primary), var(--success));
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
            padding: 25px;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }

        .input-field {
            width: 100%;
            padding: 12px 15px;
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
            display: inline-block;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(67, 97, 238, 0.4);
        }

        .btn i {
            margin-left: 8px;
        }

        .alert {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
            animation: slideIn 0.5s ease;
        }

        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }

        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }

        .alert i {
            margin-left: 10px;
            font-size: 1.2rem;
        }

        .alert button {
            background: none;
            border: none;
            margin-right: auto;
            cursor: pointer;
            color: inherit;
            font-size: 1.1rem;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .table-container {
            overflow-x: auto;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }

        th {
            padding: 15px 12px;
            text-align: right;
            font-weight: 600;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e1e5ee;
        }

        tbody tr {
            transition: var(--transition);
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
        }

        .btn-delete {
            background-color: var(--danger);
            color: white;
        }

        .btn-update {
            background-color: var(--warning);
            color: white;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-action i {
            margin-left: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }

        .timestamp {
            color: var(--gray);
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 10px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .card {
                padding: 15px;
            }
            
            th, td {
                padding: 10px 8px;
            }
            
            .btn-action {
                padding: 5px 8px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-tasks"></i> تطبيق قائمة المهام</h1>
            <p class="subtitle">نظم مهامك اليومية بسهولة وفعالية</p>
        </header>

        <div class="card">
            <h2><i class="fas fa-plus-circle"></i> إضافة مهمة جديدة</h2>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                <div class="form-group">
                    <label for="title"><i class="fas fa-heading"></i> عنوان المهمة</label>
                    <input type="text" id="title" name="title" class="input-field" placeholder="أدخل عنوان المهمة" required>
                </div>
                <div class="form-group">
                    <label for="todo"><i class="fas fa-sticky-note"></i> تفاصيل المهمة</label>
                    <input type="text" id="todo" name="todo" class="input-field" placeholder="أدخل تفاصيل المهمة" required>
                </div>
                <button type="submit" class="btn"><i class="fas fa-plus"></i> إضافة المهمة</button>
            </form>
        </div>

        <div class="card">
            <h2><i class="fas fa-list"></i> قائمة المهام</h2>
            <?php 
                $res = mysqli_query($conn , "SELECT * FROM todos ORDER BY id DESC");
                if(mysqli_num_rows($res) > 0){
            ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العنوان</th>
                            <th>التفاصيل</th>
                            <th>تاريخ الإضافة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            foreach($res as $row){
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['title'] ?></td>
                            <td><?= $row['todo'] ?></td>
                            <td class="timestamp"><?= $row['date'] ?></td>
                            <td>
                                <div class="actions">
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn-action btn-delete" onclick="return confirm('هل أنت متأكد من حذف هذه المهمة؟')">
                                        <i class="fas fa-trash"></i> حذف
                                    </a>
                                    <a href="update.php?id=<?= $row['id'] ?>" class="btn-action btn-update">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
                } else {
            ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>لا توجد مهام حالياً</h3>
                <p>ابدأ بإضافة مهمة جديدة باستخدام النموذج أعلاه</p>
            </div>
            <?php
                }
            ?>
        </div>
    </div>

    <script>
        // إغلاق رسائل التنبيه تلقائياً بعد 5 ثوانٍ
        setTimeout(function() {
            const alert = document.getElementById('alert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);

        function closeAlert() {
            const alert = document.getElementById('alert');
            if (alert) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }
    </script>
</body>
</html>