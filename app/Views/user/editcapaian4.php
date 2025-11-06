<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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

                    <li class="nav-link">
                        <a href="/UbahTA/<?= session()->get('id'); ?>">
                            <i class='bx bx-cog icon'></i>
                            <span class="text nav-text">Ubah T.A</span>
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

    <section class="home">
        <div class="text">
            <form action="/CapaianUpdate4/<?= $capaian['id_capaian4']; ?>" method="post">
                <?= csrf_field(); ?>
                <div class="nice-form-group">
                    <label>ID IKK</label>
                    <select name="id_ikk" id="id_ikk" required>
                        <option selected><?= $capaian['id_ikk'] ?></option>
                        <?php foreach ($dataikk as $ikk) : ?>
                            <option value="<?= $ikk['id_ikk'] ?>"><?= $ikk['id_ikk'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nice-form-group">
                    <label>IKK</label>
                    <select name="nama_ikk" id="nama_ikk" required>
                        <option selected><?= $capaian['nama_ikk'] ?></option>
                        <?php foreach ($datamanage->getResult() as $key => $row) : ?>
                            <option value="<?= $row->nama_ikk ?>"><?= $row->nama_ikk ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nice-form-group">
                    <label>IKU</label>
                    <select name="nama_iku" id="nama_iku" required>
                        <option selected><?= $capaian['nama_iku'] ?></option>
                        <?php foreach ($datamanage->getResult() as $key => $row) : ?>
                            <option value="<?= $row->nama_iku ?>"><?= $row->nama_iku ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nice-form-group">
                    <label>Sasaran</label>
                    <select name="sasaran_kegiatan" id="sasaran_kegiatan" required>
                        <option selected><?= $capaian['nama_sasaran_kegiatan'] ?></option>
                        <?php foreach ($datamanage->getResult() as $key => $row) : ?>
                            <option value="<?= $row->sasaran_kegiatan ?>"><?= $row->sasaran_kegiatan ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nice-form-group">
                    <label>Progress Kegiatan TW4</label>
                    <input type="text" name="progres_kegiatan_tw4" placeholder="Progress Kegiatan TW4" value="<?= $capaian['progres_kegiatan_tw4'] ?>" required>
                </div>
                <div class="nice-form-group">
                    <label>Kendala Permasalahan TW4</label>
                    <input type="text" name="kendala_permasalahan_tw4" placeholder="Kendala Permasalahan TW4" value="<?= $capaian['kendala_permasalahan_tw4'] ?>" required>
                </div>
                <div class="nice-form-group">
                    <label>Strategi Tidak Lanjut TW4</label>
                    <input type="text" name="strategi_tidak_lanjut_tw4" placeholder="Strategi Tidak Lanjut TW4" value="<?= $capaian['strategi_tidak_lanjut_tw4'] ?>" required>
                </div>
                <div class="nice-form-group">
                    <label>Link Bukti Dukung TW4</label>
                    <input type="text" name="link_bukti_dukung_tw4" placeholder="Link Bukti Dukung TW4" value="<?= $capaian['link_bukti_dukung_tw4'] ?>" required>
                </div>
                <br>
                <button type="submit" class="status delivered realisasi-btn"><span style="color: #20c6f8;">ssssssssss</span><strong>Submit</strong><span style="color: #20c6f8;">ssssssssss</span></button>
            </form>

        </div>
        <script src="js/script.js"></script>
        <script>
            const body = document.querySelector('body'),
                sidebar = body.querySelector('nav'),
                toggle = body.querySelector(".toggle"),
                searchBtn = body.querySelector(".search-box"),
                modeSwitch = body.querySelector(".toggle-switch"),
                modeText = body.querySelector(".mode-text");


            toggle.addEventListener("click", () => {
                sidebar.classList.toggle("close");
            })

            searchBtn.addEventListener("click", () => {
                sidebar.classList.remove("close");
            })

            modeSwitch.addEventListener("click", () => {
                body.classList.toggle("dark");

                if (body.classList.contains("dark")) {
                    modeText.innerText = "Light mode";
                } else {
                    modeText.innerText = "Dark mode";

                }
            });
            const search = document.querySelector('.input-group input'),
                table_rows = document.querySelectorAll('tbody tr'),
                table_headings = document.querySelectorAll('thead th');

            // 1. Searching for specific data of HTML table
            search.addEventListener('input', searchTable);

            function searchTable() {
                table_rows.forEach((row, i) => {
                    let table_data = row.textContent.toLowerCase(),
                        search_data = search.value.toLowerCase();

                    row.classList.toggle('hide', table_data.indexOf(search_data) < 0);
                    row.style.setProperty('--delay', i / 25 + 's');
                })

                document.querySelectorAll('tbody tr:not(.hide)').forEach((visible_row, i) => {
                    visible_row.style.backgroundColor = (i % 2 == 0) ? 'transparent' : '#0000000b';
                });
            }

            // 2. Sorting | Ordering data of HTML table

            table_headings.forEach((head, i) => {
                let sort_asc = true;
                head.onclick = () => {
                    table_headings.forEach(head => head.classList.remove('active'));
                    head.classList.add('active');

                    document.querySelectorAll('td').forEach(td => td.classList.remove('active'));
                    table_rows.forEach(row => {
                        row.querySelectorAll('td')[i].classList.add('active');
                    })

                    head.classList.toggle('asc', sort_asc);
                    sort_asc = head.classList.contains('asc') ? false : true;

                    sortTable(i, sort_asc);
                }
            })


            function sortTable(column, sort_asc) {
                [...table_rows].sort((a, b) => {
                        let first_row = a.querySelectorAll('td')[column].textContent.toLowerCase(),
                            second_row = b.querySelectorAll('td')[column].textContent.toLowerCase();

                        return sort_asc ? (first_row < second_row ? 1 : -1) : (first_row < second_row ? -1 : 1);
                    })
                    .map(sorted_row => document.querySelector('tbody').appendChild(sorted_row));
            }

            // 3. Converting HTML table to PDF

            const pdf_btn = document.querySelector('#toPDF');
            const customers_table = document.querySelector('#customers_table');

            const toPDF = function(customers_table) {
                const html_code = `
    <link rel="stylesheet" href="style.css">
    <main class="table" >${customers_table.innerHTML}</main>
    `;

                const new_window = window.open();
                new_window.document.write(html_code);

                setTimeout(() => {
                    new_window.print();
                    new_window.close();
                }, 400);
            }

            pdf_btn.onclick = () => {
                toPDF(customers_table);
            }

            // 4. Converting HTML table to JSON

            const json_btn = document.querySelector('#toJSON');

            const toJSON = function(table) {
                let table_data = [],
                    t_head = [],

                    t_headings = table.querySelectorAll('th'),
                    t_rows = table.querySelectorAll('tbody tr');

                for (let t_heading of t_headings) {
                    let actual_head = t_heading.textContent.trim().split(' ');

                    t_head.push(actual_head.splice(0, actual_head.length - 1).join(' ').toLowerCase());
                }

                t_rows.forEach(row => {
                    const row_object = {},
                        t_cells = row.querySelectorAll('td');

                    t_cells.forEach((t_cell, cell_index) => {
                        const img = t_cell.querySelector('img');
                        if (img) {
                            row_object['customer image'] = decodeURIComponent(img.src);
                        }
                        row_object[t_head[cell_index]] = t_cell.textContent.trim();
                    })
                    table_data.push(row_object);
                })

                return JSON.stringify(table_data, null, 4);
            }

            json_btn.onclick = () => {
                const json = toJSON(customers_table);
                downloadFile(json, 'json')
            }

            // 5. Converting HTML table to CSV File

            const csv_btn = document.querySelector('#toCSV');

            const toCSV = function(table) {
                // Code For SIMPLE TABLE
                // const t_rows = table.querySelectorAll('tr');
                // return [...t_rows].map(row => {
                //     const cells = row.querySelectorAll('th, td');
                //     return [...cells].map(cell => cell.textContent.trim()).join(',');
                // }).join('\n');

                const t_heads = table.querySelectorAll('th'),
                    tbody_rows = table.querySelectorAll('tbody tr');

                const headings = [...t_heads].map(head => {
                    let actual_head = head.textContent.trim().split(' ');
                    return actual_head.splice(0, actual_head.length - 1).join(' ').toLowerCase();
                }).join(',') + ',' + 'image name';

                const table_data = [...tbody_rows].map(row => {
                    const cells = row.querySelectorAll('td'),
                        img = decodeURIComponent(row.querySelector('img').src),
                        data_without_img = [...cells].map(cell => cell.textContent.replace(/,/g, ".").trim()).join(',');

                    return data_without_img + ',' + img;
                }).join('\n');

                return headings + '\n' + table_data;
            }

            csv_btn.onclick = () => {
                const csv = toCSV(customers_table);
                downloadFile(csv, 'csv', 'customer orders');
            }

            // 6. Converting HTML table to EXCEL File

            const excel_btn = document.querySelector('#toEXCEL');

            const toExcel = function(table) {
                // Code For SIMPLE TABLE
                // const t_rows = table.querySelectorAll('tr');
                // return [...t_rows].map(row => {
                //     const cells = row.querySelectorAll('th, td');
                //     return [...cells].map(cell => cell.textContent.trim()).join('\t');
                // }).join('\n');

                const t_heads = table.querySelectorAll('th'),
                    tbody_rows = table.querySelectorAll('tbody tr');

                const headings = [...t_heads].map(head => {
                    let actual_head = head.textContent.trim().split(' ');
                    return actual_head.splice(0, actual_head.length - 1).join(' ').toLowerCase();
                }).join('\t') + '\t' + 'image name';

                const table_data = [...tbody_rows].map(row => {
                    const cells = row.querySelectorAll('td'),
                        img = decodeURIComponent(row.querySelector('img').src),
                        data_without_img = [...cells].map(cell => cell.textContent.trim()).join('\t');

                    return data_without_img + '\t' + img;
                }).join('\n');

                return headings + '\n' + table_data;
            }

            excel_btn.onclick = () => {
                const excel = toExcel(customers_table);
                downloadFile(excel, 'excel');
            }

            const downloadFile = function(data, fileType, fileName = '') {
                const a = document.createElement('a');
                a.download = fileName;
                const mime_types = {
                    'json': 'application/json',
                    'csv': 'text/csv',
                    'excel': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                }
                a.href = `
        data:${mime_types[fileType]};charset=utf-8,${encodeURIComponent(data)}
    `;
                document.body.appendChild(a);
                a.click();
                a.remove();
            }
        </script>
</body>

</html>