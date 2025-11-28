<?php

// provide your customer's identification to recognise him later
$uniqueId = uniqid();

// provide your shop's payment link here for API-free access
$targetBaseUrl = "https://demo.dv.net/pay/store/YOUR-ACTUAL-UUID-HERE/$uniqueId";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // In this example user provide all data, but usually you want to do it itself
    $allowedKeys = array('email', 'ip', 'store_external_id', 'amount', 'currency', 'id');
    $dataToRedirect = array();

    foreach ($allowedKeys as $key) {
        if (isset($_POST[$key]) && trim($_POST[$key]) !== '') {
            $dataToRedirect[$key] = trim($_POST[$key]);
        }
    }

    $queryString = http_build_query($dataToRedirect);

    $finalUrl = $targetBaseUrl . '?' . $queryString;

    header('Location: ' . $finalUrl);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple payment form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }

        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        details {
            margin-bottom: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 8px;
            background-color: #f9f9f9;
        }

        summary {
            cursor: pointer;
            font-size: 14px;
            color: #555;
            font-weight: bold;
            outline: none;
        }

        summary:hover {
            color: #333;
        }

        .spoiler-content {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Enter your data</h2>
    <form method="POST" action="">

        <div class="form-group">
            <label for="id">ID:</label>
            <input type="text" name="id" id="id" value="<?= $uniqueId ?>" required>
        </div>

        <div class="form-group">
            <label for="amount">Amount:</label>
            <input type="text" name="amount" id="amount" placeholder="100.00" required>
        </div>

        <div class="form-group">
            <label for="currency">Currency:</label>
            <input type="text" name="currency" id="currency" value="USDT.Tron" placeholder="USDT.Tron">
        </div>

        <details>
            <summary>Optional</summary>

            <div class="spoiler-content">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" placeholder="user@example.com">
                </div>

                <div class="form-group">
                    <label for="ip">IP address:</label>
                    <input type="text" name="ip" id="ip" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
                </div>
            </div>
        </details>
        <button type="submit">Send and pay!</button>
    </form>
</div>

</body>
</html>