<?php
session_start();

 $dbHost = "localhost";
 $dbUser = "root";
 $dbPassword = "";
 $dbName = "contactme";

 try{
     $dsn = "mysql:host=" . $dbHost . ";dbname=" . $dbName;
     $pdo = new PDO($dsn, $dbUser, $dbPassword);
    } catch(PDOException $e) {
        echo "DB Connection Failed: " . $e->getMessage();
    }

$status = "";
if($_SERVER['REQUEST_METHOD']== 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $captcha = $_POST['captcha'];


    if(empty($name) || empty($email) || empty($message)) {
    $status = "All fields are compulsory.";
    } else{
        if(strlen($name)>=255 || !preg_match("/^[a-zA-Z-'\s]+$/",$name)){
        $status = "Please enter a valid name";
        } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
          $status = "Please enter a valid email";
          if(!isset($_SESSION['CODE'])){
            $status = "Captcha not found, please try again";
        }
        } else if($_SESSION['CODE'] != $captcha){
            $status = "Please enter valid captcha code";
            
         } else {

          $sql = "INSERT INTO contactinfo (name, email ,message)
          VALUES (:name, :email, :message)";

          $stmt = $pdo->prepare($sql);
          
          $stmt->execute(['name' => $name, 'email' => $email, 'message' => $message]);
          
          $status ="Your message was sent";
          $name = "";
          $email = "";
          $message= "";
          $captcha = "";
    }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
    <link rel="stylesheet" href="../Css/styleform.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <h1></h1>
        <h1></h1>
        <h1></h1>
        <h1></h1>
        <h1>Contacteaza-ne</h1>
        <form action="" method="POST" class="main-form">
            <form id="frmCaptcha">
            <div class="form-group">
                <label for="name">Full name</label>
                <input type="text" name= "name" id="name" class="input"
                    value="<?php if($_SERVER['REQUEST_METHOD']== 'POST' ) echo $name ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" class="input"
                    value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' ) echo $email ?>">
            </div>
            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea name="message" id="message" cols="30" rows="10" 
                    class="input text"><?php if($_SERVER['REQUEST_METHOD'] == 'POST' ) echo $message ?></textarea>
            </div>
            <div class="form-group"> 
                <label for="captcha" class="captcha-label">Captcha</label>
                <input type="text" name="captcha" id="captcha" class="input captcha-input"
                    value="<?php if($_SERVER['REQUEST_METHOD']== 'POST' ) echo $captcha ?>">
            </div>
            <div class="input" style="margin-top:26px;" >
                <img src="captcha.php"/>
            <input type="submit" class="button" value="Submit">
            <div class="form-status">
                <?php echo $status ?>
            </div>
        </div>
        </form>
    </div>
    <nav>
        <div id="logo-img">
            <a href="#">
                <img src="../img/logo.png" alt="HSebCod LoGo">

            </a>
        </div>
        <div id ="menu-icon">
            <h3>SpartanGym</h3>
            <i class="fas fa-bars"></i>

        </div>
        <ul>
            
            <li>
                <a  href="../index.html">Home</a>
            </li>
            <li>
                <a href="../Html/Produse.html">Listă produse</a>
            </li>
            <li>
                <a href="../Html/Servicii.html">Listă servicii</a>
            </li>
            <li>
                <a href="../Html/about.html">Despre noi</a>
            </li>
            <li>
                <a href="../Html/Program.html">Program</a>
            </li>
            <li>
                <a class="active" href="http://localhost/contactme/SiteWebHolteaSebastian/php/index.php">Contacteaza-ne</a>
            </li>
            <li>
                <div id="search-icon">
                    <i class="fas fa-search"></i>
                </div>
            </li>
        </ul>
    </nav>
        </script>
    <script src="../JavaScript/mainform.js"></script>
</body>
</html>