<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>
        SheSafe – Women Safety & Emergency Help System
    </title>

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <script src="script.js"></script>


    <?php include "header.php"; ?>


    <main>
       

        <button  href="tel:112" onclick="sosAlert()" type="button" id="sos-button">
            SOS - Emergency Help
        </button>
        <p id="status">Click the SOS button in case of emergency.</p>


        <section id="emergency-numbers">
            <h2>Emergency Numbers</h2>
            <p>Emergency Response Center: 112</p>
            <p>Women Helpline: 1091</p>
            <p>Child Helpline: 1098</p>
            <p>Ambulance: 108</p>
        </section>
    </main>

    <footer>
         <p>&copy; 2026 SheSafe | Women Safety & Emergency Help System 
        </p>
    </footer>
       
</body>
</html>