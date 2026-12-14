@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summer Training in Banglore | Summer Internship & Industrial Training</title>
    <meta name="description"
        content="Join our Summer Training Internship in Hyderabad. Master Full Stack Java, Python, Machine Learning, AWS, Cyber Security, and more with industrial projects and expert mentorship.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
    <!-- Google Fonts: Montserrat & Open Sans -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- <style>
        /* =========================
                                                                                       HERO SECTION
                                                                                    ========================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-dark);
            color: var(--text-white);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .hero {
            min-height: 650px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            padding: 80px 8%;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f5f9ff 0%, #eef4ff 50%, #ffffff 100%);
        }

        /* Decorative Background */
        .hero::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(37, 99, 235, 0.08);
            border-radius: 50%;
            top: -180px;
            right: -100px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(124, 58, 237, 0.07);
            border-radius: 50%;
            bottom: -150px;
            left: -100px;
        }


        /* =========================
                                                                                       LEFT CONTENT
                                                                                    ========================= */

        .hero-left {
            width: 55%;
            position: relative;
            z-index: 2;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f4fd03;
            color: #0c0d0d;
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.12);
            margin-bottom: 22px;
            margin-left: 128px;
        }

        .hero-left h1 {
            line-height: 1.15;
            margin: 0 0 22px;
            color: #111827;
            font-weight: 500;
            letter-spacing: -1px;
            margin-left: 130px;
            font-size: 40px;
        }

        .hero-left h1 span {
            background: linear-gradient(90deg, #f12727, #e41010);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-left: -2px;
            font-size: 40px;
        }

        .hero-left p {
            max-width: 650px;
            font-size: 17px;
            line-height: 1.8;
            color: #5b6472;
            margin-bottom: 30px;
            margin-left: 130px;
        }


        /* =========================
                                                                                       BUTTONS
                                                                                    ========================= */

        .hero-btns {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 40px;
            margin-left: 120px;
        }

        .hero-btns a {
            text-decoration: none;
            padding: 14px 25px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            transition: all 0.3s ease;

        }

        .btn-primary {
            color: #ffffff;
            background: linear-gradient(90deg, #2563eb, #4f46e5);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);

        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.35);
        }

        .btn-secondary {
            color: #2563eb;
            background: #ffffff;
            border: 1px solid #dbe4f0;

        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            background: #f5f8ff;
        }


        /* =========================
                                                                                       STATS
                                                                                    ========================= */

        .stats {
            display: flex;
            gap: 45px;
            margin-left: 120px;
        }

        .stats div {
            position: relative;
        }

        .stats h3 {
            margin: 0 0 5px;
            font-size: 27px;
            color: #1d4ed8;
            font-weight: 800;
        }

        .stats span {
            font-size: 13px;
            color: #6b7280;
        }


        /* =========================
                                                                                       RIGHT CARD
                                                                                    ========================= */

        .hero-right {
            width: 40%;
            min-height: 400px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2;
        }

        .card {
            width: 350px;
            padding: 45px 35px;
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 60px rgba(31, 41, 55, 0.15);
            position: relative;
            z-index: 2;
            transition: all 0.4s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 70px rgba(31, 41, 55, 0.2);
        }


        /* =========================
                                                                                       ICON
                                                                                    ========================= */

        .icon-circle {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.15);
        }

        .card h2 {
            margin: 0 0 8px;
            font-size: 25px;
            color: #111827;
            font-weight: 800;
        }

        .card .hub {
            margin: 0 0 25px;
            color: #2563eb;
            font-size: 15px;
            font-weight: 600;
        }


        /* =========================
                                                                                       TECHNOLOGIES
                                                                                    ========================= */

        .techs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .techs span {
            padding: 9px 13px;
            border-radius: 8px;
            background: #f3f6fb;
            color: #374151;
            font-size: 13px;
            font-weight: 600;
        }


        /* =========================
                                                                                       FLOATING TAGS
                                                                                    ========================= */

        .float-tag {
            position: absolute;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            box-shadow: 0 10px 30px rgba(31, 41, 55, 0.14);
            z-index: 3;
            animation: float 3s ease-in-out infinite;
        }

        .float-tag.top {
            top: 35px;
            right: 5px;
        }

        .float-tag.bottom {
            bottom: 35px;
            left: 0;
            animation-delay: 1s;
        }


        /* =========================
                                                                                       FLOAT ANIMATION
                                                                                    ========================= */

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0);
            }
        }


        /* =========================
                                                                                       TABLET
                                                                                    ========================= */

        @media (max-width: 1000px) {

            .hero {
                padding: 70px 5%;
                gap: 30px;
            }

            .hero-left {
                width: 55%;
            }

            .hero-right {
                width: 45%;
            }

            .hero-left h1 {
                font-size: 43px;
            }

            .card {
                width: 300px;
            }

            .stats {
                gap: 25px;
            }
        }


        /* =========================
                                                                                       MOBILE
                                                                                    ========================= */

        @media (max-width: 768px) {

            .hero {
                flex-direction: column;
                text-align: center;
                padding: 60px 20px;
                gap: 50px;
            }

            .hero-left {
                width: 100%;
            }

            .hero-right {
                width: 100%;
                min-height: 350px;
            }

            .hero-left h1 {
                font-size: 36px;
            }

            .hero-left p {
                font-size: 15px;
            }

            .hero-btns {
                justify-content: center;
                flex-wrap: wrap;

            }

            .stats {
                justify-content: center;
                gap: 25px;
                flex-wrap: wrap;

            }

            .stats h3 {
                font-size: 23px;
            }

            .card {
                width: 300px;
            }

            .float-tag.top {
                right: 0;
            }

            .float-tag.bottom {
                left: 0;
            }
        }


        /* =========================
                                                                                       SMALL MOBILE
                                                                                    ========================= */

        .hero-right {
            width: 100%;
            max-width: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 2;
            margin-right: 150px;
            margin-top: -50px;

        }

        .hero-right .img {
            width: 100%;
            max-width: 560px;

            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);

            margin: right 1px;
            0px;
        }

        .hero-right .img img {
            width: 100%;

            display: block;
            object-fit: cover;

            transition: transform 0.4s ease;
            margin-top: 50px;
        }

        .hero-right .img img:hover {
            transform: scale(1.03);
        }

        .course-info {
            max-width: 1280px;
            margin: -10px auto 40px;
            padding: 35px 45px;
            background: #ffffff;
            border-radius: 15px;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            align-items: center;
            gap: 50px;
            position: relative;
            z-index: 5;

            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
        }

        /* Individual item */
        .info-item {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        /* Icon */
        .info-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffb900;
            font-size: 38px;
        }

        /* Text */
        .info-content span {
            display: block;
            color: #687080;
            font-size: 15px;
            margin-bottom: 8px;
            font-weight: 400;
        }

        .info-content h3 {
            margin: 0;
            color: #363636;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.2;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .course-info {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
                padding: 30px;
            }

            .info-item:first-child {
                grid-column: span 2;
            }
        }

        /* Mobile */
        @media (max-width: 600px) {
            .course-info {
                grid-template-columns: 1fr;
                margin: 20px 15px;
                padding: 25px 20px;
                gap: 25px;
            }

            .info-item:first-child {
                grid-column: auto;
            }

            .info-item {
                gap: 15px;
            }

            .info-icon {
                font-size: 32px;
            }

            .info-content h3 {
                font-size: 18px;
            }

            .info-content span {
                font-size: 14px;
            }
        }

        /* summer intership hydrabad */

        .course-overview {
            max-width: 1500px;
            margin: 50px auto;
            padding: 45px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.02);

            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 60px;
        }

        /* Common Heading */

        .course-summary h2,
        .course-details h2 {
            margin-bottom: 20px;
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-left: 110px;
        }



        /* Summary */

        .course-summary p {
            color: #666;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 15px;
            margin-left: 110px;
            font-weight: 500;
        }


        /* youtube */


        .youtube-video {
            width: 100%;
            max-width: 600px;
            height: 400px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 5px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            margin-left: 120px;
        }

        .youtube-video iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }


        /* course deatil */

        .courses-section {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .courses-section h2 {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #252b3a;
            margin-bottom: 30px;
        }


        /* Scroll area */
        .courses-list {
            max-height: 700px;
            overflow-y: auto;
            padding: 8px 12px 8px 4px;
        }


        /* Scrollbar */
        .courses-list::-webkit-scrollbar {
            width: 6px;
        }

        .courses-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .courses-list::-webkit-scrollbar-thumb {
            background: #b8b8b8;
            border-radius: 10px;
        }


        /* Course Card */
        .course-card {
            position: relative;
            min-height: 150px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            margin-bottom: 16px;
            padding: 25px 28px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);

            transition: all 0.3s ease;
        }


        /* Hover */
        .course-card:hover {
            transform: translateY(-4px);
            border-color: #ffc107;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.10);
        }


        /* Left Content */
        .course-content {
            flex: 1;
        }

        .course-content h3 {
            margin: 0 0 14px;
            font-size: 20px;
            font-weight: 700;
            color: #303746;
        }


        /* Duration */
        .course-duration {
            color: #f7a900;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 14px;
        }

        .course-duration i {
            margin-right: 6px;
        }


        /* Links */
        .course-links {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .course-links a {
            width: fit-content;
            color: #ff3030;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .course-links a:hover {
            color: #d90000;
            padding-left: 4px;
        }

        .course-links span {
            margin-left: 3px;
        }


        /* Price */
        .course-price {
            min-width: 160px;
            text-align: right;
            align-self: flex-end;
            margin-bottom: 4px;
        }

        .course-price strong {
            font-size: 22px;
            font-weight: 700;
            color: #303746;
            margin-right: 7px;
        }

        .course-price del {
            color: #777;
            font-size: 15px;
        }


        /* Mobile */
        @media (max-width: 600px) {

            .courses-section {
                padding: 0 12px;
            }

            .courses-section h2 {
                font-size: 22px;
            }

            .course-card {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
                min-height: auto;
                gap: 18px;
            }

            .course-content h3 {
                font-size: 18px;
            }

            .course-price {
                width: 100%;
                text-align: left;
            }

            .course-price strong {
                font-size: 20px;
            }
        }

        /* Course Details */

        .course-details {
            padding-left: 40px;
            border-left: 1px solid #eeeeee;
        }

        .course-details h2 {
            margin-left: 50px;
            font-size: 25px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 15px 0;
            border-bottom: 1px solid #eeeeee;

            gap: 20px;
        }

        .detail-row span {
            color: #777;
            font-size: 14px;
        }

        .detail-row strong {
            color: #333;
            font-size: 14px;
            text-align: right;
        }


        /* Hover */

        .detail-row:hover strong {
            color: #f5a900;
        }


        /* Tablet */

        @media (max-width: 900px) {

            .course-overview {
                grid-template-columns: 1fr;
                gap: 35px;
                padding: 35px;
            }

            .course-details {
                padding-left: 0;
                padding-top: 30px;
                border-left: none;
                border-top: 1px solid #eeeeee;
            }
        }


        /* Mobile */

        @media (max-width: 600px) {

            .course-overview {
                margin: 30px 15px;
                padding: 25px 20px;
                border-radius: 14px;
            }

            .course-summary h2,
            .course-details h2 {
                font-size: 22px;
            }

            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .detail-row strong {
                text-align: left;
            }
        }

        /* glimpses */

        .glimpses-section {
            background: #fff;
            padding: 40px 20px;
            text-align: center;
            font-family: 'Inter', sans-serif;
        }

        .glimpses-section h2 {
            font-size: 40px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 14px;
            letter-spacing: -0.3px;
        }

        .glimpses-desc {
            max-width: 980px;
            margin: 0 auto 32px;
            font-size: 16.5px;
            line-height: 1.7;
            color: #555;
        }

        .glimpses-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            /* gap kam rakha hai */
            max-width: 1100px;
            margin: 0 auto;
        }

        .glimpses-card {
            background: #fff;
            border: 1px solid #e9e9e9;
            border-radius: 8px;
            padding: 8px;
            overflow: hidden;
        }

        .glimpses-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
            transition: transform 0.3s ease;
        }

        .glimpses-card:hover img {
            transform: scale(1.04);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .glimpses-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .glimpses-section h2 {
                font-size: 22px;
            }

            .glimpses-grid {
                grid-template-columns: 1fr;
            }

            .glimpses-card img {
                height: 220px;
            }
        }

        /* course in hydrabad */


        /* Main Section */
        .why-choose-section {
            padding: 50px 60px;
        }

        /* Heading Center */
        .section-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        /* Container */
        .why-choose-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            column-gap: 20px;
            /* gap kam kar diya */
            row-gap: 20px;
            padding: 30px;
            max-width: 1150px;
            /* container ko limit kiya */
            margin: 0 auto;
            /* center me */
            /* background: #f7f5f2; */
            justify-content: center;
        }

        .why-card {
            background: #ffffff;
            border: 1px solid #eeeeee;
            border-radius: 18px;
            padding: 26px;
            width: 100%;
            height: 255px;
            max-width: 360px;
            /* card ki width fix */
            transition: all 0.25s ease;
        }

        .why-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.07);
        }

        /* Icon Box - screenshot wala teal */
        .why-card i {
            width: 50px;
            height: 48px;
            background: #9edfe0;
            color: #000;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 18px;
            margin-bottom: 18px;
        }

        /* Heading */
        .why-card h3 {
            font-family: 'Inter', sans-serif;
            font-size: 17.5px;
            font-weight: 800;
            color: #111;
            margin-bottom: 12px;
            letter-spacing: -0.2px;
        }

        /* Paragraph */
        .why-card p {
            font-family: 'Inter', sans-serif;
            font-size: 18.3px;
            line-height: 1.65;
            font-weight: 200;


        }

        /* Responsive */
        @media (max-width: 1024px) {
            .why-choose-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .why-choose-container {
                grid-template-columns: 1fr;
                padding: 20px;
            }
        }


        /* how to appy for internship */

        .how-apply-section {
            padding: 60px 40px;
            background: #fbfbfb;
            text-align: center;
        }

        .how-apply-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .how-apply-subtitle {
            color: #666;
            margin-bottom: 40px;
        }

        /* Cards Container */
        .apply-container {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        /* Card */
        .apply-card {
            position: relative;
            background: #fff;
            padding: 30px 20px;
            border-radius: 15px;
            border: 1px solid #eee;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease;
        }

        .apply-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.13);
        }

        /* Icon */
        .apply-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e0ded9;
        }

        .apply-icon i {
            font-size: 30px;
            color: #f5a400;
        }



        /* Heading */
        .apply-card h3 {
            font-size: 19px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        /* Text */
        .apply-card p {
            font-size: 14px;
            line-height: 1.6;
            color: #666;
            margin: 0;

        }

        /* Responsive */
        @media (max-width: 900px) {
            .apply-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .apply-container {
                grid-template-columns: 1fr;
            }
        }

        /* student review */
        .student-reviews {
            padding: 60px 40px;
            background: #f8faff;
        }

        .reviews-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .reviews-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 35px;
        }

        /* Main Div */
        .reviews-container {
            max-width: 1300px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            height: 360px;
        }

        .review-video {
            background: #fff;
            padding: 6px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease;
            height: 360px;
        }

        .review-video:hover {
            transform: translateY(-5px);
        }

        .review-video iframe {
            width: 100%;
            height: 320px;
            display: block;
            border: none;
            border-radius: 8px;
        }

        @media (max-width: 1000px) {
            .reviews-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .reviews-container {
                grid-template-columns: 1fr;
            }
        }

        .check-grid {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 40px;
            /* row gap 16px, column gap 40px */
            max-width: 750px;
            font-family: 'Inter', sans-serif;
            margin-left: 110px;
        }

        .check-grid li {
            position: relative;
            padding-left: 34px;
            font-size: 14.5px;
            font-weight: 600;
            color: #0f102a;
            line-height: 1.4;
            display: flex;
            align-items: center;
            min-height: 24px;
        }

        .check-grid li::before {
            content: "✔";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 22px;
            height: 22px;
            background: #0a0e3a;
            /* dark navy - image jaisa */
            color: #fff;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 11px;
            font-weight: 800;
        }

        /* Mobile pe 1 column */
        @media (max-width: 600px) {
            .check-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }

        .eligibility-section {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            padding: 40px;
            background: #fff;
            border-radius: 15px;
        }

        .eligibility-section h1 {
            text-align: center;
            font-size: 34px;
            margin-bottom: 15px;
        }

        .eligibility-intro {
            text-align: center;
            font-size: 17px;
            margin-bottom: 35px;
        }

        .eligibility-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .eligibility-image {
            width: 45%;
        }

        .eligibility-image img {
            width: 100%;
            height: 700px;
            object-fit: cover;
            border-radius: 12px;
        }

        .eligibility-details {
            width: 55%;
        }

        .eligibility-details h2 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .eligibility-details ul {
            padding-left: 20px;
            margin-bottom: 25px;
        }

        .eligibility-details li {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .eligibility-details p {
            line-height: 1.7;
        }
    </style> --}}

    <style>
        /* =========================================================
                                   DESIGN SYSTEM
                                   A single source of truth for color, type, spacing, and
                                   elevation so every section reads as one coherent brand,
                                   rather than a collection of one-off components.
                                ========================================================= */
        :root {
            /* Brand */
            --color-primary: #2563eb;
            --color-primary-dark: #1d4ed8;
            --color-primary-light: #eff6ff;
            --color-secondary: #4f46e5;
            --color-accent: #f59e0b;
            --color-accent-light: #fef3c7;

            /* Neutrals */
            --color-ink: #111827;
            --color-body: #4b5563;
            --color-muted: #6b7280;
            --color-border: #e5e7eb;
            --color-surface: #ffffff;
            --color-surface-alt: #f8fafc;
            --bg-dark: #ffffff;
            --text-white: #111827;

            /* Type */
            --font-heading: 'Montserrat', 'Segoe UI', sans-serif;
            --font-body: 'Open Sans', 'Segoe UI', sans-serif;

            /* Elevation */
            --shadow-sm: 0 2px 8px rgba(17, 24, 39, 0.06);
            --shadow-md: 0 10px 25px rgba(17, 24, 39, 0.08);
            --shadow-lg: 0 20px 45px rgba(17, 24, 39, 0.12);

            /* Shape */
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;

            /* Layout */
            --container-max: 1300px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-dark);
            color: var(--color-body);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3 {
            font-family: var(--font-heading);
            color: var(--color-ink);
        }

        section {
            padding: 72px 6%;
        }

        section>h2,
        .section-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.3px;
        }

        section>p.section-subtitle {
            text-align: center;
            color: var(--color-muted);
            max-width: 720px;
            margin: 0 auto 40px;
            font-size: 16px;
        }

        /* =========================
                                   HERO SECTION
                                ========================= */

        .hero {
            min-height: 620px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            padding: 96px 8%;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f5f9ff 0%, #eef4ff 50%, #ffffff 100%);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(37, 99, 235, 0.08);
            border-radius: 50%;
            top: -180px;
            right: -100px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(79, 70, 229, 0.07);
            border-radius: 50%;
            bottom: -150px;
            left: -100px;
        }

        .hero-left {
            width: 55%;
            position: relative;
            z-index: 2;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--color-primary-light);
            color: var(--color-primary-dark);
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid rgba(37, 99, 235, 0.15);
            margin-bottom: 22px;
            margin-left: 190px;
        }

        .hero-left h1 {
            line-height: 1.15;
            margin: 0 0 22px;
            color: var(--color-ink);
            font-weight: 700;
            letter-spacing: -1px;
            font-size: 44px;
            margin-left: 190px;
        }

        .hero-left h1 span {
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-left p {
            max-width: 560px;
            font-size: 17px;
            line-height: 1.8;
            color: var(--color-body);
            margin-bottom: 30px;
            margin-left: 190px;
        }

        /* Buttons */

        .hero-btns {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 40px;
        }

        .hero-btns a {
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            color: #ffffff;
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.35);
        }

        .btn-secondary {
            color: var(--color-primary);
            background: #ffffff;
            border: 1px solid var(--color-border);
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            background: var(--color-primary-light);
        }

        /* Stats */

        .stats {
            display: flex;
            gap: 45px;
        }

        .stats div {
            position: relative;
        }

        .stats h3 {
            margin: 0 0 5px;
            font-size: 27px;
            color: var(--color-primary-dark);
            font-weight: 800;
        }

        .stats span {
            font-size: 13px;
            color: var(--color-muted);
        }

        /* Right-hand visual */

        .hero-right {
            width: 42%;
            max-width: 520px;
            min-height: 400px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2;
            margin-right: 160px;
            margin-top: -100px;
        }

        .hero-right .img {
            width: 100%;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);

        }

        .hero-right .img img {
            width: 100%;
            display: block;
            object-fit: cover;
            transition: transform 0.4s ease;

        }

        .hero-right .img img:hover {
            transform: scale(1.03);
        }

        .card {
            width: 350px;
            padding: 45px 35px;
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: var(--shadow-lg);
            position: relative;
            z-index: 2;
            transition: all 0.4s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 70px rgba(31, 41, 55, 0.2);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.15);
        }

        .card h2 {
            margin: 0 0 8px;
            font-size: 25px;
            font-weight: 800;
        }

        .card .hub {
            margin: 0 0 25px;
            color: var(--color-primary);
            font-size: 15px;
            font-weight: 600;
        }

        /* Technologies */

        .techs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .techs span {
            padding: 9px 13px;
            border-radius: 8px;
            background: var(--color-surface-alt);
            color: #374151;
            font-size: 13px;
            font-weight: 600;
        }

        /* Floating tags */

        .float-tag {
            position: absolute;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            box-shadow: var(--shadow-md);
            z-index: 3;
            animation: float 3s ease-in-out infinite;
        }

        .float-tag.top {
            top: 35px;
            right: 5px;
        }

        .float-tag.bottom {
            bottom: 35px;
            left: 0;
            animation-delay: 1s;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0);
            }
        }

        /* Tablet */
        @media (max-width: 1000px) {
            .hero {
                padding: 70px 5%;
                gap: 30px;
            }

            .hero-left {
                width: 55%;
            }

            .hero-right {
                width: 45%;
            }

            .hero-left h1 {
                font-size: 38px;
            }

            .card {
                width: 300px;
            }

            .stats {
                gap: 25px;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 60px 20px;
                gap: 50px;
            }

            .hero-left {
                width: 100%;
            }

            .hero-right {
                width: 100%;
                min-height: 350px;
            }

            .hero-left h1 {
                font-size: 32px;
            }

            .hero-left p {
                font-size: 15px;
                margin-left: auto;
                margin-right: auto;
            }

            .hero-btns {
                justify-content: center;
                flex-wrap: wrap;
            }

            .stats {
                justify-content: center;
                gap: 25px;
                flex-wrap: wrap;
            }

            .stats h3 {
                font-size: 23px;
            }

            .card {
                width: 300px;
            }

            .float-tag.top {
                right: 0;
            }

            .float-tag.bottom {
                left: 0;
            }
        }

        /* =========================
                                   COURSE INFO STRIP
                                ========================= */

        .course-info {
            max-width: var(--container-max);
            margin: -10px auto 40px;
            padding: 35px 45px;
            background: #ffffff;
            border-radius: var(--radius-md);
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            align-items: center;
            gap: 50px;
            position: relative;
            z-index: 5;
            box-shadow: var(--shadow-md);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .info-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-accent);
            font-size: 34px;
        }

        .info-content span {
            display: block;
            color: var(--color-muted);
            font-size: 15px;
            margin-bottom: 8px;
            font-weight: 400;
        }

        .info-content h3 {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.2;
        }

        @media (max-width: 992px) {
            .course-info {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
                padding: 30px;
            }

            .info-item:first-child {
                grid-column: span 2;
            }
        }

        @media (max-width: 600px) {
            .course-info {
                grid-template-columns: 1fr;
                margin: 20px 15px;
                padding: 25px 20px;
                gap: 25px;
            }

            .info-item:first-child {
                grid-column: auto;
            }

            .info-item {
                gap: 15px;
            }

            .info-icon {
                font-size: 30px;
            }

            .info-content h3 {
                font-size: 18px;
            }

            .info-content span {
                font-size: 14px;
            }
        }


        /* check grid */



        .check-grid {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 40px;
            /* row gap 16px, column gap 40px */
            max-width: 750px;
            font-family: 'Inter', sans-serif;
            margin-left: 60px;
        }

        .check-grid li {
            position: relative;
            padding-left: 34px;
            font-size: 14.5px;
            font-weight: 600;
            color: #0f102a;
            line-height: 1.4;
            display: flex;
            align-items: center;
            min-height: 24px;
        }

        .check-grid li::before {
            content: "✔";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 22px;
            height: 22px;
            background: #0a0e3a;
            /* dark navy - image jaisa */
            color: #fff;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 11px;
            font-weight: 800;
        }

        /* Mobile pe 1 column */
        @media (max-width: 600px) {
            .check-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }

        /* =========================
                                   COURSE OVERVIEW
                                ========================= */

        .course-overview {
            max-width: var(--container-max);
            margin: 50px auto;
            padding: 48px;
            background: #ffffff;
            border-radius: var(--radius-lg);
            /* box-shadow: var(--shadow-sm); */
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 60px;
            margin-top: -100px;
        }

        .course-summary h2,
        .course-details h2 {
            margin-bottom: 20px;
            font-size: 26px;
            font-weight: 700;
            margin-left: 60px;
        }

        .course-summary p {
            color: var(--color-body);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 15px;
            font-family: var(--font-body);
            margin-left: 60px;

        }

        .course-summary .lede {
            font-size: 22px;
            font-weight: 700;
            color: var(--color-ink);
            margin-top: 10px;
            margin-left: 60px;
        }

        .youtube-video {
            width: 100%;
            max-width: 560px;
            height: 320px;
            margin: 24px 0;
            overflow: hidden;
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-md);
            margin-left: 60px;
        }

        .youtube-video iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        .benefits-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            max-width: 650px;
            margin-left: 60px;
        }

        .benefits-list li {
            position: relative;
            padding-left: 38px;
            margin-bottom: 16px;
            font-size: 16px;
            font-weight: 600;
            color: var(--color-ink);
            line-height: 1.5;
        }

        .benefits-list li::before {
            content: "✔";
            position: absolute;
            left: 0;
            top: 0px;
            width: 22px;
            height: 22px;
            background: var(--color-primary-dark);
            color: #fff;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
        }

        /* Course list */

        .courses-section {
            max-width: 900px;
            margin: 0 auto;
            padding: 0;
        }

        .courses-section h2 {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .courses-list {
            max-height: 700px;
            overflow-y: auto;
            padding: 8px 12px 8px 4px;
        }

        .courses-list::-webkit-scrollbar {
            width: 6px;
        }

        .courses-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .courses-list::-webkit-scrollbar-thumb {
            background: #b8b8b8;
            border-radius: 10px;
        }

        .course-card {
            position: relative;
            min-height: 150px;
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: 14px;
            margin-bottom: 16px;
            padding: 25px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-4px);
            border-color: var(--color-primary);
            box-shadow: var(--shadow-md);
        }

        .course-content {
            flex: 1;
        }

        .course-content h3 {
            margin: 0 0 14px;
            font-size: 20px;
            font-weight: 700;
        }

        .course-duration {
            color: var(--color-accent);
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 14px;
        }

        .course-duration i {
            margin-right: 6px;
        }

        .course-links {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .course-links a {
            width: fit-content;
            color: var(--color-primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .course-links a:hover {
            color: var(--color-primary-dark);
            padding-left: 4px;
        }

        .course-links span {
            margin-left: 3px;
        }

        .course-price {
            min-width: 160px;
            text-align: right;
            align-self: flex-end;
            margin-bottom: 4px;
        }

        .course-price strong {
            font-size: 22px;
            font-weight: 700;
            margin-right: 7px;
        }

        .course-price del {
            color: var(--color-muted);
            font-size: 15px;
        }

        @media (max-width: 600px) {
            .courses-section h2 {
                font-size: 22px;
            }

            .course-card {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
                min-height: auto;
                gap: 18px;
            }

            .course-content h3 {
                font-size: 18px;
            }

            .course-price {
                width: 100%;
                text-align: left;
            }

            .course-price strong {
                font-size: 20px;
            }
        }

        .course-details {
            padding-left: 40px;
            border-left: 1px solid var(--color-border);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--color-border);
            gap: 20px;
        }

        .detail-row span {
            color: var(--color-muted);
            font-size: 14px;
        }

        .detail-row strong {
            color: var(--color-ink);
            font-size: 14px;
            text-align: right;
        }

        .detail-row:hover strong {
            color: var(--color-accent);
        }

        @media (max-width: 900px) {
            .course-overview {
                grid-template-columns: 1fr;
                gap: 35px;
                padding: 35px;
            }

            .course-details {
                padding-left: 0;
                padding-top: 30px;
                border-left: none;
                border-top: 1px solid var(--color-border);
            }
        }

        @media (max-width: 600px) {
            .course-overview {
                margin: 30px 15px;
                padding: 25px 20px;
                border-radius: 14px;
            }

            .course-summary h2,
            .course-details h2 {
                font-size: 22px;
            }

            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .detail-row strong {
                text-align: left;
            }
        }

        /* =========================
                                   GLIMPSES / GALLERY
                                ========================= */

        .glimpses-section {
            /* background: var(--color-surface-alt); */
            text-align: center;
            background: #fbfafa;
            margin-top: -130px;
        }

        .glimpses-desc {
            max-width: 900px;
            margin: 0 auto 40px;
            font-size: 16px;
            line-height: 1.8;
            color: var(--color-body);
        }

        .glimpses-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            max-width: var(--container-max);
            margin: 0 auto;
        }

        .glimpses-card {
            background: #fff;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            padding: 8px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .glimpses-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
            transition: transform 0.3s ease;
            background: var(--color-border);
        }

        .glimpses-card:hover img {
            transform: scale(1.04);
        }

        @media (max-width: 1024px) {
            .glimpses-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            section>h2 {
                font-size: 24px;
            }

            .glimpses-grid {
                grid-template-columns: 1fr;
            }

            .glimpses-card img {
                height: 220px;
            }
        }


        /* traning */
        .training-location-section {
            padding: 60px 20px;
            text-align: center;
        }

        .training-location-section .section-title {
            font-size: 30px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 40px;
            font-family: 'Inter', sans-serif;
        }

        .training-location-container {
            display: flex;
            justify-content: center;
            /* center me lane ke liye */
            align-items: stretch;
            gap: 30px;
            flex-wrap: wrap;
            max-width: 800px;
            margin: 0 auto;
            /* pura container center */
        }

        .training-location-card {
            background: #ffffff;
            border: 1px solid #4a7bff;
            border-top: 4px solid #0d6efd;
            border-radius: 12px;
            padding: 28px 22px;
            width: 100%;
            max-width: 320px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(13, 71, 255, 0.06);
            transition: all 0.3s ease;
        }

        .training-location-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(13, 71, 255, 0.12);
        }

        .training-location-card i {
            width: 48px;
            height: 48px;
            background: #f0f6ff;
            color: #0d6efd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin: 0 auto 18px auto;
        }

        .training-location-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 10px 0;
        }

        .training-location-card p {
            font-size: 14.5px;
            line-height: 1.6;
            color: #475569;
            margin: 0;
        }




        /* =========================
                                   WHY CHOOSE / LOCATIONS
                                ========================= */

        .why-choose-section {
            padding: 64px 6%;
            background: #fbfafa;
        }


        .why-choose-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            max-width: var(--container-max);
            margin: 0 auto;
            justify-content: center;
            background: #fbfafa;
        }

        .why-card {
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: 28px;
            width: 100%;
            max-width: 380px;
            transition: all 0.25s ease;
            box-shadow: var(--shadow-sm);

        }

        .why-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--color-primary);
        }

        .why-card i {
            width: 52px;
            height: 52px;
            background: var(--color-primary-light);
            color: var(--color-primary);
            border-radius: var(--radius-sm);
            display: grid;
            place-items: center;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .why-card h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -0.2px;
        }

        .why-card p {
            font-size: 15px;
            line-height: 1.7;
            color: var(--color-body);
            font-weight: 400;
        }

        @media (max-width: 1024px) {
            .why-choose-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .why-choose-container {
                grid-template-columns: 1fr;
            }

            .why-choose-section {
                padding: 48px 5%;
            }
        }

        /* =========================
                                   HOW TO APPLY
                                ========================= */

        .how-apply-section {
            /* background: var(--color-surface-alt); */
            text-align: center;
            background: #fbfafa;
        }

        .how-apply-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .how-apply-subtitle {
            color: var(--color-muted);
            margin-bottom: 44px;
        }

        .eligibility-section {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            padding: 40px;
            background: #fbfafa;
            border-radius: 15px;
        }

        .eligibility-section h1 {
            text-align: center;
            font-size: 34px;
            margin-bottom: 15px;
        }

        .eligibility-intro {
            text-align: center;
            font-size: 17px;
            margin-bottom: 35px;
        }

        .eligibility-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .eligibility-image {
            width: 45%;
        }

        .eligibility-image img {
            width: 100%;
            height: 700px;
            object-fit: cover;
            border-radius: 12px;
        }

        .eligibility-details {
            width: 55%;
        }

        .eligibility-details h2 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .eligibility-details ul {
            padding-left: 20px;
            margin-bottom: 25px;
        }

        .eligibility-details li {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .eligibility-details p {}

        .apply-container {
            max-width: var(--container-max);
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .apply-card {
            position: relative;
            background: #fff;
            padding: 32px 22px;
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-sm);
            transition: 0.3s ease;
        }

        .apply-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .apply-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--color-primary-light);
        }

        .apply-icon i {
            font-size: 26px;
            color: var(--color-primary);
        }

        .apply-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .apply-card p {
            font-size: 14px;
            line-height: 1.6;
            color: var(--color-muted);
            margin: 0;
        }

        @media (max-width: 900px) {
            .apply-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .apply-container {
                grid-template-columns: 1fr;
            }
        }

        /* =========================
                                   STUDENT REVIEWS
                                ========================= */

        .student-reviews {
            background: #fbfafa;
        }

        .reviews-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .reviews-subtitle {
            text-align: center;
            color: var(--color-muted);
            margin-bottom: 40px;
        }

        .reviews-container {
            max-width: 1300px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .review-video {
            background: #fff;
            padding: 6px;
            border-radius: var(--radius-sm);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: 0.3s ease;
        }

        .review-video:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .review-video iframe {
            width: 100%;
            height: 320px;
            display: block;
            border: none;
            border-radius: 8px;
        }

        @media (max-width: 1000px) {
            .reviews-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .reviews-container {
                grid-template-columns: 1fr;
            }
        }

        /* =========================
                                   LOCATIONS / TRAINING MODES
                                ========================= */

        .training-wrapper {
            max-width: 900px;
            margin: 0 auto;
        }

        .location-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .loc-icon {
            width: 38px;
            height: 38px;
            background: var(--color-accent-light);
            border-radius: 8px;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .loc-icon.blue {
            background: var(--color-primary-light);
        }

        .location-head h2 {
            font-size: 22px;
            font-weight: 800;
        }

        .location-block {
            margin-bottom: 44px;
        }

        .training-card {
            background: #fff;
            border: 1px solid var(--color-border);
            border-left: 4px solid var(--color-primary);
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 14px;
            transition: 0.25s ease;
        }

        .training-card:hover {
            transform: translateX(4px);
            box-shadow: var(--shadow-sm);
            border-left-color: var(--color-accent);
        }

        .training-card h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .training-card p {
            font-size: 15px;
            color: var(--color-body);
            line-height: 1.6;
            margin: 0;
        }

        .tag {
            display: inline-block;
            margin-top: 10px;
            background: var(--color-accent-light);
            color: #92400e;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.3px;
        }

        .training-card.highlight {
            border-left-color: var(--color-primary);
            background: var(--color-primary-light);
        }

        /* =========================
                                   COMPLIANCE / CERTIFICATIONS
                                ========================= */

        .compliances-section {
            position: relative;
            background: var(--color-surface-alt);
            padding-bottom: 110px;
        }

        .compliances-section .container {
            max-width: var(--container-max);
            margin: 0 auto;
        }

        .cert-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 20px;
        }

        .cert-item {
            background: #fff;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-sm);
        }

        .cert-item img {
            max-width: 100%;
            height: auto;
        }

        .request-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            padding: 20px 0;
        }

        .bar-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
        }

        .btn-request {
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.15);
            padding: 12px 28px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.25s ease;
        }

        .btn-request:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: translateY(-2px);
        }

        .back-to-top {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            display: grid;
            place-items: center;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.25s ease;
        }

        .back-to-top:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        @media (max-width: 768px) {
            .cert-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .bar-content {
                flex-direction: column;
                gap: 12px;
            }
        }

        .back-to-top {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 45px;
            height: 45px;
            background: #ffc107;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s ease;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-4px);
        }
    </style>
