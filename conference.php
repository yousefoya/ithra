<?php include 'header.php'; ?>

<style>
/* CSS داخلي خاص بالمؤتمر — متوافق مع التصميم العام */
.conference-hero {
    background: linear-gradient(135deg, var(--primary) 0%, var(--teal) 100%);
    color: white;
    padding: 8rem 0 4rem;
    margin-bottom: 3rem;
    position: relative;
    overflow: hidden;
    scroll-margin-top: 100px;
}

.conference-hero::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: var(--accent);
    border-radius: 50%;
    opacity: 0.1;
}

.conference-info {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 2;
}

.conference-info h1 {
    font-size: 2.4rem;
    font-weight: 800;
    margin-bottom: 1.2rem;
    line-height: 1.3;
}

.conference-meta {
    display: flex;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
    margin-top: 1.5rem;
    font-size: 1.1rem;
}

.conference-section {
    padding: 3rem 0;
    background: var(--light-bg);
}

.conference-section:nth-child(even) {
    background: var(--card-bg);
}

.section-card {
    background: var(--card-bg);
    border-radius: 20px;
    padding: 2.25rem;
    box-shadow: var(--shadow);
    border: 1px solid rgba(26, 86, 50, 0.1);
}

.section-card h2 {
    color: var(--primary);
    margin-bottom: 1.5rem;
    font-size: 1.8rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

[data-theme="dark"] .section-card h2 {
    color: var(--white);
}

.section-card ul {
    padding-right: 1.5rem;
    color: var(--light-text);
    line-height: 1.8;
}

.section-card li {
    margin-bottom: 0.6rem;
}

.committee-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.2rem;
    margin-top: 1.5rem;
}

.committee-item {
    background: rgba(26, 86, 50, 0.03);
    padding: 1rem;
    border-radius: 12px;
    font-size: 0.95rem;
}

.committee-title {
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 0.5rem;
    display: block;
}

.partners-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.contact-info {
    text-align: center;
    margin-top: 1.5rem;
    color: var(--light-text);
}

.contact-info a {
    color: var(--teal);
    text-decoration: none;
}

.contact-info a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .conference-hero {
        padding: 3rem 0;
    }
    .conference-info h1 {
        font-size: 2rem;
    }
    .conference-meta {
        gap: 1rem;
        font-size: 1rem;
    }
    .committee-grid {
        grid-template-columns: 1fr;
    }
}
/* زر "اقرأ المزيد" */
.committee-details {
    margin-top: 1.2rem;
}

.read-more-btn {
    display: inline-block;
    background: var(--primary);
    color: white;
    padding: 0.5rem 1.2rem;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    list-style: none;
    margin-top: 1rem;
    user-select: none;
}

.read-more-btn:hover {
    background: var(--primary-dark);
}

/* إخفاء السهم الافتراضي في بعض المتصفحات */
.committee-details > summary {
    outline: none;
}

/* دعم الوضع الليلي */
[data-theme="dark"] .read-more-btn {
    background: var(--accent);
    color: var(--primary-dark);
}

[data-theme="dark"] .read-more-btn:hover {
    background: var(--accent-dark);
}

/* تأكد من أن الأعضاء الإضافيين يظهرون بشكل جميل */
.extra-members {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px dashed rgba(26, 86, 50, 0.15);
}
/* === شريط التنقل الداخلي === */
.internal-nav {
    background: var(--card-bg);
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    position: sticky;
    top: 80px; /* لتجنب التداخل مع الهيدر الثابت */
    z-index: 900;
    margin-bottom: 2rem;
    border-radius: 0 0 12px 12px;
}

.nav-links-internal {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    padding: 1rem 0;
    justify-content: center;
}

.nav-link-internal {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--light-text);
    transition: all 0.2s ease;
    white-space: nowrap;
}

.nav-link-internal:hover,
.nav-link-internal.active {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
}

/* دعم الوضع الليلي */
[data-theme="dark"] .internal-nav {
    background: var(--dark-card);
    box-shadow: 0 2px 15px rgba(0,0,0,0.3);
}

