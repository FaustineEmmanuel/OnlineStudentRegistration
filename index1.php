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

    <style>
        .btn-login:hover {
            animation: pulse 1s;
            animation-iteration-count: 1;
        }
        .login-box {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        body {
            background-color: #f5f5f5;
        }
.news{
    height: 2000000px;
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

<!-- MENU SECTION -->
<section class="menu-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- Menu is already in header -->
            </div>
        </div>
    </div>
</section>

<!-- LOGIN CONTENT -->
<div class="content-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4 class="page-head-line animate__animated animate__fadeInDown">Please Login To Enter</h4>
            </div>
        </div>

        <!-- ERROR MESSAGE -->
        <div class="row">
            <div class="col-md-6">
                <span style="color:red;" class="animate__animated <?php echo isset($_SESSION['errmsg']) && $_SESSION['errmsg'] != '' ? 'animate__shakeX' : ''; ?>">
                    <?php echo htmlentities($_SESSION['errmsg']); ?>
                    <?php $_SESSION['errmsg'] = ""; ?>
                </span>
            </div>
        </div>

        <!-- FORM AND NEWS -->
        <form name="admin" method="post">
            <div class="row d-flex">
                <!-- LOGIN FORM -->
                <div class="col-md-6 login-box animate__animated animate__zoomIn">
                    <label>Username : </label>
                    <input type="text" name="regno" class="form-control" required />
                    <label>Enter Password :  </label>
                    <input type="password" name="password" class="form-control" required />
                    <hr />
                    <button type="submit" name="submit" class="btn btn-info btn-login">
                        <span class="glyphicon glyphicon-user"></span> &nbsp;Log Me In
                    </button>
                </div>

<!-- NEWS SECTION -->
<div class="col-md-6 animate__animated animate__fadeInLeft d-flex" style="height: 700px;">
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
                $sql = mysqli_query($con, "SELECT * FROM news");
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

<!-- FOOTER -->
<?php include('includes/footer.php'); ?>

<!-- JS Scripts -->
<script src="assets/js/jquery-1.11.1.js"></script>
<script src="assets/js/bootstrap.js"></script>

</body>
</html>