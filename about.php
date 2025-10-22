<?php include 'header.php'; ?>

<style>
.about-hero {
    background: linear-gradient(135deg, var(--primary) 0%, var(--teal) 100%);
    color: white;
    padding: 8rem 0;
    margin-bottom: 3rem;
}
.about-section {
    padding: 3rem 0;
    background: var(--light-bg);
}
.about-section:nth-child(even) {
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
}
.committee-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}
.committee-item {
    background: rgba(26, 86, 50, 0.03);
    padding: 0.8rem;
    border-radius: 10px;
}
@media (max-width: 768px) {
    .committee-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Hero -->
<section class="about-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                <span class="title-line">عن الجمعية</span>
                <span class="title-line accent">حوسبة اللغة العربية</span>
            </h1>
        </div>
    </div>
</section>

<!-- النشأة -->
<section class="about-section">
    <div class="container">
        <div class="section-card">
            <h2>🌱 نشأة الجمعية</h2>
            <p>
                تأسست الجمعية في عام 2012 بمبادرة من عدد من أساتذة الجامعات الأردنية، وبعض المهتمين والمتخصصين في مجال حوسبة اللغة العربية وإنتاج المحتوى الخاص باللغة العربية. اتخذت الجمعية من جامعة الإسراء مقراً لها، وتم تسجيلها في سجل الجمعيات في وزارة التنمية الاجتماعية، وتم إلحاقها بوزارة الثقافة التي تشرف على أنشطتها وتتابع أمورها الإدارية والمالية.
            </p>
            <p>
                تتركز أنشطة الجمعية وأعمالها في مجال تدريب الطلبة الجامعيين وطلبة المدارس على المساهمة في إنتاج المحتوى الرقمي العربي لشبكة الإنترنت، وتدعم جهود الأكاديميين وطلبة الدراسات العليا في مجال حوسبة اللغة العربية أيضًا.
            </p>
        </div>
    </div>
</section>

<!-- الهيئة التأسيسية -->
<section class="about-section">
    <div class="container">
        <div class="section-card">
            <h2>👥 الهيئة التأسيسية</h2>
            <div class="committee-grid">
                <div class="committee-item">أ.د. نعمان احمد شحادة الخطيب</div>
                <div class="committee-item">م. ماهر فتحي عبد الرزاق الغلاييني</div>
                <div class="committee-item">د. وجيه حمد عبد الرحمن محمود</div>
                <div class="committee-item">أ. مأمون صبحي عبد الرحيم حطاب</div>
                <div class="committee-item">أ.د. رياض فرحان محمد الشلبي</div>
                <div class="committee-item">أ.د. غسان غازي قويدر كنعان</div>
                <div class="committee-item">د. هايل حسين علي خفاجة</div>
                <div class="committee-item">أ.د. أيمن جميل عبد الله النسور</div>
                <div class="committee-item">د. محمد علي هاشم سلطي الجنيني</div>
                <div class="committee-item">د. عايش منور هويشل الحروب</div>
                <div class="committee-item">د. نضال عبد الرحمن محمد يوسف</div>
            </div>
        </div>
    </div>
</section>

<!-- الهيئة الإدارية -->
<section class="about-section">
    <div class="container">
        <div class="section-card">
            <h2>🏛️ الهيئة الإدارية الحالية</h2>
            <ul style="line-height: 1.8; color: var(--light-text);">
                <li><strong>د. نضال عبد الرحمن محمد يوسف</strong> — رئيس الهيئة الإدارية</li>
                <li><strong>السيد مامون صبحي عبد الرحيم الحطاب</strong> — نائب الرئيس</li>
                <li><strong>السيد عبد القادر يونس العوضات</strong> — أمين السر</li>
                <li><strong>د. ماهر عبد المنعم عبد القادر ابوحامدة</strong> — أمين الصندوق</li>
                <li><strong>د. محمود طلب حسن عبدالدين</strong> — عضو هيئة إدارية</li>
                <li><strong>د. فهمي يونس عبدالكريم البلاونة</strong> — عضو هيئة إدارية</li>
                <li><strong>أ.د. أيمن جميل عبدالله النسور</strong> — عضو هيئة إدارية</li>
                <li><strong>د. عايش منور هويشل الحروب</strong> — عضو هيئة إدارية</li>
                <li><strong>د. محمد علي هاشم سلطي الجنيني</strong> — عضو هيئة إدارية</li>
            </ul>
        </div>
    </div>
</section>

<!-- التحديات -->
<section class="about-section">
    <div class="container">
        <div class="section-card">
            <h2>⚠️ التحديات التي تواجه الجمعية</h2>
            <ul style="line-height: 1.8; color: var(--light-text);">
                <li>نقص المدربين في مجال التدريب الفني حول طرق إضافة المحتوى الرقمي للمشاركين في البرامج.</li>
                <li>عدم سهولة الحصول على التمويل المناسب لدعم مشروعات الجمعية.</li>
                <li>نقص الوعي حول أهمية المحتوى الرقمي العربي.</li>
            </ul>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>