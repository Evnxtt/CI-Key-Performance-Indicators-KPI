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
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --body-color: #E4E9F7;
            --sidebar-color: #FFF;
            --primary-color: #20c6f8;
            --primary-color-light: #F6F5FF;
            --toggle-color: #DDD;
            --text-color: #707070;

            --tran-03: all 0.2s ease;
            --tran-03: all 0.3s ease;
            --tran-04: all 0.3s ease;
            --tran-05: all 0.3s ease;
        }

        body {
            min-height: 100vh;
            background-color: var(--body-color);
            transition: var(--tran-05);
        }

        ::selection {
            background-color: var(--primary-color);
            color: #fff;
        }

        body.dark {
            --body-color: #18191a;
            --sidebar-color: #242526;
            --primary-color: #3a3b3c;
            --primary-color-light: #3a3b3c;
            --toggle-color: #fff;
            --text-color: #ccc;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 250px;
            padding: 10px 14px;
            background: var(--sidebar-color);
            transition: var(--tran-05);
            z-index: 100;
        }

        /* .sidebar.close {
            width: 88px;
        } */

        .sidebar li {
            height: 50px;
            list-style: none;
            display: flex;
            align-items: center;
            margin-top: 10px;
        }

        .sidebar header .image,
        .sidebar .icon {
            min-width: 60px;
            border-radius: 6px;
        }

        .sidebar .icon {
            min-width: 60px;
            border-radius: 6px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .sidebar .text,
        .sidebar .icon {
            color: var(--text-color);
            transition: var(--tran-03);
        }

        .sidebar .text {
            font-size: 17px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 1;
        }

        /* .sidebar.close .text {
            opacity: 0;
        } */

        .sidebar header {
            position: relative;
        }

        .sidebar header .image-text {
            display: flex;
            align-items: center;
        }

        .sidebar header .logo-text {
            display: flex;
            flex-direction: column;
        }

        header .image-text .name {
            margin-top: 2px;
            font-size: 18px;
            font-weight: 600;
        }

        header .image-text .profession {
            font-size: 16px;
            margin-top: -2px;
            display: block;
        }

        .sidebar header .image {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar header .image img {
            width: 40px;
            border-radius: 6px;
        }

        .sidebar header .toggle {
            position: absolute;
            top: 50%;
            right: -25px;
            transform: translateY(-50%) rotate(180deg);
            height: 25px;
            width: 25px;
            background-color: var(--primary-color);
            color: var(--sidebar-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            transition: var(--tran-05);
        }

        body.dark .sidebar header .toggle {
            color: var(--text-color);
        }

        /* .sidebar.close .toggle {
            transform: translateY(-50%) rotate(0deg);
        } */

        .sidebar .menu {
            margin-top: 40px;
        }

        .sidebar li.search-box {
            border-radius: 6px;
            background-color: var(--primary-color-light);
            cursor: pointer;
            transition: var(--tran-05);
        }

        .sidebar li.search-box input {
            height: 100%;
            width: 100%;
            outline: none;
            border: none;
            background-color: var(--primary-color-light);
            color: var(--text-color);
            border-radius: 6px;
            font-size: 17px;
            font-weight: 500;
            transition: var(--tran-05);
        }

        .sidebar li a {
            list-style: none;
            height: 100%;
            background-color: transparent;
            display: flex;
            align-items: center;
            height: 100%;
            width: 100%;
            border-radius: 6px;
            text-decoration: none;
            transition: var(--tran-03);
        }

        .sidebar li a:hover {
            background-color: var(--primary-color);
        }

        .sidebar li a:hover .icon,
        .sidebar li a:hover .text {
            color: var(--sidebar-color);
        }

        body.dark .sidebar li a:hover .icon,
        body.dark .sidebar li a:hover .text {
            color: var(--text-color);
        }

        .sidebar .menu-bar {
            height: calc(100% - 55px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: scroll;
        }

        .menu-bar::-webkit-scrollbar {
            display: none;
        }

        .sidebar .menu-bar .mode {
            border-radius: 6px;
            background-color: var(--primary-color-light);
            position: relative;
            transition: var(--tran-05);
        }

        .menu-bar .mode .sun-moon {
            height: 50px;
            width: 60px;
        }

        .mode .sun-moon i {
            position: absolute;
        }

        .mode .sun-moon i.sun {
            opacity: 0;
        }

        body.dark .mode .sun-moon i.sun {
            opacity: 1;
        }

        body.dark .mode .sun-moon i.moon {
            opacity: 0;
        }

        .menu-bar .bottom-content .toggle-switch {
            position: absolute;
            right: 0;
            height: 100%;
            min-width: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            cursor: pointer;
        }

        .toggle-switch .switch {
            position: relative;
            height: 22px;
            width: 40px;
            border-radius: 25px;
            background-color: var(--toggle-color);
            transition: var(--tran-05);
        }

        .switch::before {
            content: '';
            position: absolute;
            height: 15px;
            width: 15px;
            border-radius: 50%;
            top: 50%;
            left: 5px;
            transform: translateY(-50%);
            background-color: var(--sidebar-color);
            transition: var(--tran-04);
        }

        body.dark .switch::before {
            left: 20px;
        }

        .home {
            position: absolute;
            top: 0;
            top: 0;
            left: 250px;
            height: 100vh;
            width: calc(100% - 250px);
            background-color: var(--body-color);
            transition: var(--tran-05);
        }

        .home .text {
            font-size: 30px;
            font-weight: 500;
            color: var(--text-color);
            padding: 12px 60px;
        }

        /* .sidebar.close~.home {
            left: 78px;
            height: 100vh;
            width: calc(100% - 78px);
        } */

        body.dark .home .text {
            color: var(--text-color);
        }

        main.table {
            width: 82vw;
            height: 90vh;
            background-color: #fff5;

            backdrop-filter: blur(7px);
            box-shadow: 0 .4rem .8rem #0005;
            border-radius: .8rem;

            overflow: hidden;
        }

        .table__header {
            width: 100%;
            height: 10%;
            background-color: #fff4;
            padding: .8rem 1rem;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table__header .input-group {
            width: 35%;
            height: 100%;
            background-color: #fff5;
            padding: 0 .8rem;
            border-radius: 2rem;

            display: flex;
            justify-content: center;
            align-items: center;

            transition: .2s;
        }

        .table__header .input-group:hover {
            width: 45%;
            background-color: #fff8;
            box-shadow: 0 .1rem .4rem #0002;
        }

        .table__header .input-group img {
            width: 1.2rem;
            height: 1.2rem;
        }

        .table__header .input-group input {
            width: 100%;
            padding: 0 .5rem 0 .3rem;
            background-color: transparent;
            border: none;
            outline: none;
        }

        .table__body {
            width: 95%;
            max-height: calc(89% - 1.6rem);
            background-color: #fffb;

            margin: .8rem auto;
            border-radius: .6rem;

            overflow: auto;
            overflow: overlay;
        }

        .table__body::-webkit-scrollbar {
            width: 0.5rem;
            height: 0.5rem;
        }

        .table__body::-webkit-scrollbar-thumb {
            border-radius: .5rem;
            background-color: #0004;
            visibility: hidden;
        }

        .table__body:hover::-webkit-scrollbar-thumb {
            visibility: visible;
        }

        table {
            width: 100%;
        }

        td img {
            width: 36px;
            height: 36px;
            margin-right: .5rem;
            border-radius: 50%;

            vertical-align: middle;
        }

        table,
        th,
        td {
            border-collapse: collapse;
            padding: 1rem;
            text-align: left;
        }

        thead th {
            position: sticky;
            top: 0;
            left: 0;
            background-color: #a9ebff;
            cursor: pointer;
            text-transform: capitalize;
        }

        tbody tr:nth-child(even) {
            background-color: #0000000b;
        }

        tbody tr {
            --delay: .1s;
            transition: .5s ease-in-out var(--delay), background-color 0s;
        }

        tbody tr.hide {
            opacity: 0;
            transform: translateX(100%);
        }

        tbody tr:hover {
            background-color: #fff6 !important;
        }

        tbody tr td,
        tbody tr td p,
        tbody tr td img {
            transition: .2s ease-in-out;
        }

        tbody tr.hide td,
        tbody tr.hide td p {
            padding: 0;
            font: 0 / 0 sans-serif;
            transition: .2s ease-in-out .5s;
        }

        tbody tr.hide td img {
            width: 0;
            height: 0;
            transition: .2s ease-in-out .5s;
        }

        .status {
            padding: .4rem 0;
            border-radius: 2rem;
            text-align: center;
        }

        .status.delivered {
            background-color: #20c6f8;
            color: #00799e;
        }

        .status.cancelled {
            background-color: #d893a3;
            color: #b30021;
        }

        .status.pending {
            background-color: #ebc474;
        }

        .status.shipped {
            background-color: #6fcaea;
        }


        @media (max-width: 1000px) {
            td:not(:first-of-type) {
                min-width: 12.1rem;
            }
        }

        thead th span.icon-arrow {
            display: inline-block;
            width: 1.3rem;
            height: 1.3rem;
            border-radius: 50%;
            border: 1.4px solid transparent;

            text-align: center;
            font-size: 1rem;

            margin-left: .5rem;
            transition: .2s ease-in-out;
        }

        thead th:hover span.icon-arrow {
            border: 1.4px solid #6c00bd;
        }

        thead th:hover {
            color: #6c00bd;
        }

        thead th.active span.icon-arrow {
            background-color: #6c00bd;
            color: #fff;
        }

        thead th.asc span.icon-arrow {
            transform: rotate(180deg);
        }

        thead th.active,
        tbody td.active {
            color: #6c00bd;
        }

        .export__file {
            position: relative;
        }

        .export__file .export__file-btn {
            display: inline-block;
            width: 2rem;
            height: 2rem;
            background: #fff6 url("/img/export.png") center / 80% no-repeat;
            border-radius: 50%;
            transition: .2s ease-in-out;
        }

        .export__file .export__file-btn:hover {
            background-color: #fff;
            transform: scale(1.15);
            cursor: pointer;
        }

        .export__file input {
            display: none;
        }

        .export__file .export__file-options {
            position: absolute;
            right: 0;

            width: 12rem;
            border-radius: .5rem;
            overflow: hidden;
            text-align: center;

            opacity: 0;
            transform: scale(.8);
            transform-origin: top right;

            box-shadow: 0 .2rem .5rem #0004;

            transition: .2s;
        }

        .export__file input:checked+.export__file-options {
            opacity: 1;
            transform: scale(1);
            z-index: 100;
        }

        .export__file .export__file-options label {
            display: block;
            width: 100%;
            padding: .6rem 0;
            background-color: #f2f2f2;

            display: flex;
            justify-content: space-around;
            align-items: center;

            transition: .2s ease-in-out;
        }

        .export__file .export__file-options label:first-of-type {
            padding: 1rem 0;
            background-color: #86e49d !important;
        }

        .export__file .export__file-options label:hover {
            transform: scale(1.05);
            background-color: #fff;
            cursor: pointer;
        }

        .export__file .export__file-options img {
            width: 2rem;
            height: auto;
        }

        .text-table-th {
            font-size: 25px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 1;
        }

        .text-table-td {
            font-size: 20px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 1;
        }

        .edit-btn {
            text-decoration: none;
            color: #a3700a;
        }

        .delete-btn {
            text-decoration: none;
            color: #b30021;
        }

        .realisasi-btn {
            text-decoration: none;
            color: #b30021;
        }

        .btn {
            width: 150px;
            height: 50px;
            border: none;
            border-radius: 50px;
            background: #20c6f8;
            color: #fff;
            font-weight: 600;
            margin: 10px 0;
            text-transform: uppercase;
            cursor: pointer;
        }

        .export__file .export__plus-btn {
            display: inline-block;
            width: 2rem;
            height: 2rem;
            background: #fff6 url("/img/plus.svg") center / 80% no-repeat;
            border-radius: 50%;
            transition: .2s ease-in-out;
        }

        .export__file .export__plus-btn:hover {
            background-color: #fff;
            transform: scale(1.15);
            cursor: pointer;
        }

        .nice-form-group {
            --nf-input-size: 1rem;
            --nf-input-font-size: calc(var(--nf-input-size)*0.875);
            --nf-small-font-size: calc(var(--nf-input-size)*0.875);
            --nf-input-font-family: inherit;
            --nf-label-font-family: inherit;
            --nf-input-color: #20242f;
            --nf-input-border-radius: 0.25rem;
            --nf-input-placeholder-color: #929292;
            --nf-input-border-color: #c0c4c9;
            --nf-input-border-width: 1px;
            --nf-input-border-style: solid;
            --nf-input-border-bottom-width: 2px;
            --nf-input-focus-border-color: #3b4ce2;
            --nf-input-background-color: #f9fafb;
            --nf-invalid-input-border-color: var(--nf-input-border-color);
            --nf-invalid-input-background-color: var(--nf-input-background-color);
            --nf-invalid-input-color: var(--nf-input-color);
            --nf-valid-input-border-color: var(--nf-input-border-color);
            --nf-valid-input-background-color: var(--nf-input-background-color);
            --nf-valid-input-color: inherit;
            --nf-invalid-input-border-bottom-color: red;
            --nf-valid-input-border-bottom-color: green;
            --nf-label-font-size: var(--nf-small-font-size);
            --nf-label-color: #374151;
            --nf-label-font-weight: 500;
            --nf-slider-track-background: #dfdfdf;
            --nf-slider-track-height: 0.25rem;
            --nf-slider-thumb-size: calc(var(--nf-slider-track-height)*4);
            --nf-slider-track-border-radius: var(--nf-slider-track-height);
            --nf-slider-thumb-border-width: 2px;
            --nf-slider-thumb-border-focus-width: 1px;
            --nf-slider-thumb-border-color: #fff;
            --nf-slider-thumb-background: var(--nf-input-focus-border-color);
            display: block;
            margin-top: calc(var(--nf-input-size)*1.5);
            line-height: 1;
            white-space: nowrap;
            --switch-orb-size: var(--nf-input-size);
            --switch-orb-offset: calc(var(--nf-input-border-width)*2);
            --switch-width: calc(var(--nf-input-size)*2.5);
            --switch-height: calc(var(--nf-input-size)*1.25 + var(--switch-orb-offset));
        }

        .nice-form-group>label {
            font-weight: var(--nf-label-font-weight);
            display: block;
            color: var(--nf-label-color);
            font-size: var(--nf-label-font-size);
            font-family: var(--nf-label-font-family);
            margin-bottom: calc(var(--nf-input-size)/2);
            white-space: normal;
        }

        .nice-form-group>label+small {
            font-style: normal;
        }

        .nice-form-group small {
            font-family: var(--nf-input-font-family);
            display: block;
            font-weight: 400;
            opacity: 0.75;
            font-size: var(--nf-small-font-size);
            margin-bottom: calc(var(--nf-input-size)*0.75);
        }

        .nice-form-group small:last-child {
            margin-bottom: 0;
        }

        .nice-form-group>legend {
            font-weight: var(--nf-label-font-weight);
            display: block;
            color: var(--nf-label-color);
            font-size: var(--nf-label-font-size);
            font-family: var(--nf-label-font-family);
            margin-bottom: calc(var(--nf-input-size)/5);
        }

        .nice-form-group>.nice-form-group {
            margin-top: calc(var(--nf-input-size)/2);
        }

        .nice-form-group>input[type=checkbox],
        .nice-form-group>input[type=date],
        .nice-form-group>input[type=email],
        .nice-form-group>input[type=month],
        .nice-form-group>input[type=number],
        .nice-form-group>input[type=password],
        .nice-form-group>input[type=radio],
        .nice-form-group>input[type=search],
        .nice-form-group>input[type=tel],
        .nice-form-group>input[type=text],
        .nice-form-group>input[type=time],
        .nice-form-group>input[type=url],
        .nice-form-group>input[type=week],
        .nice-form-group>select,
        .nice-form-group>textarea {
            background: var(--nf-input-background-color);
            font-family: inherit;
            font-size: var(--nf-input-font-size);
            border-bottom-width: var(--nf-input-border-width);
            font-family: var(--nf-input-font-family);
            box-shadow: none;
            border-radius: var(--nf-input-border-radius);
            border: var(--nf-input-border-width) var(--nf-input-border-style) var(--nf-input-border-color);
            border-bottom: var(--nf-input-border-bottom-width) var(--nf-input-border-style) var(--nf-input-border-color);
            color: var(--nf-input-color);
            width: 100%;
            padding: calc(var(--nf-input-size)*0.75);
            height: calc(var(--nf-input-size)*2.75);
            line-height: normal;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            transition: all 0.15s ease-out;
            --icon-padding: calc(var(--nf-input-size)*2.25);
            --icon-background-offset: calc(var(--nf-input-size)*0.75);
        }

        .nice-form-group>input[type=checkbox]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=date]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=email]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=month]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=number]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=password]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=radio]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=search]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=tel]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=text]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=time]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=url]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>input[type=week]:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>select:required:not(:-moz-placeholder-shown):invalid,
        .nice-form-group>textarea:required:not(:-moz-placeholder-shown):invalid {
            background-color: var(--nf-invalid-input-background-color);
            border-bottom-color: var(--nf-valid-input-border-color);
            border-color: var(--nf-valid-input-border-color) var(--nf-valid-input-border-color) var(--nf-invalid-input-border-bottom-color);
            color: var(--nf-invalid-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=date]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=email]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=month]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=number]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=password]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=radio]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=search]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=tel]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=text]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=time]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=url]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>input[type=week]:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>select:required:not(:-ms-input-placeholder):invalid,
        .nice-form-group>textarea:required:not(:-ms-input-placeholder):invalid {
            background-color: var(--nf-invalid-input-background-color);
            border-bottom-color: var(--nf-valid-input-border-color);
            border-color: var(--nf-valid-input-border-color) var(--nf-valid-input-border-color) var(--nf-invalid-input-border-bottom-color);
            color: var(--nf-invalid-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=date]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=email]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=month]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=number]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=password]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=radio]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=search]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=tel]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=text]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=time]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=url]:required:not(:placeholder-shown):invalid,
        .nice-form-group>input[type=week]:required:not(:placeholder-shown):invalid,
        .nice-form-group>select:required:not(:placeholder-shown):invalid,
        .nice-form-group>textarea:required:not(:placeholder-shown):invalid {
            background-color: var(--nf-invalid-input-background-color);
            border-bottom-color: var(--nf-valid-input-border-color);
            border-color: var(--nf-valid-input-border-color) var(--nf-valid-input-border-color) var(--nf-invalid-input-border-bottom-color);
            color: var(--nf-invalid-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=date]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=email]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=month]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=number]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=password]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=radio]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=search]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=tel]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=text]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=time]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=url]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>input[type=week]:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>select:required:not(:-moz-placeholder-shown):invalid:focus,
        .nice-form-group>textarea:required:not(:-moz-placeholder-shown):invalid:focus {
            background-color: var(--nf-input-background-color);
            border-color: var(--nf-input-border-color);
            color: var(--nf-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=date]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=email]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=month]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=number]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=password]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=radio]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=search]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=tel]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=text]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=time]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=url]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>input[type=week]:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>select:required:not(:-ms-input-placeholder):invalid:focus,
        .nice-form-group>textarea:required:not(:-ms-input-placeholder):invalid:focus {
            background-color: var(--nf-input-background-color);
            border-color: var(--nf-input-border-color);
            color: var(--nf-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=date]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=email]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=month]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=number]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=password]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=radio]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=search]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=tel]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=text]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=time]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=url]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>input[type=week]:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>select:required:not(:placeholder-shown):invalid:focus,
        .nice-form-group>textarea:required:not(:placeholder-shown):invalid:focus {
            background-color: var(--nf-input-background-color);
            border-color: var(--nf-input-border-color);
            color: var(--nf-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=date]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=email]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=month]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=number]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=password]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=radio]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=search]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=tel]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=text]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=time]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=url]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>input[type=week]:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>select:required:not(:-moz-placeholder-shown):valid,
        .nice-form-group>textarea:required:not(:-moz-placeholder-shown):valid {
            background-color: var(--nf-valid-input-background-color);
            border-bottom-color: var(--nf-valid-input-border-color);
            border-color: var(--nf-valid-input-border-color) var(--nf-valid-input-border-color) var(--nf-valid-input-border-bottom-color);
            color: var(--nf-valid-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=date]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=email]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=month]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=number]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=password]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=radio]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=search]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=tel]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=text]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=time]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=url]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>input[type=week]:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>select:required:not(:-ms-input-placeholder):valid,
        .nice-form-group>textarea:required:not(:-ms-input-placeholder):valid {
            background-color: var(--nf-valid-input-background-color);
            border-bottom-color: var(--nf-valid-input-border-color);
            border-color: var(--nf-valid-input-border-color) var(--nf-valid-input-border-color) var(--nf-valid-input-border-bottom-color);
            color: var(--nf-valid-input-color);
        }

        .nice-form-group>input[type=checkbox]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=date]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=email]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=month]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=number]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=password]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=radio]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=search]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=tel]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=text]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=time]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=url]:required:not(:placeholder-shown):valid,
        .nice-form-group>input[type=week]:required:not(:placeholder-shown):valid,
        .nice-form-group>select:required:not(:placeholder-shown):valid,
        .nice-form-group>textarea:required:not(:placeholder-shown):valid {
            background-color: var(--nf-valid-input-background-color);
            border-bottom-color: var(--nf-valid-input-border-color);
            border-color: var(--nf-valid-input-border-color) var(--nf-valid-input-border-color) var(--nf-valid-input-border-bottom-color);
            color: var(--nf-valid-input-color);
        }

        .nice-form-group>input[type=checkbox]:disabled,
        .nice-form-group>input[type=date]:disabled,
        .nice-form-group>input[type=email]:disabled,
        .nice-form-group>input[type=month]:disabled,
        .nice-form-group>input[type=number]:disabled,
        .nice-form-group>input[type=password]:disabled,
        .nice-form-group>input[type=radio]:disabled,
        .nice-form-group>input[type=search]:disabled,
        .nice-form-group>input[type=tel]:disabled,
        .nice-form-group>input[type=text]:disabled,
        .nice-form-group>input[type=time]:disabled,
        .nice-form-group>input[type=url]:disabled,
        .nice-form-group>input[type=week]:disabled,
        .nice-form-group>select:disabled,
        .nice-form-group>textarea:disabled {
            cursor: not-allowed;
            opacity: 0.75;
        }

        .nice-form-group>input[type=checkbox]::-webkit-input-placeholder,
        .nice-form-group>input[type=date]::-webkit-input-placeholder,
        .nice-form-group>input[type=email]::-webkit-input-placeholder,
        .nice-form-group>input[type=month]::-webkit-input-placeholder,
        .nice-form-group>input[type=number]::-webkit-input-placeholder,
        .nice-form-group>input[type=password]::-webkit-input-placeholder,
        .nice-form-group>input[type=radio]::-webkit-input-placeholder,
        .nice-form-group>input[type=search]::-webkit-input-placeholder,
        .nice-form-group>input[type=tel]::-webkit-input-placeholder,
        .nice-form-group>input[type=text]::-webkit-input-placeholder,
        .nice-form-group>input[type=time]::-webkit-input-placeholder,
        .nice-form-group>input[type=url]::-webkit-input-placeholder,
        .nice-form-group>input[type=week]::-webkit-input-placeholder,
        .nice-form-group>select::-webkit-input-placeholder,
        .nice-form-group>textarea::-webkit-input-placeholder {
            color: var(--nf-input-placeholder-color);
            letter-spacing: 0;
        }

        .nice-form-group>input[type=checkbox]:-ms-input-placeholder,
        .nice-form-group>input[type=date]:-ms-input-placeholder,
        .nice-form-group>input[type=email]:-ms-input-placeholder,
        .nice-form-group>input[type=month]:-ms-input-placeholder,
        .nice-form-group>input[type=number]:-ms-input-placeholder,
        .nice-form-group>input[type=password]:-ms-input-placeholder,
        .nice-form-group>input[type=radio]:-ms-input-placeholder,
        .nice-form-group>input[type=search]:-ms-input-placeholder,
        .nice-form-group>input[type=tel]:-ms-input-placeholder,
        .nice-form-group>input[type=text]:-ms-input-placeholder,
        .nice-form-group>input[type=time]:-ms-input-placeholder,
        .nice-form-group>input[type=url]:-ms-input-placeholder,
        .nice-form-group>input[type=week]:-ms-input-placeholder,
        .nice-form-group>select:-ms-input-placeholder,
        .nice-form-group>textarea:-ms-input-placeholder {
            color: var(--nf-input-placeholder-color);
            letter-spacing: 0;
        }

        .nice-form-group>input[type=checkbox]:-moz-placeholder,
        .nice-form-group>input[type=checkbox]::-moz-placeholder,
        .nice-form-group>input[type=date]:-moz-placeholder,
        .nice-form-group>input[type=date]::-moz-placeholder,
        .nice-form-group>input[type=email]:-moz-placeholder,
        .nice-form-group>input[type=email]::-moz-placeholder,
        .nice-form-group>input[type=month]:-moz-placeholder,
        .nice-form-group>input[type=month]::-moz-placeholder,
        .nice-form-group>input[type=number]:-moz-placeholder,
        .nice-form-group>input[type=number]::-moz-placeholder,
        .nice-form-group>input[type=password]:-moz-placeholder,
        .nice-form-group>input[type=password]::-moz-placeholder,
        .nice-form-group>input[type=radio]:-moz-placeholder,
        .nice-form-group>input[type=radio]::-moz-placeholder,
        .nice-form-group>input[type=search]:-moz-placeholder,
        .nice-form-group>input[type=search]::-moz-placeholder,
        .nice-form-group>input[type=tel]:-moz-placeholder,
        .nice-form-group>input[type=tel]::-moz-placeholder,
        .nice-form-group>input[type=text]:-moz-placeholder,
        .nice-form-group>input[type=text]::-moz-placeholder,
        .nice-form-group>input[type=time]:-moz-placeholder,
        .nice-form-group>input[type=time]::-moz-placeholder,
        .nice-form-group>input[type=url]:-moz-placeholder,
        .nice-form-group>input[type=url]::-moz-placeholder,
        .nice-form-group>input[type=week]:-moz-placeholder,
        .nice-form-group>input[type=week]::-moz-placeholder,
        .nice-form-group>select:-moz-placeholder,
        .nice-form-group>select::-moz-placeholder,
        .nice-form-group>textarea:-moz-placeholder,
        .nice-form-group>textarea::-moz-placeholder {
            color: var(--nf-input-placeholder-color);
            letter-spacing: 0;
        }

        .nice-form-group>input[type=checkbox]:focus,
        .nice-form-group>input[type=date]:focus,
        .nice-form-group>input[type=email]:focus,
        .nice-form-group>input[type=month]:focus,
        .nice-form-group>input[type=number]:focus,
        .nice-form-group>input[type=password]:focus,
        .nice-form-group>input[type=radio]:focus,
        .nice-form-group>input[type=search]:focus,
        .nice-form-group>input[type=tel]:focus,
        .nice-form-group>input[type=text]:focus,
        .nice-form-group>input[type=time]:focus,
        .nice-form-group>input[type=url]:focus,
        .nice-form-group>input[type=week]:focus,
        .nice-form-group>select:focus,
        .nice-form-group>textarea:focus {
            outline: none;
            border-color: var(--nf-input-focus-border-color);
        }

        .nice-form-group>input[type=checkbox]+small,
        .nice-form-group>input[type=date]+small,
        .nice-form-group>input[type=email]+small,
        .nice-form-group>input[type=month]+small,
        .nice-form-group>input[type=number]+small,
        .nice-form-group>input[type=password]+small,
        .nice-form-group>input[type=radio]+small,
        .nice-form-group>input[type=search]+small,
        .nice-form-group>input[type=tel]+small,
        .nice-form-group>input[type=text]+small,
        .nice-form-group>input[type=time]+small,
        .nice-form-group>input[type=url]+small,
        .nice-form-group>input[type=week]+small,
        .nice-form-group>select+small,
        .nice-form-group>textarea+small {
            margin-top: 0.5rem;
        }

        .nice-form-group>input[type=checkbox].icon-left,
        .nice-form-group>input[type=date].icon-left,
        .nice-form-group>input[type=email].icon-left,
        .nice-form-group>input[type=month].icon-left,
        .nice-form-group>input[type=number].icon-left,
        .nice-form-group>input[type=password].icon-left,
        .nice-form-group>input[type=radio].icon-left,
        .nice-form-group>input[type=search].icon-left,
        .nice-form-group>input[type=tel].icon-left,
        .nice-form-group>input[type=text].icon-left,
        .nice-form-group>input[type=time].icon-left,
        .nice-form-group>input[type=url].icon-left,
        .nice-form-group>input[type=week].icon-left,
        .nice-form-group>select.icon-left,
        .nice-form-group>textarea.icon-left {
            background-position: left var(--icon-background-offset) bottom 50%;
            padding-left: var(--icon-padding);
            background-size: var(--nf-input-size);
        }

        .nice-form-group>input[type=checkbox].icon-right,
        .nice-form-group>input[type=date].icon-right,
        .nice-form-group>input[type=email].icon-right,
        .nice-form-group>input[type=month].icon-right,
        .nice-form-group>input[type=number].icon-right,
        .nice-form-group>input[type=password].icon-right,
        .nice-form-group>input[type=radio].icon-right,
        .nice-form-group>input[type=search].icon-right,
        .nice-form-group>input[type=tel].icon-right,
        .nice-form-group>input[type=text].icon-right,
        .nice-form-group>input[type=time].icon-right,
        .nice-form-group>input[type=url].icon-right,
        .nice-form-group>input[type=week].icon-right,
        .nice-form-group>select.icon-right,
        .nice-form-group>textarea.icon-right {
            background-position: right var(--icon-background-offset) bottom 50%;
            padding-right: var(--icon-padding);
            background-size: var(--nf-input-size);
        }

        .nice-form-group>input[type=checkbox]:-webkit-autofill,
        .nice-form-group>input[type=date]:-webkit-autofill,
        .nice-form-group>input[type=email]:-webkit-autofill,
        .nice-form-group>input[type=month]:-webkit-autofill,
        .nice-form-group>input[type=number]:-webkit-autofill,
        .nice-form-group>input[type=password]:-webkit-autofill,
        .nice-form-group>input[type=radio]:-webkit-autofill,
        .nice-form-group>input[type=search]:-webkit-autofill,
        .nice-form-group>input[type=tel]:-webkit-autofill,
        .nice-form-group>input[type=text]:-webkit-autofill,
        .nice-form-group>input[type=time]:-webkit-autofill,
        .nice-form-group>input[type=url]:-webkit-autofill,
        .nice-form-group>input[type=week]:-webkit-autofill,
        .nice-form-group>select:-webkit-autofill,
        .nice-form-group>textarea:-webkit-autofill {
            padding: calc(var(--nf-input-size)*0.75) !important;
        }

        .nice-form-group>input[type=search]:-moz-placeholder-shown {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-search'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E");
            background-position: left calc(var(--nf-input-size)*0.75) bottom 50%;
            padding-left: calc(var(--nf-input-size)*2.25);
            background-size: var(--nf-input-size);
            background-repeat: no-repeat;
        }

        .nice-form-group>input[type=search]:-ms-input-placeholder {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-search'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E");
            background-position: left calc(var(--nf-input-size)*0.75) bottom 50%;
            padding-left: calc(var(--nf-input-size)*2.25);
            background-size: var(--nf-input-size);
            background-repeat: no-repeat;
        }

        .nice-form-group>input[type=search]:placeholder-shown {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-search'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E");
            background-position: left calc(var(--nf-input-size)*0.75) bottom 50%;
            padding-left: calc(var(--nf-input-size)*2.25);
            background-size: var(--nf-input-size);
            background-repeat: no-repeat;
        }

        .nice-form-group>input[type=search]::-webkit-search-cancel-button {
            -webkit-appearance: none;
            width: var(--nf-input-size);
            height: var(--nf-input-size);
            background: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-x'%3E%3Cpath d='M18 6L6 18M6 6l12 12'/%3E%3C/svg%3E");
        }

        .nice-form-group>input[type=search]:focus {
            padding-left: calc(var(--nf-input-size)*0.75);
            background-position: left calc(var(--nf-input-size)*-1) bottom 50%;
        }

        .nice-form-group>input[type=email][class^=icon] {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-at-sign'%3E%3Ccircle cx='12' cy='12' r='4'/%3E%3Cpath d='M16 8v5a3 3 0 006 0v-1a10 10 0 10-3.92 7.94'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
        }

        .nice-form-group>input[type=tel][class^=icon] {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-phone'%3E%3Cpath d='M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
        }

        .nice-form-group>input[type=url][class^=icon] {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-link'%3E%3Cpath d='M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71'/%3E%3Cpath d='M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
        }

        .nice-form-group>input[type=password] {
            letter-spacing: 2px;
        }

        .nice-form-group>input[type=password][class^=icon] {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-lock'%3E%3Crect x='3' y='11' width='18' height='11' rx='2' ry='2'/%3E%3Cpath d='M7 11V7a5 5 0 0110 0v4'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
        }

        .nice-form-group>input[type=range] {
            -webkit-appearance: none;
            width: 100%;
            cursor: pointer;
        }

        .nice-form-group>input[type=range]:focus {
            outline: none;
        }

        .nice-form-group>input[type=range]::-webkit-slider-runnable-track {
            width: 100%;
            height: var(--nf-slider-track-height);
            background: var(--nf-slider-track-background);
            border-radius: var(--nf-slider-track-border-radius);
        }

        .nice-form-group>input[type=range]::-moz-range-track {
            width: 100%;
            height: var(--nf-slider-track-height);
            background: var(--nf-slider-track-background);
            border-radius: var(--nf-slider-track-border-radius);
        }

        .nice-form-group>input[type=range]::-webkit-slider-thumb {
            height: var(--nf-slider-thumb-size);
            width: var(--nf-slider-thumb-size);
            border-radius: var(--nf-slider-thumb-size);
            background: var(--nf-slider-thumb-background);
            border: 0;
            border: var(--nf-slider-thumb-border-width) solid var(--nf-slider-thumb-border-color);
            -webkit-appearance: none;
            appearance: none;
            margin-top: calc(var(--nf-slider-track-height)*0.5 - var(--nf-slider-thumb-size)*0.5);
        }

        .nice-form-group>input[type=range]::-moz-range-thumb {
            height: var(--nf-slider-thumb-size);
            width: var(--nf-slider-thumb-size);
            border-radius: var(--nf-slider-thumb-size);
            background: var(--nf-slider-thumb-background);
            border: 0;
            border: var(--nf-slider-thumb-border-width) solid var(--nf-slider-thumb-border-color);
            -moz-appearance: none;
            appearance: none;
            box-sizing: border-box;
        }

        .nice-form-group>input[type=range]:focus::-webkit-slider-thumb {
            box-shadow: 0 0 0 var(--nf-slider-thumb-border-focus-width) var(--nf-slider-thumb-background);
        }

        .nice-form-group>input[type=range]:focus::-moz-range-thumb {
            box-shadow: 0 0 0 var(--nf-slider-thumb-border-focus-width) var(--nf-slider-thumb-background);
        }

        .nice-form-group>input[type=color] {
            border: var(--nf-input-border-width) solid var(--nf-input-border-color);
            border-bottom-width: var(--nf-input-border-bottom-width);
            height: calc(var(--nf-input-size)*2);
            border-radius: var(--nf-input-border-radius);
            padding: calc(var(--nf-input-border-width)*2);
        }

        .nice-form-group>input[type=color]:focus {
            outline: none;
            border-color: var(--nf-input-focus-border-color);
        }

        .nice-form-group>input[type=color]::-webkit-color-swatch-wrapper {
            padding: 5%;
        }

        .nice-form-group>input[type=color]::-moz-color-swatch {
            border-radius: calc(var(--nf-input-border-radius)/2);
            border: none;
        }

        .nice-form-group>input[type=color]::-webkit-color-swatch {
            border-radius: calc(var(--nf-input-border-radius)/2);
            border: none;
        }

        .nice-form-group>input[type=number] {
            width: auto;
        }

        .nice-form-group>input[type=date],
        .nice-form-group>input[type=month],
        .nice-form-group>input[type=week] {
            min-width: 14em;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-calendar'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'/%3E%3Cpath d='M16 2v4M8 2v4M3 10h18'/%3E%3C/svg%3E");
        }

        .nice-form-group>input[type=time] {
            min-width: 6em;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-clock'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cpath d='M12 6v6l4 2'/%3E%3C/svg%3E");
        }

        .nice-form-group>input[type=date],
        .nice-form-group>input[type=month],
        .nice-form-group>input[type=time],
        .nice-form-group>input[type=week] {
            background-position: right calc(var(--nf-input-size)*0.75) bottom 50%;
            background-repeat: no-repeat;
            background-size: var(--nf-input-size);
            width: auto;
        }

        .nice-form-group>input[type=date]::-webkit-calendar-picker-indicator,
        .nice-form-group>input[type=date]::-webkit-inner-spin-button,
        .nice-form-group>input[type=month]::-webkit-calendar-picker-indicator,
        .nice-form-group>input[type=month]::-webkit-inner-spin-button,
        .nice-form-group>input[type=time]::-webkit-calendar-picker-indicator,
        .nice-form-group>input[type=time]::-webkit-inner-spin-button,
        .nice-form-group>input[type=week]::-webkit-calendar-picker-indicator,
        .nice-form-group>input[type=week]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            cursor: pointer;
            opacity: 0;
        }

        @-moz-document url-prefix() {

            .nice-form-group>input[type=date],
            .nice-form-group>input[type=month],
            .nice-form-group>input[type=time],
            .nice-form-group>input[type=week] {
                min-width: auto;
                width: auto;
                background-image: none;
            }
        }

        .nice-form-group>textarea {
            height: auto;
        }

        .nice-form-group>input[type=checkbox],
        .nice-form-group>input[type=radio] {
            width: var(--nf-input-size);
            height: var(--nf-input-size);
            padding: inherit;
            margin: 0;
            display: inline-block;
            vertical-align: top;
            border-radius: calc(var(--nf-input-border-radius)/2);
            border-width: var(--nf-input-border-width);
            cursor: pointer;
            background-position: 50%;
        }

        .nice-form-group>input[type=checkbox]:focus:not(:checked),
        .nice-form-group>input[type=radio]:focus:not(:checked) {
            border: var(--nf-input-border-width) solid var(--nf-input-focus-border-color);
            outline: none;
        }

        .nice-form-group>input[type=checkbox]:hover,
        .nice-form-group>input[type=radio]:hover {
            border: var(--nf-input-border-width) solid var(--nf-input-focus-border-color);
        }

        .nice-form-group>input[type=checkbox]+label,
        .nice-form-group>input[type=radio]+label {
            display: inline-block;
            margin-bottom: 0;
            padding-left: calc(var(--nf-input-size)/2.5);
            font-weight: 400;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            cursor: pointer;
            max-width: calc(100% - var(--nf-input-size)*2);
            line-height: normal;
        }

        .nice-form-group>input[type=checkbox]+label>small,
        .nice-form-group>input[type=radio]+label>small {
            margin-top: calc(var(--nf-input-size)/4);
        }

        .nice-form-group>input[type=checkbox]:checked {
            background: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23FFF' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' class='feather feather-check'%3E%3Cpath d='M20 6L9 17l-5-5'/%3E%3C/svg%3E") no-repeat 50%/85%;
            background-color: var(--nf-input-focus-border-color);
            border-color: var(--nf-input-focus-border-color);
        }

        .nice-form-group>input[type=radio] {
            border-radius: 100%;
        }

        .nice-form-group>input[type=radio]:checked {
            background-color: var(--nf-input-focus-border-color);
            border-color: var(--nf-input-focus-border-color);
            box-shadow: inset 0 0 0 3px #fff;
        }

        .nice-form-group>input[type=checkbox].switch {
            width: var(--switch-width);
            height: var(--switch-height);
            border-radius: var(--switch-height);
            position: relative;
        }

        .nice-form-group>input[type=checkbox].switch:after {
            background: var(--nf-input-border-color);
            border-radius: var(--switch-orb-size);
            height: var(--switch-orb-size);
            left: var(--switch-orb-offset);
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: var(--switch-orb-size);
            content: "";
            transition: all 0.2s ease-out;
        }

        .nice-form-group>input[type=checkbox].switch+label {
            margin-top: calc(var(--switch-height)/8);
        }

        .nice-form-group>input[type=checkbox].switch:checked {
            background: none;
            background-position: 0 0;
            background-color: var(--nf-input-focus-border-color);
        }

        .nice-form-group>input[type=checkbox].switch:checked:after {
            transform: translateY(-50%) translateX(calc(var(--switch-width)/2 - var(--switch-orb-offset)));
            background: #fff;
        }

        .nice-form-group>input[type=file] {
            background: rgba(0, 0, 0, 0.025);
            padding: var(--nf-input-size);
            display: block;
            width: 100%;
            border-radius: var(--nf-input-border-radius);
            border: 1px dashed var(--nf-input-border-color);
            outline: none;
            cursor: pointer;
        }

        .nice-form-group>input[type=file]:focus,
        .nice-form-group>input[type=file]:hover {
            border-color: var(--nf-input-focus-border-color);
        }

        .nice-form-group>input[type=file]::file-selector-button {
            background: var(--nf-input-focus-border-color);
            border: 0;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            padding: 0.5rem;
            border-radius: var(--nf-input-border-radius);
            color: #fff;
            margin-right: 1rem;
            outline: none;
            font-family: var(--nf-input-font-family);
            cursor: pointer;
        }

        .nice-form-group>input[type=file]::-webkit-file-upload-button {
            background: var(--nf-input-focus-border-color);
            border: 0;
            -webkit-appearance: none;
            appearance: none;
            padding: 0.5rem;
            border-radius: var(--nf-input-border-radius);
            color: #fff;
            margin-right: 1rem;
            outline: none;
            font-family: var(--nf-input-font-family);
            cursor: pointer;
        }

        .nice-form-group>select {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-chevron-down'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-position: right calc(var(--nf-input-size)*0.75) bottom 50%;
            background-repeat: no-repeat;
            background-size: var(--nf-input-size);
        }

        *,
        :after,
        :before {
            box-sizing: inherit;
        }
    </style>
    <nav class="sidebar close">
        <header>
            <div class="image-text">
                <span class="image">
                    <img src="/img/user.png" alt="">
                </span>

                <div class="text logo-text">
                    <span class="name"><?= session()->get('username'); ?></span>
                    <span class="profession"><?= session()->get('level'); ?></span>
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
                        <a href="/Admin">
                            <i class='bx bx-home-alt icon'></i>
                            <span class="text nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/FormIKU">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">Form IKU</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/Sasaran_Kegiatan">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">Sasaran Kegiatan</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/IKK">
                            <i class='bx bx-bar-chart-alt-2 icon'></i>
                            <span class="text nav-text">IKK</span>
                        </a>
                    </li>

                    <!-- <li class="nav-link">
                        <a href="#">
                            <i class='bx bx-bell icon'></i>
                            <span class="text nav-text">Notifications</span>
                        </a>
                    </li> -->

                    <li class="nav-link">
                        <a href="/ManageIKU">
                            <i class='bx bx-cog icon'></i>
                            <span class="text nav-text">Manage IKU</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="/ManageUser">
                            <i class='bx bx-user icon'></i>
                            <span class="text nav-text">Manage User</span>
                        </a>
                    </li>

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

            <form action="/ManageIKUUpdate/<?= $iku['id_manage_ikk']; ?>" method="post">
                <?= csrf_field(); ?>
                <div class="nice-form-group">
                    <label>Nama User</label>
                    <input type="text" name="nama_user" placeholder="Nama User" value="<?= $iku['nama_user']; ?>" readonly>
                </div>
                <div class="nice-form-group">
                    <label for="">Nama IKK</label>
                    <select name="nama_ikk" id="nama_ikk" required>
                        <option selected value="<?= $iku['nama_ikk']; ?>"><?= $iku['nama_ikk'] ?></option>
                        <?php foreach ($dataikk as $u) : ?>
                            <option value="<?= $u['nama_ikk'] ?>" name="ikk"><?= $u['nama_ikk'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nice-form-group">
                    <label for="">Sasaran Kegiatan</label>
                    <select name="sasaran_kegiatan" id="sasaran_kegiatan" required>
                        <option selected value="<?= $iku['sasaran_kegiatan']; ?>"><?= $iku['sasaran_kegiatan'] ?></option>
                        <?php foreach ($datasasaran as $sasaran) : ?>
                            <option value="<?= $sasaran['nama_sasaran_kegiatan'] ?>" name="ikk"><?= $sasaran['nama_sasaran_kegiatan'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nice-form-group">
                    <label for="">Nama IKU</label>
                    <select name="nama_iku" id="nama_iku" required>
                        <option selected value="<?= $iku['sasaran_kegiatan']; ?>"><?= $iku['nama_iku'] ?></option>
                        <?php foreach ($dataiku2 as $u2) : ?>
                            <option value="<?= $u2['nama_iku'] ?>" name="ikk"><?= $u2['nama_iku'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nice-form-group">
                    <label>T.A</label>
                    <select name="tahun" id="tahun" required>
                        <option selected value="<?= $iku['tahun'] ?>"><?= $iku['tahun'] ?></option>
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
                </div>
                <br>
                <button type="submit" class="status delivered realisasi-btn"><span style="color: #20c6f8;">ssssssssss</span><strong>Submit</strong><span style="color: #20c6f8;">ssssssssss</span></button>
        </div>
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