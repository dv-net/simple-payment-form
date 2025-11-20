<?php

// provide your customer's identification to recognise him later
$uniqueId = uniqid();

// provide your shop's payment link here for API-free access
$targetBaseUrl = "https://go.dv-net.dev/pay/store/32084a76-ece3-40b3-973a-0912610a7da9/$uniqueId";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // In this example user provide all data, but usually you want to do it itself
    $allowedKeys = array('email', 'ip', 'store_external_id', 'amount', 'currency');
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
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding-top: 50px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 350px; }
        h2 { margin-top: 0; text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;
        }
        button {
            width: 100%; padding: 10px; background-color: #28a745; color: white; border: none;
            border-radius: 4px; cursor: pointer; font-size: 16px;
        }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h2>Enter your data</h2>
    <form method="POST" action="">

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="user@example.com" required>
        </div>

        <div class="form-group">
            <label for="ip">IP address:</label>
            <input type="text" name="ip" id="ip" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
        </div>

        <div class="form-group">
            <label for="amount">Amount:</label>
            <input type="text" name="amount" id="amount" placeholder="100.00" required>
        </div>

        <div class="form-group">
            <label for="currency">Currency:</label>
            <input type="text" name="currency" id="currency" value="USDT.Tron" placeholder="USDT.Tron">
        </div>

        <button type="submit">Send and pay!</button>
    </form>
</div>

</body>
</html>