@endsection

@section('content')
    <section class="hero">
        <div class="hero-left">

            <div class="badge">
                <span>🔥</span> Internship Program 2026
            </div>

            <h1>
                Summer Training<br>
                <span>Internship in Bangalore,Hydrabad</span>
            </h1>

            <p>
                Gain practical experience through industry projects, expert mentorship,
                hands-on training, and career-focused internship programs for ECE students.
            </p>

        </div>

        <div class="hero-right">
            <div class="img">
                <img src="{{ ('images/ban.png') }}" alt="Summer Training Internship in Bangalore">
            </div>
        </div>
    </section>



    <section class="course-overview" style="margin-top: -35px;">

        <!-- LEFT SIDE -->
        <div class="course-summary">

            <h2>Best Internship for ECE Students</h2>

            <div class="youtube-video">
                <div class="video-box">
                    <iframe src="https://www.youtube.com/embed/BpOvygvCGew" title="Summer Training Internship Bangalore"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
            <br>
            <p>
                Li-Mat Soft Solutions offers offline internships for ECE, B.Tech, and IT students, providing hands-on
                experience, live projects, expert mentorship, and industry-relevant skills to build a strong career
                foundation.
            </p>

            <p style="font-size: 25px;font-weight:bold;color:black">
                Benefits of Our Offline Internship for ECE Students:
            </p>
            <p>Our Offline Internship for ECE Students offer more than just practical experience. They are stepping stones
                to building confidence, sharpening skills, and understanding industry expectations. Key benefits include:
            </p>
            <br>

            <ul class="check-grid">
                <li>Work On Real-Time Projects</li>
                <li>International Certification</li>
                <li>Hands on Experience</li>
                <li>Internship Completion Certificate</li>
                <li>Get Trained by Industry Expert</li>
                <li>Group Discount</li>
            </ul>



        </div>


        <!-- RIGHT SIDE -->
        <div class="course-details">

            <h2>Courses Offered Under this Program</h2>

            <section class="courses-section">

                <div class="courses-list">

                    <!-- COURSE 1 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Full Stack Java Internship Course</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 12000</strong>
                            <del>₹ 15000</del>
                        </div>

                    </div>


                    <!-- COURSE 2 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Python Full Stack Web Development</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 10200</strong>
                            <del>₹ 12000</del>
                        </div>

                    </div>


                    <!-- COURSE 3 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Machine Learning with Python</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 10500</strong>
                            <del>₹ 15000</del>
                        </div>

                    </div>


                    <!-- COURSE 4 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Cloud Computing AWS</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 10200</strong>
                            <del>₹ 12000</del>
                        </div>

                    </div>


                    <!-- COURSE 5 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Cyber Security</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 11500</strong>
                            <del>₹ 15000</del>
                        </div>

                    </div>


                    <!-- COURSE 6 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Full Stack Web Development - Angular + NodeJs</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 10500</strong>
                            <del>₹ 15000</del>
                        </div>

                    </div>


                    <!-- COURSE 7 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Full Stack Web Development - React + NodeJs</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 10500</strong>
                            <del>₹ 15000</del>
                        </div>

                    </div>


                    <!-- COURSE 8 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Core Java</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 8400</strong>
                            <del>₹ 12000</del>
                        </div>

                    </div>


                    <!-- COURSE 9 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>IoT</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 9600</strong>
                            <del>₹ 12000</del>
                        </div>

                    </div>


                    <!-- COURSE 10 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Artificial Intelligence</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 12750</strong>
                            <del>₹ 17000</del>
                        </div>

                    </div>


                    <!-- COURSE 11 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Data Science with Python</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 10500</strong>
                            <del>₹ 15000</del>
                        </div>

                    </div>


                    <!-- COURSE 12 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Digital Marketing</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 9800</strong>
                            <del>₹ 14000</del>
                        </div>

                    </div>


                    <!-- COURSE 13 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Embedded Systems</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 9600</strong>
                            <del>₹ 12000</del>
                        </div>

                    </div>


                    <!-- COURSE 14 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>VLSI Design</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 9600</strong>
                            <del>₹ 12000</del>
                        </div>

                    </div>


                    <!-- COURSE 15 -->
                    <div class="course-card">

                        <div class="course-content">

                            <h3>Data Analytics Course</h3>

                            <div class="course-duration">
                                <i class="fa-regular fa-clock"></i>
                                30–45 Days
                            </div>

                            <div class="course-links">
                                <a href="#">Enroll Now <span>→</span></a>
                                <a href="#">Course Details <span>→</span></a>
                            </div>

                        </div>

                        <div class="course-price">
                            <strong>₹ 10500</strong>
                            <del>₹ 15000</del>
                        </div>

                    </div>

                </div>

            </section>

        </div>

    </section>

    <section class="why-choose-section">

        <h2 class="section-title">
            Why Summer Internship for Electronics and<br> Communication Engineering Students:
        </h2>

        <div class="why-choose-container">

            <div class="why-card">
                <i class="fa-solid fa-laptop-code"></i>
                <h3> Practical Exposure</h3>
                <p>
                    Gain hands-on experience with VLSI, Embedded Systems, and modern industry tools.
                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-arrow-up-right-dots"></i>

                <h3>Skill Enhancement</h3>

                <p>
                    Master Embedded Systems and IoT while gaining practical experience and improving technical skills.

                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-chart-line"></i>

                <h3>Career Growth</h3>

                <p>
                    Build a strong career foundation with expert guidance and opportunities.
                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-network-wired"></i>

                <h3>Networking Opportunities</h3>

                <p>
                    Build a strong professional network through collaboration with peers and industry professionals.
                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-microchip"></i>
                <h3>Industry-Relevant Skills</h3>
                <p>
                    Develop practical skills in VLSI, Embedded Systems, and IoT technologies aligned with industry needs.
                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-user-graduate"></i>
                <h3>Expert Guidance</h3>
                <p>
                    Learn from experienced mentors and receive guidance to improve your technical and professional skills.
                </p>
            </div>

        </div>

    </section>


    <section class="glimpses-section">

        <h2>Glimpses from Our Best Internship for CSE Students</h2>

        <p class="glimpses-desc">
            Our internship for B.Tech Computer Science students provides
            practical exposure to real-world projects, enhancing technical
            skills, problem-solving abilities, and hands-on experience with
            industry tools and technologies.
        </p>

        <div class="glimpses-grid">

            <div class="glimpses-card">
                <img src="{{ ('images/b1.jpg') }}" alt="Bangalore Internship">
            </div>

            <div class="glimpses-card">
                <img src="{{ ('images/b2.jpg') }}" alt="Bangalore Internship">
            </div>

            <div class="glimpses-card">
                <img src="{{ ('images/b3.jpg') }}" alt="Bangalore Internship">
            </div>

            <div class="glimpses-card">
                <img src="{{ ('images/b4.jpg') }}" alt="Bangalore Internship">
            </div>

        </div>

    </section>

    <section class="why-choose-section">

        <h2 class="section-title">
            Why Choose Our Training Internship Program?
        </h2>

        <div class="why-choose-container">

            <div class="why-card">
                <i class="fa-solid fa-laptop-code"></i>
                <h3>Work On Real-Time Projects</h3>
                <p>
                    Gain practical skills and industry experience through real-world projects.
                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-user-tie"></i>
                <h3>Get Hands-On
                    Experience</h3>
                <p>

                    Gain practical skills and industry exposure through a CSE internship.

                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-code"></i>
                <h3>Get Trained by Industry Experts</h3>
                <p>
                    Learn from industry experts and gain practical knowledge.

                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-diagram-project"></i>
                <h3>Networking Opportunities</h3>
                <p>
                    Gain practical skills and expert mentorship.
                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-certificate"></i>
                <h3>International Certification</h3>
                <p>
                    Earn a recognized certification and boost your career prospects.

                </p>
            </div>

            <div class="why-card">
                <i class="fa-solid fa-briefcase"></i>
                <h3>Internship Completion Certificate</h3>
                <p>
                    Earn a certificate to showcase your skills

                </p>
            </div>

        </div>

    </section>


    <section class="how-apply-section">

        <h2 class="how-apply-title">How to Apply?</h2>

        <p class="how-apply-subtitle">
            Follow these simple steps to start your Bangalore internship journey.
        </p>

        <div class="apply-container">

            <div class="apply-card">
                <div class="apply-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <h3>Choose Internship</h3>

                <p>
                    Select the internship program that matches your career goals.
                </p>
            </div>

            <div class="apply-card">
                <div class="apply-icon">
                    <i class="fa-solid fa-file-pen"></i>
                </div>

                <h3>Fill Application</h3>

                <p>
                    Complete the application form with your basic details.
                </p>
            </div>

            <div class="apply-card">
                <div class="apply-icon">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>

                <h3>Submit Form</h3>

                <p>
                    Review your details and submit your application.
                </p>
            </div>

            <div class="apply-card">
                <div class="apply-icon">
                    <i class="fa-solid fa-rocket"></i>
                </div>

                <h3>Start Internship</h3>

                <p>
                    Get confirmation and begin your internship journey.
                </p>
            </div>

        </div>

    </section>

    {{-- eliglibity crita --}}

    <div class="eligibility-section">

        <h1 style="margin-left: 20px;font-size:30px;font-weight:bold;">Eligibility & Duration for Internship for B Tech CSE
            Students</h1>

        <p class="eligibility-intro" style="margin-left: 20px;font-size:18px;font-weight:bold;">
            To enroll in internship courses for CSE students,<br> candidates usually need
            to meet the following eligibility criteria:
        </p>

        <div class="eligibility-content">

            <!-- Left Side Image -->
            <div class="eligibility-image">
                <img src="{{ ('images/internshipeligibility.png') }}" alt="B Tech CSE Internship">
            </div>

            <!-- Right Side Content -->
            <div class="eligibility-details">

                <h2 style="margin-left: 20px;font-size:20px;font-weight:bold;">Experience Details</h2>

                <ul types="number">
                    <li><b>1 Academic Background:</b> Must be enrolled in a Computer Science or related degree program.</li>
                    <li><b>2 Technical Skills:</b>Foundational knowledge of programming languages.
                        Basic understanding of software development, data analysis, or IT systems</li>
                    <li><b>3 Course Prerequisites:</b>Completion of specific coursework, if required by the program.</li>
                    <li><b>4 Interest and Motivation:</b> A strong interest in gaining practical experience and improving
                        technical
                        skills in real-world scenarios.
                        Meeting these criteria ensures that students can fully benefit from the internship, paving the way
                        to access the best internship for CSE students and enhance their career prospects</li>
                </ul>

                <strong style="margin-left: 20px;font-size:20px;">Duration</strong>

                <p style="margin-left: 20px;font-size:18px;font-weight:bold;">
                    1 Month Internship for CSE Students
                </p>
                <p style="margin-left: 20px">Our 1-month CSE internship offers practical experience, technical skills, and
                    real-world exposure.
                    Suitable for 1st, 2nd, and 3rd-year students, it’s a great way to build your knowledge and start your
                    tech career.</p>

            </div>

        </div>

    </div>

    <section class="student-reviews">

        <h2 class="reviews-title">Student Reviews</h2>

        <p class="reviews-subtitle">
            Hear what our students say about their internship experience.
        </p>

        <div class="reviews-container">

            <div class="review-video">
                <iframe src="https://www.youtube.com/embed/699-wgu7P1k" allowfullscreen></iframe>
            </div>

            <div class="review-video">
                <iframe src="https://www.youtube.com/embed/WwRKIea1rKs" allowfullscreen></iframe>
            </div>

            <div class="review-video">
                <iframe src="https://www.youtube.com/embed/OlKUN1i5xnc" allowfullscreen></iframe>
            </div>

            <div class="review-video">
                <iframe src="https://www.youtube.com/embed/eZTSVoyvD0w" allowfullscreen></iframe>
            </div>

        </div>

    </section>

    <section class="compliances-section">
        <div class="container">
            <div class="section-header text-center fade-in-up">
                <h2 style="color:black">Our Compliances</h2>
            </div>

            <div class="compliances-wrapper fade-in-up">
                <div class="compliances-container">
                    <div class="cert-grid">
                        <div class="cert-item"><img src="{{('images/cmm1.png') }}"
                                alt="CMMI Level 3 Compliance Certificate">
                        </div>
                        <div class="cert-item"><img src="{{('images/iso.png') }}"
                                alt="ISO/IEC 20000 Compliance Certificate">
                        </div>
                        <div class="cert-item"><img src="{{('images/iso1.png') }}"
                                alt="ISO/IEC 27001 Compliance Certificate">
                        </div>
                        <div class="cert-item"><img src="{{('images/iso1.png') }}" alt="ISO 9001 Compliance Certificate">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tech-pattern-overlay"></div>

        <div class="request-bar">
            <div class="container bar-content">
                <a href="https://wa.me/918799488096" class="btn-request">Request a Call Back</a>
                <div class="back-to-top" id="backToTop">
                    <i class="fa-solid fa-angles-up"></i>
                </div>
            </div>
        </div>
        <div class="wave-bg"></div>
    </section>

    <script>
        const backToTop = document.getElementById("backToTop");

        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                backToTop.classList.add("show");
            } else {
                backToTop.classList.remove("show");
            }
        });

        backToTop.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>




@endsection