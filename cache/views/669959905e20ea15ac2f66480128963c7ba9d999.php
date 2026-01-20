<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 70%;
            margin: 50px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #e5e5e5;
            color: #222;
            font-weight: 600;
            border-bottom: 2px solid #d4d4d4;
        }

        td {
            border-bottom: 1px solid #e0e0e0;
            color: #444;
        }

        tr:hover {
            background: #fafafa;
        }

        a, button {
            background: #d4d4d4;
            color: #222;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.2s ease, box-shadow 0.2s ease;
            display: inline-block;
        }

        a:hover, button:hover {
            background: #c4c4c4;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .success {
            background: #f0f0f0;
            color: #333;
            padding: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #bdbdbd;
            border-radius: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #cfcfcf;
            font-size: 14px;
            background: #fafafa;
            color: #333;
            transition: border 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus {
            outline: none;
            border-color: #a3a3a3;
            box-shadow: 0 0 0 3px rgba(163, 163, 163, 0.2);
            background: #ffffff;
        }
    </style>
</head>
<body>

<div class="container">
    <?php echo $__env->yieldContent('content'); ?>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\workshop8\app\views/layouts/master.blade.php ENDPATH**/ ?>