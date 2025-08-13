<?php
session_start();
error_reporting(0);
include("includes/config.php");
if(isset($_POST['submit']))
{
    $regno=$_POST['regno'];
    $password=md5($_POST['password']);
$query=mysqli_query($con,"SELECT * FROM students WHERE StudentRegno='$regno' and password='$password'");
$num=mysqli_fetch_array($query);
if($num>0)
{
$_SESSION['login']=$_POST['regno'];
$_SESSION['id']=$num['studentRegno'];
$_SESSION['sname']=$num['studentName'];
$uip=$_SERVER['REMOTE_ADDR'];
$status=1;
$log=mysqli_query($con,"insert into userlog(studentRegno,userip,status) values('".$_SESSION['login']."','$uip','$status')");
header("location:http:change-password.php");
}else{
$_SESSION['errmsg']="Invalid Reg no or Password";
header("location:http:index.php");
}
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Student Login</title>

    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/animate.css-main/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">


    <style>
        /* Animated Background Color */
        body {
            font-family: 'Poppins', sans-serif; /* Applied Google Font */
            background: linear-gradient(45deg, #ff6b6b, #ffda79, #8c7ae6, #1dd1a1, #feca57, #54a0ff, #ee5253);
            background-size: 400% 400%;
            animation: gradientBackground 15s ease infinite;
            color: #333; /* Default text color */
            margin: 0;
            padding: 0;
            overflow-x: hidden; /* Prevent horizontal scroll for snowfall */
        }

        @keyframes gradientBackground {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Snowfall Background */
        .snow-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none; /* Allows clicks through the snow */
            z-index: -1; /* Puts snow behind content */
            overflow: hidden;
        }

        .snowflake {
            position: absolute;
            background-color: white;
            border-radius: 50%;
            opacity: 0.8;
            animation: fall linear infinite;
        }

        @keyframes fall {
            0% { transform: translateY(-100px); opacity: 0; }
            10% { opacity: 0.8; }
            100% { transform: translateY(100vh); opacity: 0; }
        }

        /* Fireworks Animation (Basic CSS burst simulation) */
        .fireworks-burst {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 10px;
            height: 10px;
            background-color: transparent;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            animation: explode 0.8s forwards;
            opacity: 0;
            z-index: 9999;
        }

        @keyframes explode {
            0% {
                transform: translate(-50%, -50%) scale(0);
                opacity: 1;
                box-shadow: 0 0 0 5px rgba(255, 255, 0, 0.7),
                            0 0 0 10px rgba(255, 165, 0, 0.6),
                            0 0 0 15px rgba(255, 0, 0, 0.5);
            }
            100% {
                transform: translate(-50%, -50%) scale(1.5);
                opacity: 0;
                box-shadow: 0 0 0 50px transparent,
                            0 0 0 100px transparent,
                            0 0 0 150px transparent;
            }
        }

        /* Login Button Hover & Pulse */
        .btn-login {
            transition: all 0.3s ease-in-out; /* Smooth transition for all properties */
            padding: 12px 25px; /* Slightly larger button */
            font-weight: 600;
            border-radius: 8px; /* Slightly more rounded */
        }
        .btn-login:hover {
            transform: translateY(-3px); /* Lift button on hover */
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3); /* Add shadow */
            animation: pulse 1s; /* Keep pulse */
            animation-iteration-count: 1;
        }


        /* Login Box Styling - Glassmorphism */
        .login-box {
            background-color: rgba(255, 255, 255, 0.15); /* Semi-transparent white */
            backdrop-filter: blur(10px); /* Frosted glass effect */
            border: 1px solid rgba(255, 255, 255, 0.2); /* Subtle border */
            padding: 40px; /* More padding */
            border-radius: 15px; /* More rounded corners */
            margin-top: 30px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); /* Stronger, modern shadow */
            transition: transform 0.3s ease;
        }
        .login-box:hover {
            transform: translateY(-5px);
        }

        /* Stylish Input Focus Effects */
        .form-control {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px 15px;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent background */
            color: #333;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.6); /* More prominent shadow on focus */
            outline: none;
            background-color: #fff; /* Opaque on focus */
        }

        /* Form Icon Animation */
        .login-icon {
            font-size: 80px; /* Larger icon */
            color: #007bff; /* Blue color */
            text-align: center;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite; /* Floating animation */
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .news {
            height: auto;
            max-height: 500px;
            overflow: hidden;
        }

        /* News Section Styling */
        .alert-info {
            background-color: rgba(217, 237, 247, 0.95);
            border-color: rgba(188, 232, 241, 0.95);
            color: #31708f;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .new-icon {
            font-size: 1.4em;
            margin-left: 10px;
            padding: 4px 10px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff4dd2, #6600ff, #00e6e6);
            color: #fff;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.7);
            animation: blinkColor 1.5s infinite;
        }

        .gold-star {
            color: gold;
            margin-right: 6px;
        }

        .new-text {
            text-shadow: 1px 1px 2px #000;
        }

        @keyframes blinkColor {
            0%, 100% { opacity: 1; filter: brightness(100%); }
            50% { opacity: 0.4; filter: brightness(150%); }
        }

        /* Animate.css overrides for better visibility */
        .animate__animated {
            animation-duration: 1s;
            animation-fill-mode: both;
        }

        /* Adjustments for general layout */
        .content-wrapper {
            padding: 60px 0;
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            margin: auto;
        }
        .row.d-flex {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
        }
        .col-md-6 {
            margin-bottom: 20px;
        }

        /* Custom scrollbar for marquee */
        marquee ul {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 15px;
            box-sizing: border-box;
            scrollbar-width: thin;
            scrollbar-color: #888 #f1f1f1;
        }

        marquee ul::-webkit-scrollbar {
            width: 8px;
        }

        marquee ul::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        marquee ul::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        marquee ul::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

    </style>
</head>

<body>
   <?php include('includes/header.php');?>

   <section class="menu-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="navbar-collapse collapse ">
                        <ul id="menu-top" class="nav navbar-nav navbar-right">
                            <li><a href="student-registration.php">Registration</a></li>
                            <li><a href="index.php">Student Login</a></li>
                            <li><a href="admin/index.php">Login as Admin</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

<div class="snow-container" id="snow-container"></div>

<div id="fireworks-container"></div>

<audio id="loginSound" src="assets/sounds/success.mp3" preload="auto"></audio>
<div class="content-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4 class="page-head-line animate__animated animate__fadeInDown">Please Login To Enter</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <span style="color:red;" class="animate__animated <?php echo isset($_SESSION['errmsg']) && $_SESSION['errmsg'] != '' ? 'animate__shakeX' : ''; ?>">
                    <?php echo htmlentities($_SESSION['errmsg']); ?>
                    <?php $_SESSION['errmsg'] = ""; ?>
                </span>
            </div>
        </div>

        <form name="admin" method="post" id="loginForm">
            <div class="row d-flex">
                <div class="col-md-6 login-box animate__animated animate__zoomIn">
                    <div class="text-center login-icon">
                        <i class="fa fa-user-circle"></i>
                    </div>
                    <label for="regno">Username : </label>
                    <input type="text" name="regno" id="regno" class="form-control" required />
                    <label for="password">Enter Password :  </label>
                    <input type="password" name="password" id="password" class="form-control" required />
                    <hr />
                    <button type="submit" name="submit" class="btn btn-info btn-login" id="loginButton">
                        <span class="glyphicon glyphicon-user" id="loginButtonIcon"></span> &nbsp;<span id="loginButtonText">Log Me In</span>
                    </button>
                </div>

                <div class="col-md-6 animate__animated animate__fadeInLeft d-flex" style="height: auto;">
                    <div class="alert alert-info">
                        <strong>
                            <i class="fa fa-bullhorn"></i>
                            Latest News / Updates
                            <span class="new-icon animate__animated animate__flash animate__infinite">
                                <i class="fa fa-star gold-star"></i> <span class="new-text">NEW</span>
                            </span>
                        </strong>
                        <marquee direction='up' scrollamount="2" onmouseover="this.stop();" onmouseout="this.start();">
                            <ul style="list-style: none; padding-left: 0;">
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM news ORDER BY postingDate DESC LIMIT 5"); // Limit news items
                                $cnt = 1;
                                while ($row = mysqli_fetch_array($sql)) {
                                ?>
                                    <li class="animate__animated animate__bounceInLeft" style="animation-delay: <?php echo $cnt * 0.2; ?>s;">
                                        <i class="fa fa-newspaper-o text-primary"></i>
                                        <a href="news-details.php?nid=<?php echo htmlentities($row['id']); ?>" style="margin-left: 5px;">
                                            <?php echo htmlentities($row['newstitle']); ?> - <?php echo htmlentities($row['postingDate']); ?>
                                        </a>
                                    </li>
                                <?php $cnt++; } ?>
                            </ul>
                        </marquee>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="assets/js/jquery-1.11.1.js"></script>
<script src="assets/js/bootstrap.js"></script>



</body>
</html>
