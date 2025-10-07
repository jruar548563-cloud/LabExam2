<!DOCTYPE html>
<html>
<head>
    <title><?= $pageTitle ?? 'TechSkills Institute' ?></title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
        }
        body {
            font-family: Verdana, Verdana;
            background: linear-gradient(to right, #7c067eff, #2e052eff);
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        .container {
            background-color: rgba(187, 10, 193, 0.95);
            padding: 30px;
            margin-top: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 800px;
        }
        h1, h2 {
            text-align: center;
            color: #000000ff;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000000ff;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #6d0665ff;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 5px 0 0;
            box-sizing: border-box;
        }
        .submit-btn, .button {
            margin-top: 15px;
            padding: 10px 15px;
            background-color: #5608a3ff;
            color: white;
            border: none;
            border-radius: 4px;
            width: 100%;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        .submit-btn:hover, .button:hover {
            background-color: #840a86ff;
        }
        .edit-btn {
            background-color: #72f60dff;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
        .edit-btn:hover {
            background-color: #218838;
        }
        .delete-btn {
            background-color: #f12c60ff;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            opacity: 1;
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body>
<div class="container">


<script>
    setTimeout(() => {
        const msg = document.querySelector('.success');
        if (msg) {
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }
    }, 2000);
</script>
</html>