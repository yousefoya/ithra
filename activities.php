<?php include 'header.php'; ?>

<!-- تضمين CSS داخلي خاص بصفحة الأنشطة فقط -->
<style>
/* ============== CSS خاص بصفحة الأنشطة - متوافق مع التصميم العام ============== */

.hero-activities {
    min-height: 50vh;
    display: flex;
    align-items: center;
    position: relative;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--teal) 100%);
    overflow: hidden;
    padding-top: 80px;
    margin-bottom: 4rem;
}

.hero-activities .hero-content {
    text-align: center;
    color: var(--white);
    position: relative;
    z-index: 2;
    width: 100%;
}

.hero-activities .hero-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    margin-bottom: 1.5rem;
    font-weight: 600;
}

.hero-activities .hero-title {
    font-size: 2.8rem;
    font-weight: 800;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.hero-activities .hero-description {
    font-size: 1.2rem;
    max-width: 650px;
    margin: 0 auto;
    opacity: 0.95;
    line-height: 1.8;
}

.activities-section {
    padding: 3rem 0 5rem;
    background: var(--light-bg);
}

.activities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2.5rem;
    margin-top: 2.5rem;
}

.activity-card {
    background: var(--card-bg);
    border-radius: 20px;
    padding: 2.25rem;
    box-shadow: var(--shadow);
    transition: all 0.35s ease;
    border: 1px solid rgba(26, 86, 50, 0.1);
    position: relative;
    overflow: hidden;
}

.activity-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
}

.activity-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
    height: 6px;
    background: linear-gradient(90deg, var(--accent), var(--primary));
}

.activity-icon {
    font-size: 2.4rem;
    display: block;
    text-align: center;
    margin-bottom: 1.25rem;
    line-height: 1;
}

.activity-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 1rem;
    text-align: center;
    line-height: 1.4;
}

[data-theme="dark"] .activity-card h3 {
    color: var(--white);
}

.activity-card p {
    color: var(--light-text);
    line-height: 1.75;
    margin-bottom: 1.25rem;
    font-size: 1.02rem;
    text-align: right;
}

.activity-meta {
    display: block;
    font-size: 0.95rem;
    color: var(--teal);
    text-align: center;
    margin-bottom: 1.25rem;
    font-weight: 600;
}

.activity-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    justify-content: center;
    margin-top: 1.2rem;
    padding-top: 1.2rem;
    border-top: 1px dashed rgba(26, 86, 50, 0.15);
}

.activity-highlights span {
    background: rgba(26, 86, 50, 0.06);
    color: var(--primary);
    padding: 0.35rem 0.85rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

[data-theme="dark"] .activity-highlights span {
    background: rgba(251, 191, 36, 0.15);
    color: var(--accent);
}

/* ============== التصميم المتجاوب ============== */
@media (max-width: 768px) {
    .hero-activities .hero-title {
        font-size: 2.2rem;
    }
    .hero-activities .hero-description {
        font-size: 1.1rem;
        padding: 0 1rem;
    }
    .activity-card {
        padding: 1.8rem;
    }
    .activity-card h3 {
        font-size: 1.35rem;
    }
    .activity-highlights {
        flex-direction: column;
        align-items: center;
    }
}

@media (max-width: 480px) {
    .hero-activities .hero-title {
        font-size: 1.9rem;
    }
    .activities-grid {
        gap: 1.8rem;
    }
}
</style>

<!-- Hero مخصص للأنشطة -->
<section class="hero-activities">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <span>🗓️ أنشطة ومبادرات</span>
            </div>
            <h1 class="hero-title">
                <span class="title-line">أنشطة الجمعية</span>
                <span class="title-line accent">لإثراء المحتوى العربي</span>
            </h1>
            <p class="hero-description">
                مبادرات تدريبية، مؤتمرات علمية، ومسابقات لتمكين الطلاب والباحثين من صناعة محتوى عربي رقمي عالي الجودة.
            </p>
        </div>
    </div>
</section>

<!-- الأنشطة -->
<section class="activities-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">أبرز أنشطتنا</h2>
            <p class="section-subtitle">مبادرات أثرت في مئات الطلاب والباحثين منذ 2013</p>
        </div>

        <div class="activities-grid">
            <!-- 1. ويكيبيديا للتعليم -->
            <div class="activity-card">
                <div class="activity-icon">📚</div>
                <h3>برنامج ويكيبيديا للتعليم</h3>
                <span class="activity-meta">منذ 2013 • بالتعاون مع ويكيبيديا</span>
                <p>
                    أطلقت الجمعية برنامج ويكيبيديا للتعليم في الأردن بالتعاون مع موسوعة ويكيبيديا عام 2013، بهدف تعليم الطلبة الكتابة على الموسوعة بإشراف أساتذتهم. نُفّذت 6 نسخ شارك فيها طلاب من جامعات ومدارس أردنية، وأُضيفت مئات المقالات المحكَّمة إلى ويكيبيديا العربية.
                </p>
                <div class="activity-highlights">
                    <span>6 نسخ</span>
                    <span>10+ مؤسسة</span>
                    <span>500+ مقالة</span>
                </div>
            </div>

            <!-- 2. ورش إثراء المحتوى -->
            <div class="activity-card">
                <div class="activity-icon">✍️</div>
                <h3>ورش إثراء المحتوى العربي</h3>
                <span class="activity-meta">للمدارس والجامعات والمعلمين</span>
                <p>
                    نظمت الجمعية ورش عمل حول أسس الكتابة العلمية على الإنترنت، استخدام المراجع وتوثيقها، ونشر المحتوى الرقمي. نُفّذت بالتعاون مع جامعات أردنية، واستفاد منها المئات من الطلاب والمعلمين.
                </p>
                <div class="activity-highlights">
                    <span>20+ ورشة</span>
                    <span>طلاب ومعلمون</span>
                    <span>محتوى دقيق</span>
                </div>
            </div>

            <!-- 3. مسابقة محرر ويكي -->
            <div class="activity-card">
                <div class="activity-icon">🏆</div>
                <h3>مسابقة محرر ويكي</h3>
                <span class="activity-meta">بالتعاون مع الشركة المتحدة</span>
                <p>
                    مسابقة وطنية شارك فيها قرابة 80 طالبًا وطالبة من الجامعات والمدارس، حيث أضافوا أكثر من 100 مقالة باللغة العربية، وتم تكريم الفائزين في حفل خاص بالتعاون مع الشركة المتحدة للإنتاج التعليمي – فرع الأردن.
                </p>
                <div class="activity-highlights">
                    <span>80 مشاركًا</span>
                    <span>100+ مقالة</span>
                    <span>تكريم رسمي</span>
                </div>
            </div>

            <!-- 4. مؤتمر إثراء المحتوى -->
            <div class="activity-card">
                <div class="activity-icon">🔬</div>
                <h3>مؤتمر إثراء المحتوى العربي</h3>
                <span class="activity-meta">ISSN: 2663-9548</span>
                <p>
                    مؤتمر علمي محكم أقامته الجمعية بالتعاون مع جامعة عمان العربية تحت عنوان "المحتوى الرقمي العربي وآليات إثرائه". شارك فيه 25 بحثًا من باحثين من عدة دول، وسُجّل برقم دولي (ISSN).
                </p>
                <div class="activity-highlights">
                    <span>25 بحثًا</span>
                    <span>مشاركات دولية</span>
                    <span>محكّم علميًا</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>