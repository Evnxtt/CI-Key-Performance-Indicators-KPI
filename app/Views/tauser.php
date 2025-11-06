<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="css/app.css">
    <title><?= $title; ?></title>
</head>

<body>
    <?php if (session()->getFlashdata('Message')) { ?>
        <div class="alert alert-danger">
            <script>
                alert('<?= session()->getFlashdata('Message') ?> ')
            </script>
        </div>
    <?php } ?>
    <div class="bg-image"></div>
    <div class="container">
        <div class="signin-signup">
            <form action="/TahunAnggaranUser" class="sign-in-form" method="post">
                <h2 class="title">Silahkan Pilih T.A</h2><br>
                <select name="tahun_anggaran" id="tahun_anggaran" required class="form-control">
                    <option selected disabled>Silahkan Pilih T.A</option>
                    <option value="2020">2020</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2028">2028</option>
                    <option value="2029">2029</option>
                    <option value="2030">2030</option>
                </select><br>
                <select name="tahun" id="tahun" required class="form-control">
                    <option selected disabled>Masukan Ulang T.A</option>
                    <option value="2020">2020</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2028">2028</option>
                    <option value="2029">2029</option>
                    <option value="2030">2030</option>
                </select>
                <input type="submit" value="Submit" class="btn" name="login">
                <p class="social-text">Bekerja sama dengan :</p>
                <div class="social-media">
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
                <p class="account-text">Don't have an account? <a href="#" id="sign-up-btn2">Sign up</a></p>
            </form>
            <form action="" class="sign-up-form">
                <h2 class="title">Sign up</h2>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Username">
                </div>
                <div class="input-field">
                    <i class="fas fa-envelope"></i>
                    <input type="text" placeholder="Email">
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Password">
                </div>
                <!-- <input type="submit" value="Sign up" class="btn"> -->
                <p class="social-text">Bekerja sama dengan :</p>
                <div class="social-media">
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
                <p class="account-text">Already have an account? <a href="#" id="sign-in-btn2">Sign in</a></p>
            </form>
        </div>
        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <!-- <h3>Already have an account?</h3> -->
                    <p></p>
                    <!-- <button class="btn" id="sign-in-btn">Sign in</button> -->
                </div>
                <img src="/img/signin.svg" alt="" class="image">
            </div>
            <div class="panel right-panel">
                <!-- <div class="content">
                    <h3>Login Sebagai Admin</h3>
                    <p> </p>
                    <a href="/AdminLogin" style="text-decoration: none;">
                        <button class="btn" id="sign-up-btn">Admin</button>
                    </a>
                </div> -->
                <img src="/img/signup.svg" alt="" class="image">
            </div>
        </div>
    </div>
    <script src="js/app.js"></script>
</body>

</html>