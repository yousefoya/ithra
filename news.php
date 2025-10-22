<?php include 'header.php'; ?>

<style>
/* ============== CSS خاص بصفحة الأخبار - متوافق مع التصميم العام ============== */
.hero-news {
    min-height: 50vh;
    display: flex;
    align-items: center;
    position: relative;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--teal) 100%);
    overflow: hidden;
    padding-top: 80px;
    margin-bottom: 4rem;
}
.hero-news .hero-content {
    text-align: center;
    color: var(--white);
    position: relative;
    z-index: 2;
    width: 100%;
}
.hero-news .hero-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    margin-bottom: 1.5rem;
    font-weight: 600;
}
.hero-news .hero-title {
    font-size: 2.8rem;
    font-weight: 800;
    margin-bottom: 1rem;
    line-height: 1.2;
}
.hero-news .hero-description {
    font-size: 1.2rem;
    max-width: 650px;
    margin: 0 auto;
    opacity: 0.95;
    line-height: 1.8;
}
.news-section {
    padding: 3rem 0 5rem;
    background: var(--light-bg);
}
.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2.5rem;
    margin-top: 2.5rem;
}
.news-card {
    background: var(--card-bg);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.35s ease;
    border: 1px solid rgba(26, 86, 50, 0.1);
}
.news-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
}
.news-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
}
.news-card-content {
    padding: 1.75rem;
}
.news-date {
    display: inline-block;
    background: rgba(26, 86, 50, 0.1);
    color: var(--primary);
    padding: 0.35rem 0.85rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 1rem;
}
.news-card h3 {
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 1rem;
    line-height: 1.4;
}
[data-theme="dark"] .news-card h3 {
    color: var(--white);
}
.news-card p {
    color: var(--light-text);
    line-height: 1.75;
    margin-bottom: 1.25rem;
    font-size: 1.02rem;
}
.news-read-more {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    transition: gap 0.3s ease;
}
.news-read-more:hover {
    gap: 0.75rem;
}
[data-theme="dark"] .news-read-more {
    color: var(--accent);
}
.hero-news .container{
    margin-top:30px;
}
/* ============== التصميم المتجاوب ============== */
@media (max-width: 768px) {
    .hero-news .hero-title {
        font-size: 2.2rem;
    }
    .news-card h3 {
        font-size: 1.3rem;
    }
}
@media (max-width: 480px) {
    .hero-news .hero-title {
        font-size: 1.9rem;
    }
    .news-grid {
        gap: 1.8rem;
    }
    .news-card img {
        height: 160px;
    }
}
</style>

<!-- Hero مخصص للأخبار -->
<section class="hero-news">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <span>📰 أخبار الجمعية</span>
            </div>
            <h1 class="hero-title">
                <span class="title-line">آخر أخبارنا وأنشطتنا</span>
                <span class="title-line accent">من قلب الجمعية</span>
            </h1>
            <p class="hero-description">
                تابع أحدث التحديثات، الفعاليات، والمشاركات الإعلامية لجمعية حوسبة اللغة العربية.
            </p>
        </div>
    </div>
</section>

