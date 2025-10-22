<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>جمعية حوسبة اللغة العربية و إثراء المحتوى العربي على الإنترنت</title>
    <meta name="description" content="جمعية أردنية تُعنى بتدريب الطلاب على إثراء المحتوى الرقمي العربي ودعم أبحاث حوسبة اللغة العربية.">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- الفقاعات العائمة في الخلفية -->
    <div class="floating-bubbles">
        <div class="bubble bubble-1"></div>
        <div class="bubble bubble-2"></div>
        <div class="bubble bubble-3"></div>
        <div class="bubble bubble-4"></div>
        <div class="bubble bubble-5"></div>
    </div>

    <!-- التنقل الزجاجي -->
    <nav class="glass-nav">
        <div class="container">
            <div class="nav-content">
                <div class="nav-logo">
                    <img src="https://ithra.org/images/small.png" alt="شعار الجمعية">
                    <span>جمعية الحوسبة اللغوية</span>
                </div>

                <!-- زر القائمة للجوال -->
                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="تبديل القائمة">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>

                <!-- قائمة الملاحة -->
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php#about" class="nav-link">من نحن</a></li>
                    <li><a href="index.php#programs" class="nav-link">برامجنا</a></li>
                    <li><a href="index.php#stats" class="nav-link">إنجازاتنا</a></li>
                    <!-- Dropdown for extra links -->
                    <li class="nav-dropdown">
                        <a href="#" class="nav-link dropdown-toggle">المزيد</a>
                        <ul class="dropdown-menu">
                            <li><a href="activities.php" class="nav-link">الأنشطة</a></li>
                            <li><a href="news.php" class="nav-link">اخبار الجمعية</a></li>
                            <li><a href="conference.php" class="nav-link">المؤتمرات</a></li>
                            <li><a href="vision.php" class="nav-link">الرؤية والرسالة</a></li>
                            <li><a href="index.php#contact" class="nav-link">اتصل بنا</a></li>
                        </ul>
                    </li>
                </ul>

                <div class="nav-actions">
                    <button class="theme-toggle" id="themeToggle">
                        <span class="theme-icon">🌙</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main>