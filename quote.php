<?php
// Array of quotes
$quotes = [
    "The best way to predict the future is to invent it.",
    "Success is not final; failure is not fatal: It is the courage to continue that counts.",
    "Life is 10% what happens to us and 90% how we react to it.",
    "The only limit to our realization of tomorrow is our doubts of today.",
    "Don't watch the clock; do what it does. Keep going.",
    "Believe you can and you're halfway there.",
    "Do something today that your future self will thank you for."
];

// Pick a random quote
$random_quote = $quotes[array_rand($quotes)];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Random Quote Generator</title>
    <style>
        body {
            background: #f7f7f7;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .quote-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .quote {
            font-size: 1.2rem;
            font-style: italic;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <div class="quote-box">
        <div class="quote">
            <?php echo $random_quote; ?>
        </div>

        <form method="post">
            <button type="submit">Show Another Quote</button>
        </form>
    </div>
</body>
</html>