/* Responsive: على الجوال، نجعلها عمودية أو منسدلة */
@media (max-width: 768px) {
    .internal-nav {
        top: 70px;
    }
    .nav-links-internal {
        gap: 0.3rem;
        padding: 0.8rem 0;
    }
    .nav-link-internal {
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
    }
}
/* قائمة الجوال */
.mobile-nav-menu {
    display: none;
    margin: 1.5rem auto 2rem;
}

@media (max-width: 768px) {
    .mobile-nav-menu {
        display: block;
    }

    /* إخفاء الشريط الثابت على الجوال */
    .internal-nav {
        display: none;
    }
}
</style>

<!-- Hero -->
<section class="conference-hero">
    <div class="container">
        <div class="conference-info">
            <h1>مؤتمر المحتوى الرقمي العربي وآليات إثرائه</h1>
            <p>منتدى علمي دولي محكم يجمع الباحثين والمتخصصين في مجال المحتوى الرقمي العربي وحوسبة اللغة العربية</p>
            <div class="conference-meta">
                <div>🗓️ 2–4 نيسان 2019</div>
                <div>📍 عمان – الأردن</div>
                <div>🔖 ISSN: 2253-0835</div>
            </div>
        </div>
    </div>
</section>
<!-- قائمة الجوال (تظهر فقط على الشاشات الصغيرة) -->
<div class="mobile-nav-menu" id="mobileNavMenu">
    <select onchange="window.location.href=this.value" style="width: 90%; max-width: 400px; padding: 0.75rem; border-radius: 8px; font-size: 0.95rem; direction: rtl; margin: 0 auto; display: block;">
        <option value="#about-conference">عن المؤتمر</option>
        <option value="#objectives">أهداف المؤتمر</option>
        <option value="#themes">محاور المؤتمر</option>
        <option value="#committees">إدارة المؤتمر</option>
        <option value="#materials">مواد المؤتمر</option>
        <option value="#participation">المشاركة</option>
        <option value="#dates">مواعيد مهمة</option>
        <option value="#partners">الجهات والشركاء</option>
        <option value="#contact">الاتصال</option>
    </select>
</div>
<!-- شريط التنقل الداخلي -->
<nav class="internal-nav" id="internalNav">
    <div class="container">
        <div class="nav-links-internal">
            <a href="#about-conference" class="nav-link-internal">عن المؤتمر</a>
            <a href="#objectives" class="nav-link-internal">أهداف المؤتمر</a>
            <a href="#themes" class="nav-link-internal">محاور المؤتمر</a>
            <a href="#committees" class="nav-link-internal">إدارة المؤتمر</a>
            <a href="#materials" class="nav-link-internal">مواد المؤتمر</a>
            <a href="#participation" class="nav-link-internal">شروط المشاركةورسوم</a>
            <a href="#dates" class="nav-link-internal">مواعيد مهمة</a>
            <a href="#partners" class="nav-link-internal">الجهات والشركاء</a>
        </div>
    </div>
</nav>
<!-- عن المؤتمر -->
<section class="conference-section" id="about-conference">
    <div class="container">
        <div class="section-card">
            <h2>ℹ️ عن المؤتمر</h2>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--light-text);">
                مؤتمر المحتوى الرقمي العربي وآليات إثرائه هو منتدى يجمع الباحثين والمتخصصين والعاملين في مجال المحتوى الرقمي العربي، وحوسبة اللغة العربية، وذلك لتقديم وعرض أحدث الأبحاث والأفكار والتطورات والتطبيقات في مجالات المحتوى الرقمي العربي وحوسبة اللغة العربية.
            </p>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--light-text); margin-top: 1rem;">
                سيشمل المؤتمر عرضًا للأوراق العلمية المشاركة، ومحاضرات تتعلق بمواضيع المؤتمر، وسيتم تنظيم ورش عمل حول الاتجاهات الجديدة المتعلقة بالمحتوى الرقمي ومعالجة اللغات الطبيعية.
            </p>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--light-text); margin-top: 1rem;">
                ويعقد هذا المؤتمر بتنظيم من جمعية حوسبة اللغة العربية بالتعاون مع مخبر التنمية البشرية والاقتصادية - جامعة البليدة في الجزائر، ومركز السناسل للبحث وتطوير الموارد البشرية، وبشراكة تقنية مع هوّز للإنتاج التعليمي، وشراكة نشر رقمي مع المكتبة الرقمية أسك زاد، بالإضافة إلى شراكة إستراتيجية مع جمعية شباب الأردن، وعدد من المؤسسات العربية والدولية.
            </p>
        </div>
    </div>
