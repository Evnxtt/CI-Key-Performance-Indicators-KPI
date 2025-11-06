<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <title><?= $title; ?></title>
</head>

<body>
    <nav class="sidebar close">
        <header>
            <div class="image-text">
                <span class="image">
                    <img src="/img/user.png" alt="">
                </span>

                <div class="text logo-text">
                    <span class="name"><?= session()->get('username'); ?></span>
                    <span class="profession"><?= session()->get('level'); ?></span>
                    <span class="profession"><?= session()->get('tahun'); ?></span>
                </div>
            </div>

        </header>

        <div class="menu-bar">
            <div class="menu">
                <!-- 
                <li class="search-box">
                    <i class='bx bx-search icon'></i>
                    <input type="text" placeholder="Search...">
                </li> -->

                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="/User">
                            <i class='bx bx-home-alt icon'></i>
                            <span class="text nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/DataIKU">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">Data IKU</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/Capaian_Tw1">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">Capaian Tw 1</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/Capaian_Tw2">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">Capaian Tw 2</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/Capaian_Tw3">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">Capaian Tw 3</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/Capaian_Tw4">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">Capaian Tw 4</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/Laporan">
                            <i class='bx bxs-report icon'></i>
                            <span class="text nav-text">Laporan</span>
                        </a>
                    </li>


                    <!-- <li class="nav-link">
                        <a href="#">
                            <i class=' bx bx-bell icon'></i>
                            <span class="text nav-text">Notifications</span>
                        </a>
                    </li> -->

                    <!-- <li class="nav-link">
                        <a href="#">
                            <i class='bx bx-pie-chart-alt icon'></i>
                            <span class="text nav-text">Analytics</span>
                        </a>
                    </li> -->

                    <!-- <li class="nav-link">
                        <a href="#">
                            <i class='bx bx-heart icon'></i>
                            <span class="text nav-text">Likes</span>
                        </a>
                    </li> -->

                    <!-- <li class="nav-link">
                        <a href="#">
                            <i class='bx bx-wallet icon'></i>
                            <span class="text nav-text">Wallets</span>
                        </a>
                    </li> -->

                </ul>
            </div>

            <div class="bottom-content">
                <li class="">
                    <a href="/Logout">
                        <i class='bx bx-log-out icon'></i>
                        <span class="text nav-text">Logout</span>
                    </a>
                </li>

                <!-- <li class="mode">
                    <div class="sun-moon">
                        <i class='bx bx-moon icon moon'></i>
                        <i class='bx bx-sun icon sun'></i>
                    </div>
                    <span class="mode-text text">Dark mode</span>

                    <div class="toggle-switch">
                        <span class="switch"></span>
                    </div>
                </li> -->

            </div>
        </div>

    </nav>

    <!-- content -->
    <?= $this->renderSection('content') ?>
    <!-- end content -->

    <script src="js/script.js"></script>

</body>

</html>