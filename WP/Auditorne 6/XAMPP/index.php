<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moja jednostavna PHP Website</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        h1 {
            color: #0056b3;
        }
        .content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
align-items: center;
        }
        footer {
            margin-top: 30px;
            text-align: center;
            color: #777;
        }

	img {
             display: block;
	     margin: auto;
	     display: flex;.
	     align-items: center;
             max-width: 50%;
             max-height: 50%;
	     align-items: center;
        }
    


    </style>
</head>
<body>
    <div class="content">
        <h1>Dobrodošli na Moju jednostavnu PHP web stranicu!</h1>
        <?php
            // PHP code can be embedded directly within the HTML
            $name = "posjetitelju";
            echo "<p>Pozdrav, " . $name . "! Danas je " . date("l, F j, Y") . ".</p>";
            echo "<p>Ovo je osnovni primjer web stranice s omogućenim PHP-om.</p>";
        ?>
        <p>Ovdje možete dodati više HTML-a i PHP logike kako biste proširili svoju web stranicu.</p>
<img src="my_coffee.jpg" alt="Centered Image">    
</div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Web programiranje 2025. Sva prava pridržana.</p>
    </footer>
</body>
</html>