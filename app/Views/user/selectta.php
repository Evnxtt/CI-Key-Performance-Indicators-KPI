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
    <div class="bg-image"></div>
    <div class="container">
        <div class="signin-signup">
            <form action="/UbahTAUpdate/<?= session()->get('id') ?>" class="sign-in-form" method="post">
                <h1 class="title">Silahkan Pilih T.A</h1>
                <div class="custom-select">
                    <center>
                        <select name="tahun" id="tahun" required>
                            <option selected value="<?= session()->get('tahun'); ?>">Silahakan Pilih T.A</option>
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
                            <option value="2031">2031</option>
                            <option value="2032">2032</option>
                            <option value="2034">2034</option>
                            <option value="2035">2035</option>
                            <option value="2036">2036</option>
                            <option value="2037">2037</option>
                            <option value="2038">2038</option>
                            <option value="2039">2039</option>
                            <option value="2040">2040</option>
                            <option value="2041">2041</option>
                            <option value="2042">2042</option>
                            <option value="2043">2043</option>
                            <option value="2044">2044</option>
                            <option value="2045">2045</option>
                            <option value="2046">2046</option>
                            <option value="2047">2047</option>
                            <option value="2048">2048</option>
                            <option value="2049">2049</option>
                            <option value="2050">2050</option>
                            <option value="2051">2051</option>
                            <option value="2052">2052</option>
                            <option value="2053">2053</option>
                            <option value="2054">2054</option>
                            <option value="2055">2055</option>
                            <option value="2056">2056</option>
                            <option value="2057">2057</option>
                            <option value="2058">2058</option>
                            <option value="2059">2059</option>
                            <option value="2060">2060</option>
                            <option value="2061">2061</option>
                            <option value="2062">2062</option>
                            <option value="2063">2063</option>
                            <option value="2064">2064</option>
                            <option value="2065">2065</option>
                            <option value="2066">2066</option>
                            <option value="2067">2067</option>
                            <option value="2068">2068</option>
                            <option value="2069">2069</option>
                            <option value="2070">2070</option>
                            <option value="2071">2071</option>
                            <option value="2072">2072</option>
                            <option value="2073">2073</option>
                            <option value="2074">2074</option>
                            <option value="2075">2075</option>
                            <option value="2076">2076</option>
                            <option value="2077">2077</option>
                            <option value="2078">2078</option>
                            <option value="2079">2079</option>
                            <option value="2080">2080</option>
                            <option value="2081">2081</option>
                            <option value="2082">2082</option>
                            <option value="2083">2083</option>
                            <option value="2084">2084</option>
                            <option value="2085">2085</option>
                            <option value="2086">2086</option>
                            <option value="2087">2087</option>
                            <option value="2088">2088</option>
                            <option value="2089">2089</option>
                            <option value="2090">2090</option>
                            <option value="2091">2091</option>
                            <option value="2092">2092</option>
                            <option value="2093">2093</option>
                            <option value="2094">2094</option>
                            <option value="2095">2095</option>
                            <option value="2096">2096</option>
                            <option value="2097">2097</option>
                            <option value="2098">2098</option>
                            <option value="2099">2099</option>
                            <option value="20100">20100</option>
                        </select>
                    </center>
                </div>
                <input type="submit" value="LOGIN" class="btn" name="login">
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