</section>
<!-- الأهداف -->
<section class="conference-section" id="objectives">
    <div class="container">
        <div class="section-card">
            <h2>🎯 أهداف المؤتمر</h2>
            <ul>
                <li>تأكيد أهمية المحتوى العربي الرقمي.</li>
                <li>تسليط الضوء على دور تطبيقات الأجهزة الذكية في إثراء المحتوى العربي الرقمي.</li>
                <li>زيادة وعي الأكاديميين وطلبة الجامعات بطرق إثراء المحتوى العربي الرقمي.</li>
                <li>تبادل الخبرات العملية بين المؤسسات والأفراد العاملين في مجال إنتاج المحتوى الرقمي.</li>
                <li>إبراز النماذج والتجارب الناجحة في مجال المحتوى العربي الرقمي.</li>
                <li>تعزيز دور البحث العلمي في إثراء المحتوى الرقمي العربي.</li>
                <li>إظهار أهمية حوسبة اللغة العربية لإثراء المحتوى الرقمي العربي.</li>
            </ul>
        </div>
    </div>
</section>

<!-- المحاور -->
<section class="conference-section" id="themes">
    <div class="container">
        <div class="section-card">
            <h2>📚 محاور المؤتمر</h2>
            <ul>
                <li>تطبيقات الأجهزة الذكية في إثراء المحتوى العربي الرقمي في المجالات الإنسانية والعلمية.</li>
                <li>شبكات التواصل الاجتماعي ودورها في إثراء المحتوى العربي على شبكة الإنترنت.</li>
                <li>دور المحتوى الرقمي في عالم الأعمال والتسويق والعلوم.</li>
                <li>بناء معايير لتصنيف المحتوى العربي الرقمي.</li>
                <li>جودة المحتوى العربي الرقمي.</li>
                <li>التشريعات والقوانين المتعلقة بالمحتوى الرقمي.</li>
                <li>لغة المحتوى الرقمي العربي بين الفصيح والعامية.</li>
                <li>المحتوى الإعلامي وأثره في إثراء المحتوى الرقمي العربي.</li>
                <li>دور إنترنت الأشياء والبيانات الضخمة في إثراء المحتوى العربي الرقمي.</li>
                <li>التطبيقات الخاصة بالترجمة والترجمة الآلية واستخداماتها في إثراء المحتوى العربي.</li>
                <li>حوسبة اللغة العربية.</li>
            </ul>
        </div>
    </div>
</section>