<!-- الأخبار -->
<section class="news-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">أحدث الأخبار</h2>
            <p class="section-subtitle">تابع أنشطتنا ومشاركاتنا الإعلامية</p>
        </div>
        <div class="news-grid">
            <div class="news-card">
                <img src="./img/ce11944b98d0742eead2b016a253afd2_L.jpg" alt="صورة الخبر">
                <div class="news-card-content">
                    <span class="news-date">23 أغسطس 2019</span>
                    <h3>ورشة عمل لطلبة اللغة الانجليزية</h3>
                    <p>
                        في سياق مشاركة الجامعة في إثراء المحتوى العربي على شبكة الإنترنت، من خلال المشاركة في برنامج ويكيبيديا للتعليم في نسخته الثانية في الأردن.    
                    </p>
                    <a href="article.php?id=1" class="news-read-more">
                        اقرأ المزيد
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="news-card">
                <img src="./img/4.jpg" alt="صورة الخبر">
                <div class="news-card-content">
                    <span class="news-date">23 أغسطس 2019</span>
                    <h3>ورشة عمل تدريبية تنظمها جمعية حوسبة اللغة العربية واثراء المحتوى العربي على شبكة الإنترنت في جامعة الإسراء</h3>
                    <p>
                        انطلاقاً من اهتمام الجامعة وجمعية حوسبة اللغة العربية وإثراء المحتوى العربي على شبكة الإنترنت في إثراء المحتوى العربي على موسوعة الويكيبيديا، 
                    </p>
                    <a href="article.php?id=2" class="news-read-more">
                        اقرأ المزيد
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="news-card">
                <img src="./img/0847d5211daa2cfcfde28d825aa07d5d_L.jpg" alt="صورة الخبر">
                <div class="news-card-content">
                    <span class="news-date">23 أغسطس 2019</span>
                    <h3>نائب رئيس الجامعــة يشارك في افتتاح فعاليات اليوم العلمي لإثراء المحتوى العربي على موسوعة الويكبيديا في مدارس الملك عبد الله الثانــــي للتميز /السلط</h3>
                    <p>
                        في إطار نشـــــاطات جمعية حوسبة اللغة العربية وإثراء المحتوى العربي على شبكة الإنترنت....
                    </p>
                    <a href="article.php?id=3" class="news-read-more">
                        اقرأ المزيد
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="news-card">
                <img src="./img/821ee19c73076a9074fe1f4f0b493d5a_L.jpg" alt="صورة الخبر">
                <div class="news-card-content">
                    <span class="news-date">19 أغسطس 2019</span>
                    <h3>حفل ختــام النسخة الثانية من برنامج ويكيبيديا للتعليــم في الأردن</h3>
                    <p>
                        تحت رعاية الأستاذ الدكتور نعمان الخطيب رئيس الجامعة وبحضور الأستاذ الدكتور أيمن النسور نائب الرئيس ورئيس جمعية حوسبة اللغة العربية وإثراء المحتوى العربي على شبكة الإنترنت...
                    </p>
                    <a href="article.php?id=4" class="news-read-more">
                        اقرأ المزيد
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="news-card">
                <img src="./img/79e08f32fa8a036f84441baab7b7a7ff_L.jpg" alt="صورة الخبر">
                <div class="news-card-content">
                    <span class="news-date">19 أغسطس 2019</span>
                    <h3>تأسيـــــس جمعية علمية تعنى بحوسبة اللغة العربية واثراء المحتوى العربي على شبكة الإنترنت</h3>
                    <p>
                        إنطلاقاً من إهتمام جامعة الإسراء وكلية تكنولوجيا المعلومات بإثراء المحتوى العربي على شبكة الإنترنت وحوسبة اللغة العربية، تم في الجامعة التوقيع على طلب تأسيس جمعية علمية تُعنى بحوسبة اللغة العربية واثراء المحتوى العربي ...
                    </p>
                    <a href="article.php?id=5" class="news-read-more">
                        اقرأ المزيد
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="news-card">
                <img src="./img/7d0d25bfcaa1421c2931a4f0387462aa_L.jpg" alt="صورة الخبر">
                <div class="news-card-content">
                    <span class="news-date">19 أغسطس 2019</span>
                    <h3>احتفال تكريم للمشاركين والفائزين في مسابقة #محرر_ويكي</h3>
                    <p>
                        انعقد احتفال تكريم للمشاركين والفائزين في مسابقة #محرر_ويكي
                    </p>
                    <a href="article.php?id=6" class="news-read-more">
                        اقرأ المزيد
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="news-card">
                <img src="./img/778faba3e3dc8c6c6db24b403da494ae_XL.jpg" alt="صورة الخبر">
                <div class="news-card-content">
                    <span class="news-date">19 أغسطس 2019</span>
                    <h3>ورشة عمل ويكيبديا في كلية تكنولوجيا المعلومات في جامعة الاسراء</h3>
                    <p>
                    </p>
                    <a href="article.php?id=6" class="news-read-more">
                        اقرأ المزيد
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>