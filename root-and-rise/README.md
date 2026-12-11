# ROOT & RISE — جذور قوية، مستقبل أجمل

موقع عربي (RTL) للأمهات: إرشاد حسب عمر الطفل والموقف، مكتبة مقالات وفيديوهات، متابعة التطعيمات والنمو، تقرير طبي تُعدّه الأم وتطبعه، وقسم «صحتك» للأم (الحمل وبعد الولادة).
التقنيات: HTML + CSS + JavaScript بسيط + **PHP (PDO) + MySQL**. بدون أي مكتبات أو frameworks.

## التشغيل على XAMPP
1. ضعي الفولدر `root-and-rise` داخل `C:\xampp\htdocs\`.
2. من XAMPP Control Panel شغّلي **Apache** و **MySQL**.
3. افتحي `http://localhost/phpmyadmin` ← تبويب **Import** ← استوردي بالترتيب:
   1. `database/schema.sql` (ينشئ قاعدة `root_and_rise` وجداولها)
   2. `database/seed.sql` (التطعيمات والمقالات والفيديوهات والإرشاد ومحتوى قسم الأم)
4. افتحي `http://localhost/root-and-rise/index.php` وأنشئي حسابًا.
5. إعدادات الاتصال في `config/config.php` (الافتراضي: user `root` بدون كلمة مرور).

لو ظهرت رسالة «تعذّر الاتصال بقاعدة البيانات» فالمشكلة غالبًا MySQL غير شغّال أو الملفان لم يُستوردا.

## هيكل المشروع
```
index.php              صفحة الزائر
config/config.php      إعدادات قاعدة البيانات
database/              schema.sql (الجداول) و seed.sql (المحتوى)
includes/
  bootstrap.php        أول سطر في كل صفحة: session + حماية الصفحة ($access)
  helpers.php          e() والتواريخ والأعمار وأدوات النماذج
  db.php, auth.php     اتصال PDO، الـ session، حماية CSRF
  models/*.php         استعلامات قاعدة البيانات (كل ملف لموضوع)
  head / navbar / footer / disclaimer / flash / child-picker
  vaccine-section, growth-section, article-card
pages/                 باقي الصفحات
css/  js/              ملفات التنسيق والجافاسكريبت
```
كل صفحة تعمل بهذا الترتيب: `bootstrap.php` ← معالجة الـ POST والـ redirect ← `head.php` و `navbar.php` ← المحتوى ← `footer.php`.

## توزيع الملفات
| العضو | الصفحات | models | CSS / JS |
|---|---|---|---|
| 1 | index, login, register, logout, dashboard, child, child-form | users, children | home, auth, dashboard, child-form.js, main.js، وملفات `includes/` المشتركة و config و database |
| 2 | library, article, saved, save-article, about, 404 | articles | library, static, library.js, article-card.php |
| 3 | situations, guidance, vaccinations, growth, medical-report, health, pregnancy, postpartum, hospital-bag | vaccines, growth, reports, guidance, mother | guidance, tracker, report, mother, vaccine-tracker.js, vaccine-section.php, growth-section.php |

الملفات المشتركة (`includes/` و `css/variables|base|components`) مسؤولة عنها العضو 1، ومن يريد تعديلًا فيها يبلّغها أولًا.

## جداول قاعدة البيانات
`users` · `children` · `vaccines` · `child_vaccinations` · `growth_records` · `medical_reports` · `report_illnesses` · `articles` (مقال/دليل/قائمة/فيديو) · `article_age_groups` · `article_blocks` · `article_sources` · `saved_articles` · `situations` · `situation_articles` · `guidance_entries` · `guidance_sources` · `pregnancies` · `pregnancy_checkups` · `mother_content` · `bag_items` · `user_bag_items`

## كيف يتكيّف الموقع مع عمر الطفل
- التطعيمات: لا يظهر جدول التطعيمات غير المسجّلة إلا لمن هم أصغر من `vaccines.track_until_months` (72 شهرًا). وفي نموذج الإضافة تُخفى تطعيمات الأعمار الأكبر من عمر الطفل (`js/child-form.js`).
- محيط الرأس يُطلب ويُعرض للأقل من 3 سنوات فقط (`HEAD_MEASURE_MAX_MONTHS` في `helpers.php`).
- الإرشاد: 3 فئات عمرية (من الولادة لسنة، من سنة لـ 6، من 6 لـ 18)، وتُختار تلقائيًا من عمر أول طفل.
- «مقالات مناسبة لعمر طفلك» في صفحة الطفل تُختار من عمره.

## قسم «صحتك» وزر «تمت الولادة»
الأم تدخل موعد الولادة المتوقع فتُحسب لها الأسبوع والثلث. عند الضغط على «تمت الولادة» تكتب تاريخ الولادة بنفسها، فتنتقل إلى `child-form.php?pregnancy=ID&birth_date=...` وخانة تاريخ الميلاد معبّأة بهذا التاريخ. عند حفظ الطفل يُغلق سجل الحمل (`status = born`) ويرتبط بالطفل.

## الفيديوهات
الفيديو صف في جدول `articles` من نوع `video` وله `video_id` (معرّف يوتيوب). تعرضه `article.php` بـ `<iframe>` من `youtube-nocookie.com`. لإضافة فيديو أضيفي سطر `INSERT` في `seed.sql` مثل الموجودة.

## الأمان المطبّق
- كلمات المرور بـ `password_hash`، و`session_regenerate_id` عند الدخول.
- كل استعلام بـ prepared statements، وكل إخراج بـ `e()`.
- رمز CSRF في كل نموذج يغيّر بيانات، والخروج بـ POST.
- كل طفل وسجل يُفحص أنه ملك المستخدمة نفسها (`user_id`) قبل العرض أو التعديل.
- التحقق من المدخلات في PHP (وليس في المتصفح فقط).
- حدود السلامة الطبية: لا تشخيص، لا ذكر أدوية أو جرعات، النمو أرقام فقط، التقرير مكتوب «أعدّه ولي الأمر وليس سجلًّا رسميًا»، وتنبيه الطوارئ (123) في كل صفحة صحية.

## لازم يتراجع قبل التسليم
- كل جملة طبية في `seed.sql` (الإرشاد، المقالات، قسم الأم) تُقارن بالمصدر الرسمي (WHO, وزارة الصحة المصرية, AAP, CDC, ACOG). واستبدلي روابط المصادر بالصفحة بالظبط.
- جدول التطعيمات (`vaccines` في seed.sql) يُقارن بآخر جدول رسمي من وزارة الصحة.
- افتحي كل فيديو في المكتبة مرة وتأكدي أنه يعمل ويطابق عنوانه.
- غيّري `debug` إلى `false` في `config/config.php` (هو كذلك افتراضيًا).

## Git (اقتراح)
فرع لكل عضو (`member1/...`, `member2/...`, `member3/...`) ثم Pull Request إلى `main`. ولا تعدّلي ملفًا مملوكًا لعضو آخر دون إبلاغها.