<!-- لجان المؤتمر -->
<section class="conference-section" id="committees">
    <div class="container">
        <div class="section-card">
            <h2>👥 إدارة المؤتمر ولجانه</h2>
            
            <!-- رئاسة المؤتمر -->
            <div style="margin-bottom: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 0.8rem;">رئيس المؤتمر</h3>
                <div class="committee-item">أ.د. خالد الكعابنة</div>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 0.8rem;">مدير المؤتمر</h3>
                <div class="committee-item">د. نضال يوسف</div>
            </div>

            <!-- اللجنة التحضيرية -->
            <div style="margin-bottom: 2.5rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">اللجنة التحضيرية</h3>
                <div class="committee-grid">
                    <div class="committee-item">د. خالد القواسمي — الأردن</div>
                    <div class="committee-item">د. فهمي البلاونة — الأردن</div>
                    <div class="committee-item">د. منى الفايز — الأردن</div>
                    <div class="committee-item">د. عبد الله بن جحلان — السعودية</div>
                    <div class="committee-item">د. محمد رسمي — الأردن</div>
                    <div class="committee-item">د. ماهر أبو حامدة — الأردن</div>
                </div>

                <details class="committee-details">
                    <summary class="read-more-btn">اقرأ المزيد</summary>
                    <div class="committee-grid extra-members">
                        <div class="committee-item">د. محمود طلب تايون</div>
                        <div class="committee-item">الأستاذة بشرى الوشواني — المغرب</div>
                        <div class="committee-item">السيد مأمون الحطاب — الأردن</div>
                        <div class="committee-item">السيدة ميساء الخضير — الأردن</div>
                        <div class="committee-item">السيد عبد القادر العوضات — الأردن</div>
                        <div class="committee-item">السيد خالد عبابنة — الأردن</div>
                    </div>
                </details>
            </div>

            <!-- اللجنة العلمية -->
            <div>
                <h3 style="color: var(--primary); margin-bottom: 1rem;">اللجنة العلمية</h3>
                <div class="committee-grid">
                    <div class="committee-item">أ.د. جاندمير دوغان — تركيا</div>
                    <div class="committee-item">أ.د. غسان الشاطر — سلطنة عمان</div>
                    <div class="committee-item">أ.د. محمد الفيومي — الأردن</div>
                    <div class="committee-item">أ.د. عرفات عوجان — الأردن</div>
                    <div class="committee-item">أ.د. يعرب الدوري — ماليزيا</div>
                    <div class="committee-item">أ.د. كمال زريق — الجزائر</div>
                </div>

                <details class="committee-details">
                    <summary class="read-more-btn">اقرأ المزيد</summary>
                    <div class="committee-grid extra-members">
                        <div class="committee-item">أ.د. خالد الخطيب — الأردن</div>
                        <div class="committee-item">أ.د. أيمن النسور — السعودية</div>
                        <div class="committee-item">أ.د. حسنين البرهمتوشي — السعودية</div>
                        <div class="committee-item">أ.د. محمد عبد الله عطير — الأردن</div>
                        <div class="committee-item">أ.د. رحاب مصطفى دويري — الأردن</div>
                        <div class="committee-item">أ.د. مهند مبيضين — الأردن</div>
                        <div class="committee-item">د. محمد عثمان نصار — الأردن</div>
                        <div class="committee-item">د. أكرم محمد المشايخي — العراق</div>
                        <div class="committee-item">د. بسام الشرجبي — اليمن</div>
                        <div class="committee-item">د. جبريل أنور — مصر</div>
                        <div class="committee-item">د. سالم الطنيجي — الإمارات</div>
                        <div class="committee-item">د. عبد الوهاب باشا — الجزائر</div>
                        <div class="committee-item">د. سارة ظاهر — لبنان</div>
                        <div class="committee-item">د. وجيه عبد الرحمن — الأردن</div>
                        <div class="committee-item">د. محمد علي الجنيني — الأردن</div>
                        <div class="committee-item">د. عبد الرحمن الطلحي — السعودية</div>
                        <div class="committee-item">د. صائب كامل اللالا — السعودية</div>
                        <div class="committee-item">د. عاطف أبو حميد — الأردن</div>
                        <div class="committee-item">د. نوال وسار — الجزائر</div>
                        <div class="committee-item">د. نائلة الماضي — الأردن</div>
                        <div class="committee-item">د. سارة تدمري — الأردن</div>
                        <div class="committee-item">د. أكرم الكوز — الأردن</div>
                        <div class="committee-item">د. عايش الحروب — الأردن</div>
                        <div class="committee-item">د. محمد ناجي الكعبي — سلطنة عمان</div>
                        <div class="committee-item">د. بيان عارف أبو شاور — الأردن</div>
                        <div class="committee-item">د. مصطفى صادق الخطيب — فلسطين</div>
                        <div class="committee-item">د. رضا مواضية — الأردن</div>
                        <div class="committee-item">د. أشرف عودة — الأردن</div>
                        <div class="committee-item">د. هايل خفاجة — الأردن</div>
                        <div class="committee-item">د. حاتم بن عزوز — الجزائر</div>
                        <div class="committee-item">د. سفيان بدراوي — الجزائر</div>
                        <div class="committee-item">د. الهادي بووشمة — الجزائر</div>
                        <div class="committee-item">د. فارس لونيس — الجزائر</div>
                        <div class="committee-item">د. الطاهر بصيص — الجزائر</div>
                        <div class="committee-item">د. شبري محمد — الجزائر</div>
                        <div class="committee-item">د. بوعزة فلة سهيلة — الجزائر</div>
                        <div class="committee-item">د. كمال بوطورة — الجزائر</div>
                        <div class="committee-item">د. شريفة كلاع — الجزائر</div>
                        <div class="committee-item">د. عماد شارف — الجزائر</div>
                        <div class="committee-item">د. شتوح فاطمة — الجزائر</div>
                        <div class="committee-item">د. بلخيري سليمة — الجزائر</div>
                        <div class="committee-item">د. زروقي توفيق — الجزائر</div>
                        <div class="committee-item">د. حداد صونية — الجزائر</div>
                    </div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="conference-section" id="materials">
    <div class="container">
        <div class="section-card">
            <h2>📄 مواد المؤتمر</h2>
            <ul>
                <li>أوراق بحثية علمية</li>
                <li>محاضرات وورش عمل</li>
                <li>تطبيقات حاسوبية</li>
                <li>مبادرات عملية ومشروعات مستقبلية</li>
                <li>حلقات نقاشية بين مطوري المحتوى العربي الرقمي</li>
            </ul>
        </div>
    </div>
