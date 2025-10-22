<?php include 'header.php'; ?>

<style>
.vision-section {
    padding: 4rem 0;
    background: var(--light-bg);
}
.vision-card {
    background: var(--card-bg);
    border-radius: 20px;
    padding: 2.5rem;
    box-shadow: var(--shadow);
    margin-bottom: 2.5rem;
    border: 1px solid rgba(26, 86, 50, 0.1);
    position: relative;
    overflow: hidden;
}
.vision-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
    height: 6px;
    background: linear-gradient(90deg, var(--accent), var(--primary));
}
.vision-card h2 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 1.5rem;
    text-align: right;
    border-bottom: 2px solid var(--accent);
    padding-bottom: 0.75rem;
    display: inline-block;
}
[data-theme="dark"] .vision-card h2 {
    color: var(--white);
}
.vision-card p {
    color: var(--light-text);
    line-height: 2;
    font-size: 1.1rem;
    text-align: right;
    margin-bottom: 1rem;
}
.vision-card p:last-child {
    margin-bottom: 0;
}
</style>

<!-- Hero Section -->
<section class="hero-advanced" style="padding-top: 80px; min-height: 40vh;">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <span>🌟 الرؤية والرسالة</span>
            </div>
            <h1 class="hero-title">
                <span class="title-line">الرؤية والرسالة</span>
                <span class="title-line accent">والهدف الاستراتيجي</span>
            </h1>
        </div>
    </div>
</section>

<!-- Vision, Mission, Goal -->
<section class="vision-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">الرؤيا والرسالة</h2>
            <p class="section-subtitle">أسس عمل جمعية حوسبة اللغة العربية منذ التأسيس</p>
        </div>

        <!-- Vision -->
        <div class="vision-card">
            <h2>رؤية الجمعية</h2>
            <p>
                أن يكون المحتوى العربي الرصين على شبكة الإنترنت مرضيًا للمستخدم العربي في مختلف المجالات ولمختلف فئات المجتمع، وتحقيق الاستخدام الفعّال للغة العربية إلكترونيًّا الناتج عن الحوسبة الكفوءة للغة العربية.
            </p>
        </div>

        <!-- Mission -->
        <div class="vision-card">
            <h2>رسالة الجمعية</h2>
            <p>
                توفير الأرضية المناسبة لإثراء المحتوى العربي على شبكة الإنترنت من خلال تجميع جهود أعضاء الهيئات التدريسية في الجامعات والطلبة وقطاع الأعمال في مجالات النشر على الإنترنت والترجمة إلى اللغة العربية.
            </p>
            <p>
                توفير الأدوات المناسبة لحوسبة اللغة العربية وتعميمها للباحثين، وإيجاد الإطارات العلمية المؤسسية الجامعة لجهود الباحثين من الجامعات وقطاع الأعمال في مجال حوسبة اللغة.
            </p>
        </div>

        <!-- Strategic Goal -->
        <div class="vision-card">
            <h2>الهدف الاستراتيجي للجمعية</h2>
            <p>
                المحافظة على اللغة العربية في ظل الثورة المعلوماتية.
            </p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>