</section>

<!-- شروط ورسوم المشاركة -->
<section class="conference-section" id="participation">
    <div class="container">
        <div class="section-card">
            <h2>📋 شروط ورسوم المشاركة</h2>

            <!-- شروط المشاركة بورقة بحثية -->
            <h3 style="color: var(--primary); margin: 1.5rem 0 1rem;">شروط المشاركة بورقة بحثية</h3>
            <ul>
                <li>أن يتصل البحث بأحد محاور المؤتمر.</li>
                <li>أن تتوافر في البحث مواصفات البحث العلمي ومعاييره المتعارف عليها في البحوث الأكاديمية.</li>
                <li>أن يكون البحث أصيلًا لم يسبق نشره أو تقديمه في مؤتمرات أو فعاليات سابقة.</li>
                <li>ألا يزيد عن 5000 كلمة بما فيها الهوامش والمراجع.</li>
                <li>أن يكتب البحث بخط (Traditional Arabic) مقاس 14، وأن تكون الهوامش والإحالات بالخط نفسه مقاس 12.</li>
            </ul>

            <!-- شروط المشاركة بالتطبيقات -->
            <h3 style="color: var(--primary); margin: 1.5rem 0 1rem;">شروط المشاركة بالتطبيقات</h3>
            <ul>
                <li>أن يكون التطبيق مختصًا بأحد محاور المؤتمر ويخدم أهدافه.</li>
                <li>أن يحمل فكرة مبتكرة في أحد محاور المؤتمر.</li>
                <li>أن يكون التطبيق عمليًا وسهل الاستخدام.</li>
                <li>أن يتقدم المشارك بورقة تعريفية بالتطبيق تتضمن الوصف والأهداف والإجراءات وآليات التطبيق حسب النموذج الخاص بذلك.</li>
            </ul>

            <!-- رسوم المشاركة -->
            <h3 style="color: var(--primary); margin: 1.5rem 0 1rem;">رسوم المشاركة</h3>
            <ul>
                <li>رسوم المشاركة بورقة بحثية: <strong>200 دولار</strong> (تشمل الحضور، حقيبة المؤتمر، الاستراحة والغداء).</li>
                <li>رسوم الحضور والنقاش: <strong>150 دولار</strong> (تشمل الحضور، حقيبة المؤتمر، الاستراحة والغداء).</li>
                <li>المشاركة عبر <strong>Webinar</strong>: <strong>150 دولار</strong> (جلسة واحدة عبر منصة هوّز).</li>
                <li><strong>خصم 50%</strong> لطلبة الدراسات العليا.</li>
                <li><strong>خصم 50%</strong> لأعضاء الجمعية.</li>
            </ul>

            <!-- القواعد العامة (مخفية) -->
            <details class="committee-details">
                <summary class="read-more-btn">عرض القواعد العامة</summary>
                <div style="margin-top: 1.2rem; padding-top: 1.2rem; border-top: 1px dashed rgba(26, 86, 50, 0.15);">
                    <h4 style="color: var(--primary); margin-bottom: 0.8rem;">القواعد العامة</h4>
                    <ul>
                        <li>لغة المؤتمر: اللغة العربية.</li>
                        <li>تُحكَّم الملخصات والبحوث والتطبيقات والمبادرات والمشروعات لجنةٌ علمية.</li>
                        <li>قبول الملخص لا يعني قبول المشاركة في المؤتمر.</li>
                        <li>لللجنة العلمية للمؤتمر الحق في الاعتذار عن عدم قبول أي بحث من دون إبداء الأسباب.</li>
                        <li>لا تُرسل الدعوات إلا بعد القبول النهائي للبحوث والتطبيقات والورشات.</li>
                        <li>تنشر الأبحاث المحكمة والمعتمدة في كتاب المؤتمر بعد تحريرها حسب مواصفات النشر المعتمدة، كما سيتم النشر رقميًّا عبر المكتبة الرقمية آسك زاد.</li>
                    </ul>
                </div>
            </details>
        </div>
    </div>
</section>

<section class="conference-section" id="dates">
    <div class="container">
        <div class="section-card">
            <h2>📅 مواعيد مهمة</h2>
            <ul>
                <li><strong>1 كانون ثاني 2019:</strong> آخر موعد لقبول الملخصات</li>
                <li><strong>15 كانون ثاني 2019:</strong> آخر موعد لتسلم البحوث كاملة</li>
                <li><strong>1 آذار 2019:</strong> الرد على البحوث المقبولة</li>
                <li><strong>2–4 نيسان 2019:</strong> موعد المؤتمر</li>
            </ul>
        </div>
    </div>
</section>

<section class="conference-section" id="partners">
    <div class="container">
        <div class="section-card">
            <h2>🤝 الجهات المنظمة والشركاء</h2>
            
            <h3 style="margin: 1.2rem 0 0.8rem; color: var(--primary);">الجهات المنظمة</h3>
            <ul>
                <li>جمعية حوسبة اللغة العربية وإثراء المحتوى العربي على شبكة الإنترنت</li>
                <li>مخبر التنمية البشرية والاقتصادية، جامعة البليدة - الجزائر</li>
                <li>مركز السناسل للبحث وتطوير الموارد البشرية</li>
            </ul>

            <h3 style="margin: 1.2rem 0 0.8rem; color: var(--primary);">الشركاء</h3>
            <div class="partners-grid">
                <div>هوّز للإنتاج التعليمي</div>
                <div>المكتبة الرقمية العربية أسك زاد</div>
                <div>جمعية شباب الأردن</div>
                <div>جمعية جودة البرمجيات</div>
                <div>مؤسسات عربية ودولية</div>
            </div>
        </div>
    </div>
</section>

<section class="conference-section" id="contact">
    <div class="container">
        <div class="section-card">
            <h2>📧 معلومات الاتصال</h2>
            <div class="contact-info">
                <p>البريد الإلكتروني: <a href="mailto:acem@ithra.org">acem@ithra.org</a></p>
                <p>هاتف: <a href="tel:+962787208730">+962 7 8720 8730</a></p>
                <p>للمشاركة عبر Webinar: أرسل بريدًا إلى <a href="mailto:acem@ithra.org">acem@ithra.org</a></p>
            </div>
        </div>
    </div>
</section>
<script>
// تمييز القسم النشط في شريط التنقل الداخلي
document.addEventListener('DOMContentLoaded', function () {
    const sections = document.querySelectorAll('.conference-section');
    const navLinks = document.querySelectorAll('.nav-link-internal');

    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 150;
            const sectionHeight = section.clientHeight;
            if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').substring(1) === current) {
                link.classList.add('active');
            }
        });
    });
});
</script>
<?php include 'footer.php'; ?>