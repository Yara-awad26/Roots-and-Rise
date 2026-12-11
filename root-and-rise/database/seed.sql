-- ==========================================================================
-- ROOT & RISE: starting content (vaccines, library, guidance, mother section)
-- Import after schema.sql.
-- TODO: every medical sentence must be reviewed against its official source.
-- ==========================================================================
USE root_and_rise;

-- Vaccination schedule (Egyptian MoHP, as published Dec 2020: re-check before submitting)
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('hepb0', 'التهاب الكبد الوبائي (ب) — الجرعة الأولى', 'التهاب الكبد الوبائي ب', 0, 'عند الولادة (خلال أول 24 ساعة)', 72, 1);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('opv0', 'شلل الأطفال الفموي — جرعة الولادة', 'شلل الأطفال', 0, 'عند الولادة', 72, 2);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('bcg', 'الدرن (BCG)', 'السل (الدرن)', 0, 'عند الولادة', 72, 3);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('penta1', 'الخماسي — الجرعة الأولى', 'الدفتيريا، السعال الديكي، التيتانوس، التهاب الكبد ب، الهيموفيلس إنفلونزا ب', 2, 'عند شهرين', 72, 4);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('opv1', 'شلل الأطفال الفموي — الجرعة الأولى', 'شلل الأطفال', 2, 'عند شهرين', 72, 5);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('penta2', 'الخماسي — الجرعة الثانية', 'نفس أمراض الخماسي', 4, 'عند 4 شهور', 72, 6);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('opv2', 'شلل الأطفال الفموي — الجرعة الثانية', 'شلل الأطفال', 4, 'عند 4 شهور', 72, 7);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('ipv', 'شلل الأطفال بالحقن (سولك)', 'شلل الأطفال', 4, 'عند 4 شهور', 72, 8);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('penta3', 'الخماسي — الجرعة الثالثة', 'نفس أمراض الخماسي', 6, 'عند 6 شهور', 72, 9);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('opv3', 'شلل الأطفال الفموي — الجرعة الثالثة', 'شلل الأطفال', 6, 'عند 6 شهور', 72, 10);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('opv4', 'شلل الأطفال الفموي — الجرعة الرابعة', 'شلل الأطفال', 9, 'عند 9 شهور', 72, 11);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('vita1', 'فيتامين أ (كبسولة)', 'مكمّل غذائي لتقوية المناعة والنظر', 9, 'عند 9 شهور', 72, 12);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('opv5', 'شلل الأطفال الفموي — الجرعة الخامسة', 'شلل الأطفال', 12, 'عند سنة', 72, 13);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('mmr1', 'الحصبة والنكاف والحصبة الألماني (MMR) — الجرعة الأولى', 'الحصبة، النكاف، الحصبة الألماني', 12, 'عند سنة', 72, 14);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('opvb', 'شلل الأطفال الفموي — جرعة منشّطة', 'شلل الأطفال', 18, 'عند سنة ونصف', 72, 15);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('dtpb', 'الثلاثي (DTP) — جرعة منشّطة', 'الدفتيريا، السعال الديكي، التيتانوس', 18, 'عند سنة ونصف', 72, 16);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('mmr2', 'MMR — الجرعة المنشّطة', 'الحصبة، النكاف، الحصبة الألماني', 18, 'عند سنة ونصف', 72, 17);
INSERT INTO vaccines (code, name, protects, age_months, age_label, track_until_months, sort_order) VALUES ('vita2', 'فيتامين أ (كبسولتين)', 'مكمّل غذائي', 18, 'عند سنة ونصف', 72, 18);

-- Articles, guides, checklists and videos
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('safe-sleep-infants', 'النوم الآمن للرضيع في السنة الأولى', 'خطوات بسيطة تقلّل المخاطر وتجعل نوم رضيعك أكثر راحة.', 'physical', 'guide', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), '0-1');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 1, 'p', 'ينام الرضيع كثيرًا، لكن نومه متقطّع، وهذا طبيعي. ما نستطيع التحكم فيه هو مكان نومه ووضعه.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 2, 'h', 'القواعد الأساسية');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 3, 'ul', 'ضعيه على ظهره في كل مرة نوم، نهارًا وليلًا.
استخدمي سريرًا أو مهدًا بمرتبة ثابتة ومستوية وغطاء مشدود.
لا تضعي داخل السرير وسائد أو بطانيات سائبة أو ألعابًا.
اجعلي سريره في غرفتك، لكن منفصلًا عن سريرك.
لا تنيّميه على أريكة أو كرسي، حتى وأنتِ بجانبه.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 4, 'h', 'إذا كان الرضيع يستيقظ كثيرًا ليلًا');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 5, 'p', 'الاستيقاظ ليلًا للرضاعة طبيعي في الأشهر الأولى. ميّزي بين الليل والنهار: إضاءة خافتة وصوت منخفض ليلًا، وضوء وحديث ولعب نهارًا.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 6, 'p', 'إذا لاحظتِ توقّف تنفّسه أثناء النوم، أو تغيّر لونه، أو صعوبة في إيقاظه، فاتصلي بالإسعاف (123) فورًا.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'safe-sleep-infants'), 2, 'وزارة الصحة والسكان المصرية', 'https://www.mohp.gov.eg/');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('toddler-sleep-routine', 'روتين نوم ثابت لطفل من سنة إلى 3 سنوات', 'كيف تضعين روتينًا بسيطًا قبل النوم يقلّل المقاومة والاستيقاظ ليلًا.', 'physical', 'guide', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), '1-3');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), 1, 'p', 'يقول الطفل في هذا العمر «لا» كثيرًا، ويقاوم النوم لأنه يريد مواصلة اللعب. الروتين الثابت يخبره بأن وقت النوم قد حان دون صراع.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), 2, 'h', 'روتين من 20 إلى 30 دقيقة');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), 3, 'ul', 'استحمام دافئ أو غسل الوجه واليدين.
تغيير الملابس وتنظيف الأسنان.
قصة قصيرة بصوت هادئ.
جملة ثابتة في النهاية، مثل «تصبح على خير، أراك في الصباح».');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), 4, 'h', 'نصائح تساعد');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), 5, 'ul', 'موعد نوم واستيقاظ ثابت قدر الإمكان.
تجنّبي الشاشات (الهاتف أو التلفاز) قبل النوم بساعة.
إذا استيقظ ليلًا فطمئنيه بهدوء دون إضاءة قوية أو لعب.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), 6, 'p', 'إذا استمرت المشكلة أسابيع وأثّرت على نهاره، فتحدثي مع طبيب الأطفال.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('toddler-tantrums', 'نوبات الغضب عند الطفل الصغير: كيف تتعاملين معها', 'لماذا تحدث؟ وما الذي ينفع أثناءها وبعدها؟', 'behavior', 'article', 5, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), '1-3');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), '3-6');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 1, 'p', 'نوبات الغضب شائعة جدًا بين عمر سنة وخمس سنوات. يريد الطفل فعل أشياء أكثر من قدرته، ولا يستطيع التعبير بالكلام بعد، فيظهر غضبه بكاءً أو رميًا للأشياء أو ارتماءً على الأرض.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 2, 'h', 'أثناء النوبة');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 3, 'ul', 'ابقي هادئة؛ هدوؤك يساعده على الهدوء.
تأكدي من أنه في مكان آمن بعيد عمّا قد يؤذيه.
سمّي شعوره بجملة قصيرة: «أنت حزين لأن اللعبة انتهت».
لا تستجيبي لطلبه بعد البكاء، حتى لا يتعلم أن البكاء هو الطريق.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 4, 'h', 'بعد أن يهدأ');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 5, 'p', 'احتضنيه، وابحثي معه عن كلمة يقولها بدل البكاء. وامدحي كل مرة يهدأ فيها بنفسه.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 6, 'h', 'قلّلي النوبات قبل أن تبدأ');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 7, 'ul', 'انتبهي للجوع والتعب، فهما أكثر أسباب النوبات.
أعطيه خيارين بسيطين بدل الأوامر («الأحمر أم الأزرق؟»).
نبّهيه قبل انتهاء النشاط: «5 دقائق ثم نغادر».');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'toddler-tantrums'), 2, 'مراكز السيطرة على الأمراض (CDC): مراحل النمو', 'https://www.cdc.gov/ncbddd/actearly/milestones/index.html');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('naming-feelings', 'كيف تعلّمين طفلك تسمية مشاعره', 'كلمات بسيطة وألعاب صغيرة تساعد الطفل على التعبير بدل الضرب أو الصراخ.', 'emotional', 'article', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), '1-3');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), '3-6');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), '6-9');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 1, 'p', 'الطفل الذي يستطيع تسمية شعوره (حزين، خائف، منزعج) يحتاج إلى الصراخ أو الضرب بدرجة أقل.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 2, 'h', 'خطوات عملية');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 3, 'ul', 'سمّي مشاعره في اللحظة نفسها: «يبدو أنك منزعج».
اقرئي معه قصصًا عن المشاعر واسأليه: «كيف تظن أن الشخصية تشعر؟».
العبي معه ألعابًا تمثيلية بالعرائس أو الرسم للتعبير عن يومه.
تحدثي عن مشاعرك أنتِ بجمل بسيطة: «أنا متعبة قليلًا اليوم».');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 4, 'h', 'جمل يُفضّل تجنّبها');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 5, 'ul', '«هذا ليس شيئًا يستدعي الحزن».
«الرجال لا يبكون».
«اسكت وإلا...».');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 6, 'p', 'إذا لاحظتِ حزنًا أو انسحابًا أو خوفًا مستمرًا لأكثر من أسبوعين، فاستشيري طبيب الأطفال أو أخصائيًا نفسيًا.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'naming-feelings'), 2, 'منظمة الصحة العالمية: الصحة النفسية للمراهقين', 'https://www.who.int/news-room/fact-sheets/detail/adolescent-mental-health');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('picky-eating', 'طفلي لا يأكل: متى أقلق ومتى أنتظر؟', 'انتقاء الطعام شائع جدًا. إليك ما ينفع وعلامات تستدعي استشارة الطبيب.', 'physical', 'guide', 5, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), '1-3');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), '3-6');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 1, 'p', 'يرفض كثير من الأطفال الأصناف الجديدة أو يأكلون قليلًا في هذه الفترة. غالبًا ما يكون هذا جزءًا طبيعيًا من النمو، وتتغير شهيتهم من يوم لآخر.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 2, 'h', 'ما ينفع');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 3, 'ul', 'قدّمي الصنف الجديد عدة مرات بكمية صغيرة بجانب صنف يحبه.
مواعيد ثابتة للوجبات والوجبات الخفيفة، دون تناول الطعام طوال اليوم.
اجلسوا إلى المائدة معًا دون شاشات.
دعيه يأكل بنفسه ولو اتّسخ.
تجنّبي الإجبار أو الرشوة بالحلويات.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 4, 'h', 'خطر الاختناق');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 5, 'p', 'قطّعي الطعام إلى قطع صغيرة، وتجنّبي المكسّرات الكاملة والعنب الكامل والأطعمة الصلبة الصغيرة للأطفال الصغار.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 6, 'h', 'متى تتحدثين مع الطبيب');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 7, 'ul', 'توقّف وزنه أو بدأ ينقص.
يرفض الطعام تقريبًا بالكامل لأكثر من يوم أو يومين.
قيء أو إسهال مستمر.
طفح أو تورّم بعد طعام معين.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'picky-eating'), 2, 'منظمة الصحة العالمية: الغذاء الصحي', 'https://www.who.int/news-room/fact-sheets/detail/healthy-diet');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('developmental-milestones', 'مراحل النمو: ماذا يُتوقع في كل عمر؟', 'قائمة للمتابعة، واسألي طبيب الأطفال إن شعرتِ بوجود تأخر.', 'development', 'checklist', 6, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), '0-1');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), '1-3');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), '3-6');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 1, 'p', 'ينمو كل طفل بسرعته الخاصة، وهذه القائمة ليست اختبارًا. لدى مراكز السيطرة على الأمراض (CDC) قوائم رسمية لمراحل النمو يمكنك مراجعتها بالتفصيل.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 2, 'h', 'لا تنتظري إذا لاحظتِ ما يلي');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 3, 'ul', 'فقد الطفل مهارة كان يفعلها (الكلام، الابتسام، المشي).
لا يتواصل بالعين أو لا يستجيب لاسمه.
تأخر واضح في الكلام أو الحركة مقارنة بما يُتوقع في عمره.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 4, 'p', 'يمكنك تدوين أسئلتك وأخذها إلى الطبيب عبر صفحة «تجهيز زيارة الطبيب».');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 5, 'h', 'مراجعة رسمية');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 6, 'p', 'راجعي قوائم CDC لمراحل النمو (الرابط في المصادر أدناه) لكل عمر، وتحدثي مع طبيب الأطفال في كل زيارة متابعة.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 1, 'مراكز السيطرة على الأمراض (CDC): مراحل النمو', 'https://www.cdc.gov/ncbddd/actearly/milestones/index.html');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'developmental-milestones'), 2, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('screen-time', 'الشاشات والأطفال: كم ساعة تكفي؟', 'توصيات منظمة الصحة العالمية وطرق عملية لتنظيم وقت الشاشة.', 'behavior', 'article', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), '1-3');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), '3-6');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), '6-9');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), 1, 'p', 'توصي منظمة الصحة العالمية بتجنّب الشاشات للرضّع دون سنة، وألّا يزيد وقت الشاشة عن ساعة يوميًا للأطفال من سنتين إلى 4 سنوات (والأقل أفضل).');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), 2, 'h', 'خطوات عملية');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), 3, 'ul', 'حدّدي مواعيد معينة للشاشة بدل تركها مفتوحة طوال اليوم.
شاهدا معًا وتحدثا عمّا تشاهدانه.
لا شاشات أثناء الطعام ولا قبل النوم بساعة.
كوني قدوة: قلّلي استخدام هاتفك أمامه.
عوّضيه بنشاط بدني ولعب وقراءة.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), 1, 'منظمة الصحة العالمية: النشاط البدني', 'https://www.who.int/news-room/fact-sheets/detail/physical-activity');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'screen-time'), 2, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('school-adjustment', 'بداية المدرسة: كيف أساعد طفلي على التأقلم', 'قلق الانفصال أو الخوف من المدرسة شائع. إليك خطوات تخفّف عنه وعنك.', 'emotional', 'article', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), '3-6');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), '6-9');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), 1, 'p', 'مع بداية المدرسة قد يبكي الطفل أو يتمسك بكِ أو يشكو من ألم في البطن. غالبًا ما يكون هذا قلقًا طبيعيًا يخفّ مع الوقت.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), 2, 'h', 'قبل المدرسة');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), 3, 'ul', 'زوري المدرسة معه قبل اليوم الأول إن أمكن.
تحدثي عن المدرسة بشكل إيجابي وواقعي.
نظّمي موعد النوم قبلها بأسبوع أو أسبوعين.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), 4, 'h', 'وقت الوداع');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), 5, 'ul', 'وداع قصير وثابت (حضن وجملة ثم تغادرين).
لا تغادري دون أن يراكِ، فهذا يزيد خوفه.
بعد المدرسة اسأليه عن أمر جميل حدث.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), 6, 'p', 'إذا استمر القلق أسابيع، أو رفض المدرسة تمامًا، أو شكا من أعراض جسدية كل يوم، فتحدثي مع المدرسة وطبيب الأطفال.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'school-adjustment'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('talking-with-preteens', 'الحديث مع طفل بين 9 و12 سنة', 'كيف تبقين قريبة من ابنك أو ابنتك وهما يبدآن في الاستقلال.', 'emotional', 'article', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'talking-with-preteens'), '9-12');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'talking-with-preteens'), '12-15');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'talking-with-preteens'), 1, 'p', 'قبل المراهقة يبدأ الطفل في الكلام أقل ويحتاج إلى خصوصية أكبر، وهذا طبيعي. المطلوب أن تبقي متاحة دون ضغط.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'talking-with-preteens'), 2, 'ul', 'تحدثي أثناء نشاط مشترك (مشي، طعام، سيارة) بدل المواجهة المباشرة.
استمعي دون نصيحة فورية، وقولي: «أشعر أن هذا صعب عليك».
احترمي خصوصيته وضعي حدودًا واضحة بهدوء.
تحدثي عن التغيرات الجسدية بصراحة وبما يناسب سنه، قبل أن يسمعها من مصادر أخرى.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'talking-with-preteens'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'talking-with-preteens'), 2, 'منظمة الصحة العالمية: الصحة النفسية للمراهقين', 'https://www.who.int/news-room/fact-sheets/detail/adolescent-mental-health');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('teen-mood-changes', 'تقلّب مزاج المراهق: متى يكون طبيعيًا ومتى أطلب المساعدة', 'علامات تستدعي استشارة مختص، وكيف تفتحين باب الحوار.', 'emotional', 'guide', 5, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), '12-15');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), '15-18');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), 1, 'p', 'تقلّب المزاج والعصبية والميل إلى العزلة أحيانًا جزء من المراهقة. الفارق هو الاستمرار والتأثير على الحياة اليومية.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), 2, 'h', 'استشيري مختصًا إذا استمر أكثر من أسبوعين:');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), 3, 'ul', 'حزن أو فقدان اهتمام بما كان يحبه.
انسحاب من الأصدقاء والأسرة.
تغيّر كبير في النوم أو الأكل.
تراجع حاد في الدراسة.
حديث عن اليأس أو إيذاء النفس أو الموت: يحتاج إلى مساعدة فورية.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), 4, 'h', 'كيف تفتحين الحوار');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), 5, 'p', 'اختاري وقتًا هادئًا، وابدئي بملاحظة دون اتهام: «لاحظت أنك هادئ هذه الأيام، أريد أن أفهم وأكون بجانبك». واسألي مباشرة إن كنتِ قلقة؛ السؤال عن إيذاء النفس لا يزيد الخطر.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), 1, 'منظمة الصحة العالمية: الصحة النفسية للمراهقين', 'https://www.who.int/news-room/fact-sheets/detail/adolescent-mental-health');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'teen-mood-changes'), 2, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('healthy-plate-children', 'طبق صحي للأطفال في سن المدرسة', 'أفكار بسيطة لوجبات متوازنة دون تعقيد.', 'physical', 'article', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'healthy-plate-children'), '3-6');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'healthy-plate-children'), '6-9');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'healthy-plate-children'), '9-12');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'healthy-plate-children'), 1, 'p', 'توصي منظمة الصحة العالمية بنظام غذائي فيه خضروات وفاكهة وبقوليات وحبوب كاملة، مع تقليل السكر والملح والدهون المشبّعة.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'healthy-plate-children'), 2, 'ul', 'إفطار قبل المدرسة فيه بروتين أو حبوب كاملة.
الماء بدل المشروبات الغازية والعصائر المحلّاة.
فاكهة وخضروات كوجبة خفيفة بدل الشيبس والحلويات.
أشركيه في التحضير، فهذا يجعله يأكل بحماس.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'healthy-plate-children'), 3, 'p', 'لا تستخدمي الطعام مكافأة أو عقابًا، ولا تعلّقي على وزنه.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'healthy-plate-children'), 1, 'منظمة الصحة العالمية: الغذاء الصحي', 'https://www.who.int/news-room/fact-sheets/detail/healthy-diet');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('sudden-behavior-change', 'تغيّر مفاجئ في سلوك الطفل: خطوات المراجعة', 'قائمة تساعدك على الملاحظة والتسجيل، ومعرفة متى تتحدثين مع الطبيب.', 'behavior', 'checklist', 4, NULL);
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), '3-6');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), '6-9');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), '9-12');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), '12-15');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), '15-18');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 1, 'p', 'إذا تغيّر طفلك فجأة، ابحثي عن السبب قبل الحكم على السلوك: قد يكون تعبًا أو ضغطًا أو حدثًا جديدًا أو مشكلة في المدرسة.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 2, 'h', 'اسألي نفسك');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 3, 'ul', 'منذ متى بدأ التغيّر؟
هل حدث أمر جديد (مدرسة، انتقال، فقد، خلاف)؟
هل هناك تغيّر في الأكل أو النوم أو الأصدقاء؟
هل توجد علامات أذى على جسمه أو خوف من شخص معين؟');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 4, 'h', 'تحدثي مع طبيب أو مختص إذا');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 5, 'ul', 'فقد مهارات كان يفعلها.
عدوان متكرر يؤذي نفسه أو غيره.
تغيّر كبير في الشخصية أو الأداء الدراسي.
اشتباه في تنمّر أو أذى.');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 6, 'p', 'في المواقف الطارئة (إيذاء النفس أو ارتباك شديد) اتصلي بالإسعاف (123) أو توجهي إلى أقرب طوارئ.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 1, 'الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'sudden-behavior-change'), 2, 'منظمة الصحة العالمية: الصحة النفسية للمراهقين', 'https://www.who.int/news-room/fact-sheets/detail/adolescent-mental-health');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('video-breastfeeding-tips', 'نصائح عن الرضاعة الطبيعية (فيديو)', 'فيديو قصير من يونيسف مصر عن الرضاعة الطبيعية.', 'mother', 'video', 3, 'az3SIvaurSw');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'video-breastfeeding-tips'), '0-1');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'video-breastfeeding-tips'), 1, 'p', 'شاهدي الفيديو التالي من يونيسف مصر عن الرضاعة الطبيعية. وإن واجهتِ صعوبة في الرضاعة فاسألي طبيب الأطفال أو استشارية الرضاعة.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'video-breastfeeding-tips'), 1, 'يونيسف مصر: نصائح لحديثي الولادة', 'https://www.unicef.org/egypt/ar/newborn-baby-tips');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'video-breastfeeding-tips'), 2, 'منظمة الصحة العالمية: الرضاعة الطبيعية', 'https://www.who.int/health-topics/breastfeeding');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('video-pregnancy-health', 'صحة الحامل (فيديو)', 'فيديو قصير من يونيسف مصر عن صحة المرأة أثناء الحمل.', 'mother', 'video', 3, '2DjSuEKqskM');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'video-pregnancy-health'), 1, 'p', 'شاهدي الفيديو التالي من يونيسف مصر عن صحة الحامل. ولا يغني عن متابعة طبيب النساء والتوليد وزياراتك الدورية له.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'video-pregnancy-health'), 1, 'يونيسف مصر: نصائح لحديثي الولادة', 'https://www.unicef.org/egypt/ar/newborn-baby-tips');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('video-newborn-vaccination', 'التطعيمات في الأيام الأولى بعد الولادة (فيديو)', 'فيديو قصير من يونيسف مصر عن أهمية تطعيمات المولود في أيامه الأولى.', 'physical', 'video', 2, 'Etd4nB_6w48');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'video-newborn-vaccination'), '0-1');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'video-newborn-vaccination'), 1, 'p', 'شاهدي الفيديو التالي من يونيسف مصر عن تطعيمات الأيام الأولى بعد الولادة. وللتأكد من مواعيد طفلك راجعي كارنيه التطعيمات أو الوحدة الصحية.');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'video-newborn-vaccination'), 1, 'يونيسف مصر: نصائح لحديثي الولادة', 'https://www.unicef.org/egypt/ar/newborn-baby-tips');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'video-newborn-vaccination'), 2, 'وزارة الصحة والسكان المصرية', 'https://www.mohp.gov.eg/');
INSERT INTO articles (slug, title, summary, category, type, read_minutes, video_id) VALUES ('video-safe-sleep', 'النوم الآمن لطفلك (فيديو بالإنجليزية)', 'فيديو قصير مدته دقيقة عن النوم الآمن للرضيع، من المعاهد الوطنية للصحة في أمريكا.', 'physical', 'video', 1, '2KhDr8nM3pc');
INSERT INTO article_age_groups (article_id, age_group) VALUES ((SELECT id FROM articles WHERE slug = 'video-safe-sleep'), '0-1');
INSERT INTO article_blocks (article_id, sort_order, block_type, content) VALUES ((SELECT id FROM articles WHERE slug = 'video-safe-sleep'), 1, 'p', 'الفيديو التالي باللغة الإنجليزية، من برنامج Safe to Sleep التابع للمعاهد الوطنية للصحة (NIH). تجدين خطوات النوم الآمن مكتوبة بالعربية في مقال «النوم الآمن للرضيع في السنة الأولى».');
INSERT INTO article_sources (article_id, sort_order, name, url) VALUES ((SELECT id FROM articles WHERE slug = 'video-safe-sleep'), 1, 'NIH: Safe to Sleep (الفيديوهات)', 'https://www.nichd.nih.gov/newsroom/digital-media/videos/videos-STS');

-- Guidance sources
INSERT INTO guidance_sources (name, url, sort_order) VALUES ('الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)', 'https://www.healthychildren.org/', 1);
INSERT INTO guidance_sources (name, url, sort_order) VALUES ('منظمة الصحة العالمية (WHO)', 'https://www.who.int/', 2);
INSERT INTO guidance_sources (name, url, sort_order) VALUES ('مراكز السيطرة على الأمراض (CDC)', 'https://www.cdc.gov/ncbddd/actearly/milestones/index.html', 3);
INSERT INTO guidance_sources (name, url, sort_order) VALUES ('وزارة الصحة والسكان المصرية', 'https://www.mohp.gov.eg/', 4);

-- Situations
INSERT INTO situations (slug, title, intro, sort_order) VALUES ('sleep', 'مشاكل النوم', 'صعوبة في النوم، أو استيقاظ متكرر، أو رفض موعد النوم.', 1);
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), (SELECT id FROM articles WHERE slug = 'safe-sleep-infants'));
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), (SELECT id FROM articles WHERE slug = 'toddler-sleep-routine'));
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'normal', 'يستيقظ الرضيع كثيرًا ليلًا للرضاعة، وهذا طبيعي.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'normal', 'تختلف ساعات النوم من رضيع إلى آخر ومن شهر إلى آخر.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'do', 'ضعيه على ظهره للنوم على فراش ثابت ومستوٍ، دون وسائد أو بطانيات سائبة أو ألعاب.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'do', 'اجعلي سريره في غرفتك لكن منفصلًا عن سريرك.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'do', 'ميّزي بين النهار (ضوء وأصوات) والليل (إضاءة خافتة وهدوء).', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'avoid', 'إنامته على بطنه أو على أريكة أو كرسي.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'avoid', 'تغطيته بغطاء ثقيل أو إلباسه أكثر من اللازم.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'emergency', 'يتوقف تنفسه أثناء النوم، أو يتحول لون وجهه إلى الأزرق أو الرمادي.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'emergency', 'يصعب إيقاظه جدًا أو لا يستجيب.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'see_doctor', 'يشخر بصوت عالٍ باستمرار مع توقفات في التنفس.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'see_doctor', 'ينام أكثر من المعتاد ويرفض الرضاعة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'see_doctor', 'بكاء شديد ومتواصل ليلًا لا يهدأ بالطرق المعتادة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '0-1', 'see_doctor', 'قلة عدد الرضعات أو تأخر زيادة وزنه.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'normal', 'مقاومة النوم والاستيقاظ ليلًا شائعان في هذا العمر.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'normal', 'يقل عدد القيلولات تدريجيًا مع الوقت.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'normal', 'قد يخاف من الظلام أو يرى كوابيس أحيانًا.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'normal', 'بين 3 و6 سنوات يحتاج إلى نحو 10 إلى 13 ساعة نوم يوميًا.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'do', 'ثبّتي موعدًا للنوم وروتينًا بسيطًا (استحمام، قصة، تصبح على خير).', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'do', 'اجعلي الغرفة هادئة ومعتمة قليلًا.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'do', 'روتين ثابت وقصير قبل النوم.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'do', 'طمئنيه إذا خاف، ويمكن استخدام ضوء خافت أو لعبة يحبها.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'avoid', 'الشاشات قبل النوم بساعة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'avoid', 'تغيير الروتين كل يوم.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'avoid', 'تهديده بأشياء مخيفة ليذهب إلى النوم.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'avoid', 'الشاشات والسكريات قبل النوم.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'emergency', 'يتوقف تنفسه أثناء النوم، أو يتحول لون وجهه إلى الأزرق أو الرمادي.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'emergency', 'يصعب إيقاظه جدًا أو لا يستجيب.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'see_doctor', 'شخير عالٍ كل ليلة مع توقفات في التنفس أو لهاث أثناء النوم.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'see_doctor', 'يستيقظ مذعورًا ولا يهدأ بسهولة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'see_doctor', 'نعاس زائد عن المعتاد خلال النهار.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'see_doctor', 'شخير عالٍ يوميًا مع توقفات في التنفس.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'see_doctor', 'كوابيس أو ذعر ليلي متكرر.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '1-6', 'see_doctor', 'تغيّر مفاجئ في نومه مع تغيّر في مزاجه أو سلوكه.', 6);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'normal', 'من 6 إلى 12 سنة يحتاج إلى نحو 9 إلى 12 ساعة نوم.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'normal', 'قد يضطرب النوم في فترات الامتحانات أو الإجازات.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'normal', 'تتأخر الساعة البيولوجية للمراهق قليلًا، فيميل إلى السهر.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'normal', 'بعد 12 سنة يحتاج إلى نحو 8 إلى 10 ساعات نوم.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'do', 'موعد ثابت للنوم والاستيقاظ قدر الإمكان حتى في الإجازة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'do', 'إبعاد الشاشات عن غرفة النوم قبل النوم بساعة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'do', 'اتفقي معه على موعد ومكان لهاتفه ليلًا.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'do', 'شجّعيه على النشاط البدني والتعرض لضوء الصباح.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'avoid', 'الكافيين (الشاي، المشروبات الغازية، مشروبات الطاقة) بعد الظهر.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'avoid', 'السهر على الهاتف في السرير.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'avoid', 'النقد والتهديد.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'avoid', 'مشروبات الطاقة والكافيين مساءً.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'emergency', 'يتوقف تنفسه أثناء النوم، أو يتحول لون وجهه إلى الأزرق أو الرمادي.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'emergency', 'يصعب إيقاظه جدًا أو لا يستجيب.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'emergency', 'يتحدث عن إيذاء نفسه أو عن الرغبة في الموت، أو يؤذي نفسه فعلًا.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'see_doctor', 'شخير عالٍ مع توقفات في التنفس.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'see_doctor', 'نعاس شديد نهارًا يؤثر على الدراسة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'see_doctor', 'خوف شديد من النوم أو كوابيس متكررة تؤثر على يومه.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'sleep'), '6-18', 'see_doctor', 'حزن أو انسحاب مع تغيّر كبير في النوم.', 4);
INSERT INTO situations (slug, title, intro, sort_order) VALUES ('tantrums', 'نوبات الغضب والعناد', 'بكاء شديد، أو صراخ، أو رمي الأشياء، أو رفض الأوامر.', 2);
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), (SELECT id FROM articles WHERE slug = 'toddler-tantrums'));
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), (SELECT id FROM articles WHERE slug = 'naming-feelings'));
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'normal', 'يبكي الرضيع لأنه يحتاج إلى شيء (طعام، نوم، حضن)، وليس عنادًا.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'do', 'استجيبي لبكائه سريعًا واحتضنيه، فهذا لا يفسده.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'do', 'تأكدي من الجوع والحفاض والتعب ودرجة الحرارة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'do', 'إذا شعرتِ بأنك ستفقدين أعصابك فضعيه في سريره الآمن وابتعدي دقيقة لتهدئي.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'avoid', 'هزّ الرضيع بعنف، فهو خطير جدًا على دماغه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'avoid', 'تجاهل بكائه بحجة ألا يتدلل.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'emergency', 'بكاء حاد غير معتاد مع شحوب أو خمول شديد.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'emergency', 'هزّ الرضيع بعنف أو سقوطه على رأسه.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'see_doctor', 'بكاء متواصل لساعات لا يهدأ بأي وسيلة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'see_doctor', 'بكاء مصحوب بحرارة أو قيء متكرر.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '0-1', 'see_doctor', 'رفض الرضاعة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'normal', 'نوبات الغضب شائعة جدًا لأن الطفل يريد فعل أشياء أكثر من قدرته ولا يزال يتعلم الكلام.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'normal', 'تقل النوبات مع تحسّن الكلام، لكنها تحدث مع التعب والجوع.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'do', 'ابقي هادئة وأبعديه عن أي مصدر خطر.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'do', 'سمّي مشاعره: «أنت غاضب لأن...».', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'do', 'أعطيه خيارين بسيطين.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'do', 'نبّهيه قبل انتهاء النشاط.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'avoid', 'الصراخ أو الضرب.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'avoid', 'الاستجابة لطلبه بعد البكاء لمجرد أن يسكت.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'avoid', 'السخرية منه.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'avoid', 'التهديد بعقوبات كبيرة لن تنفذيها.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'emergency', 'يحبس نفسه ويزرقّ لونه ويفقد وعيه ولا يستعيده بسرعة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'emergency', 'يصاب بإصابة شديدة أثناء النوبة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'emergency', 'يؤذي نفسه بشدة أو يقول إنه يريد أن يموت.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'see_doctor', 'نوبات عنيفة جدًا ومتكررة تؤذيه أو تؤذي من حوله.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'see_doctor', 'لا يتكلم أو لا يتفاعل مثل أقرانه.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'see_doctor', 'بدأت النوبات فجأة مع تغيّر كبير في سلوكه.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'see_doctor', 'نوبات غضب شديدة ومتكررة بعد سن 5 سنوات.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'see_doctor', 'عدوان متكرر تجاه الآخرين.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '1-6', 'see_doctor', 'تغيّر مفاجئ في سلوكه أو نومه أو أكله.', 6);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'normal', 'الغضب موجود، لكن يُفترض أن يستطيع تهدئة نفسه بعد قليل.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'normal', 'تقلّب المزاج وحدّة الانفعال شائعان في المراهقة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'do', 'اتفقا على خطوات للتهدئة (نفس عميق، مشي، رسم).', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'do', 'ناقشي المشكلة بعد أن يهدأ.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'do', 'استمعي دون مقاطعة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'do', 'ضعي حدودًا واضحة بهدوء، واحترمي خصوصيته.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'avoid', 'العقاب الجسدي.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'avoid', 'مقارنته بإخوته أو زملائه.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'avoid', 'النقاش في ذروة الغضب.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'avoid', 'السخرية من مشاعره.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'emergency', 'يؤذي نفسه أو غيره بشدة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'emergency', 'يتحدث عن إيذاء نفسه أو عن الرغبة في الموت، أو يؤذي نفسه فعلًا.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'emergency', 'يهدد بإيذاء الآخرين أو يعتدي عليهم بعنف.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'see_doctor', 'نوبات غضب عنيفة متكررة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'see_doctor', 'عدوان على زملائه أو إخوته.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'see_doctor', 'تراجع دراسي أو انسحاب اجتماعي مع الغضب.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'see_doctor', 'غضب شديد ومتكرر يؤثر على دراسته وعلاقاته.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'see_doctor', 'حزن أو عزلة مع الغضب.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'tantrums'), '6-18', 'see_doctor', 'علامات تعاطي مواد ضارة.', 6);
INSERT INTO situations (slug, title, intro, sort_order) VALUES ('emotions', 'التعبير عن المشاعر', 'طفل منطوٍ أو حزين أو خائف، أو لا يستطيع التعبير عما بداخله.', 3);
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), (SELECT id FROM articles WHERE slug = 'naming-feelings'));
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), (SELECT id FROM articles WHERE slug = 'talking-with-preteens'));
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), (SELECT id FROM articles WHERE slug = 'teen-mood-changes'));
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'normal', 'يعبّر الرضيع عن مشاعره بالابتسام والبكاء وتعابير الوجه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'do', 'ابتسمي له وتحدثي معه وقلّدي أصواته.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'do', 'احتضنيه وطمئنيه عند البكاء.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'do', 'استجيبي لإشاراته بانتظام.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'avoid', 'تجاهل بكائه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'avoid', 'الانشغال بالهاتف أثناء التفاعل معه.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'emergency', 'لا يستجيب لك إطلاقًا، أو يصعب إيقاظه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'see_doctor', 'لا يبتسم للآخرين بعد عمر 4 أشهر.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'see_doctor', 'لا يتواصل بالعين أو لا يستجيب لصوتك.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '0-1', 'see_doctor', 'فقد مهارة كان يفعلها.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'normal', 'يشعر بمشاعر كثيرة ولا يعرف كيف يسمّيها.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'normal', 'يبدأ بفهم مشاعر الآخرين، لكنه لا يزال يحتاج إلى مساعدة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'do', 'سمّي المشاعر بكلمات بسيطة (حزين، سعيد، خائف).', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'do', 'اقرئي له قصصًا عن المشاعر.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'do', 'اسأليه عن يومه بأسئلة بسيطة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'do', 'العبي معه ألعابًا تمثيلية وشجّعيه على الرسم للتعبير.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'avoid', 'جمل مثل «عيب أن تبكي».', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'avoid', 'السخرية من خوفه.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'avoid', 'التقليل من مشاعره («هذا ليس شيئًا»).', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'avoid', 'عقابه على التعبير عن خوفه.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'emergency', 'لا يستجيب إطلاقًا، أو يصعب إيقاظه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'emergency', 'يؤذي نفسه عمدًا أو يقول إنه يريد أن يموت.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'see_doctor', 'لا يتواصل بالعين أو لا يلتفت عند مناداته باسمه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'see_doctor', 'فقد كلمات أو مهارات كان يستخدمها.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'see_doctor', 'خوف أو قلق شديد يمنعه من اللعب أو النوم.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'see_doctor', 'حزن أو انسحاب أو خوف مستمر لأكثر من أسبوعين.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'see_doctor', 'فقدان الاهتمام بما كان يحبه.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '1-6', 'see_doctor', 'قلق شديد يمنعه من الذهاب إلى الروضة أو اللعب.', 6);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'normal', 'يستطيع وصف مشاعره بالكلام، وقد يخفي بعضها.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'normal', 'قد يتحدث المراهق مع أهله أقل ويحتاج إلى خصوصية.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'do', 'استمعي دون نصيحة فورية.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'do', 'اعترفي بمشاعره قبل عرض الحلول.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'do', 'اجعلي بابك مفتوحًا ودعيه يبدأ الحديث.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'do', 'تحدثي معه أثناء نشاط مشترك (مشي، طعام).', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'avoid', 'السخرية أو إفشاء أسراره أمام الآخرين.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'avoid', 'مقارنته بغيره.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'avoid', 'الاستجواب.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'avoid', 'التفتيش المستمر دون سبب.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'emergency', 'يتحدث عن إيذاء نفسه أو عن الرغبة في الموت، أو يؤذي نفسه فعلًا.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'see_doctor', 'حزن أو انسحاب أو قلق مستمر لأكثر من أسبوعين.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'see_doctor', 'شكاوى جسدية متكررة (ألم بطن أو صداع) دون سبب واضح مع قلق.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'see_doctor', 'رفض الذهاب إلى المدرسة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'see_doctor', 'حزن أو عزلة أو فقدان اهتمام لأكثر من أسبوعين.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'see_doctor', 'تراجع دراسي حاد.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'emotions'), '6-18', 'see_doctor', 'تغيّر كبير في النوم أو الأكل.', 6);
INSERT INTO situations (slug, title, intro, sort_order) VALUES ('eating', 'مشاكل الأكل', 'رفض الطعام، أو انتقاء أصناف محددة، أو عادات أكل غير منتظمة.', 4);
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), (SELECT id FROM articles WHERE slug = 'picky-eating'));
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), (SELECT id FROM articles WHERE slug = 'healthy-plate-children'));
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'normal', 'تتغير كمية الرضاعة والطعام من يوم لآخر.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'normal', 'توصي منظمة الصحة العالمية بالرضاعة الطبيعية الحصرية في أول 6 أشهر، ثم إضافة الأغذية التكميلية مع استمرار الرضاعة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'do', 'ابدئي الأغذية التكميلية بعد 6 أشهر بتوجيه طبيب الأطفال.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'do', 'قدّمي الصنف الجديد أكثر من مرة؛ فالرفض الأول طبيعي.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'do', 'راقبي إشارات الشبع والجوع عنده.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'avoid', 'إعطاء العسل لمن هو أقل من سنة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'avoid', 'إجباره على الأكل.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'emergency', 'اختناق: لا يستطيع التنفس أو السعال أو البكاء.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'emergency', 'تورّم الوجه أو الشفاه، أو صعوبة في التنفس بعد تناول طعام.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'emergency', 'علامات جفاف شديد: خمول شديد، وجفاف الفم، وعدم التبول لساعات طويلة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'see_doctor', 'رفض الرضاعة أو الطعام لأكثر من يوم.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'see_doctor', 'قيء متكرر أو إسهال مستمر.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'see_doctor', 'لا يزداد وزنه أو ينقص.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '0-1', 'see_doctor', 'طفح أو حكة بعد صنف جديد.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'normal', 'انتقاء الطعام ورفض الأصناف الجديدة شائعان جدًا.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'normal', 'تتغير شهيته حسب النمو والنشاط.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'do', 'قدّمي أصنافًا متنوعة بكميات صغيرة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'do', 'اجلسوا إلى المائدة معًا.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'do', 'مواعيد ثابتة للوجبات والوجبات الخفيفة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'do', 'أشركيه في تحضير الطعام.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'avoid', 'الإجبار أو الرشوة بالحلويات.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'avoid', 'المكسرات الكاملة والعنب الكامل والأطعمة الصلبة الصغيرة (خطر اختناق).', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'avoid', 'الوجبات الخفيفة والعصائر طوال اليوم، فهي تقلل شهيته للوجبات.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'avoid', 'الأكل أمام الشاشة.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'emergency', 'اختناق: لا يستطيع التنفس أو السعال أو البكاء.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'emergency', 'تورّم الوجه أو الشفاه، أو صعوبة في التنفس بعد تناول طعام.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'emergency', 'علامات جفاف شديد: خمول شديد، وجفاف الفم، وعدم التبول لساعات طويلة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'see_doctor', 'توقف وزنه أو نقصانه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'see_doctor', 'رفضه الطعام تقريبًا بالكامل لأكثر من يوم أو يومين.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'see_doctor', 'قيء أو إسهال مستمر.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'see_doctor', 'فقدان وزن أو توقف الزيادة.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'see_doctor', 'رفض أصناف كثيرة حتى تقل تغذيته بشكل واضح.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '1-6', 'see_doctor', 'ألم بطن متكرر أو إمساك مزمن.', 6);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'normal', 'يحتاج إلى طاقة أكثر، وقد يأكل كثيرًا ثم يقل.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'normal', 'تزداد الشهية في فترات النمو السريع.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'do', 'إفطار صحي قبل المدرسة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'do', 'الماء بدل المشروبات الغازية.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'do', 'وجبات متوازنة في المنزل.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'do', 'حديث إيجابي عن الجسم.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'avoid', 'استخدام الطعام مكافأة أو عقابًا.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'avoid', 'التعليق على وزنه.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'avoid', 'الحميات القاسية.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'avoid', 'التعليق على الجسم أو المقارنة.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'emergency', 'اختناق: لا يستطيع التنفس أو السعال أو البكاء.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'emergency', 'تورّم الوجه أو الشفاه، أو صعوبة في التنفس بعد تناول طعام.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'emergency', 'علامات جفاف شديد: خمول شديد، وجفاف الفم، وعدم التبول لساعات طويلة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'emergency', 'إغماء، أو دوخة شديدة، أو ألم في الصدر.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'see_doctor', 'فقدان وزن أو توقف الزيادة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'see_doctor', 'قيء أو إسهال مستمر.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'see_doctor', 'ألم بطن متكرر مع رفض الأكل.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'see_doctor', 'يتجنب الأكل أو يخاف من زيادة الوزن بشكل مبالغ فيه.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'see_doctor', 'يتقيأ بعد الأكل عمدًا أو يستخدم الملينات.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'eating'), '6-18', 'see_doctor', 'فقدان وزن سريع.', 6);
INSERT INTO situations (slug, title, intro, sort_order) VALUES ('behavior', 'تغيّر السلوك', 'تغيّر مفاجئ: عدوان، أو انسحاب، أو كذب، أو تراجع في مهارات سابقة.', 5);
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), (SELECT id FROM articles WHERE slug = 'sudden-behavior-change'));
INSERT INTO situation_articles (situation_id, article_id) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), (SELECT id FROM articles WHERE slug = 'screen-time'));
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'normal', 'يمر الرضيع بفترات انزعاج أثناء التسنين والنمو.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'do', 'سجّلي متى بدأ التغيّر وما صاحبه (طعام، نوم، حرارة).', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'do', 'حافظي على روتين ثابت قدر الإمكان.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'do', 'أكثري من الحضن والتفاعل الهادئ.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'avoid', 'تجاهل تغيّر مفاجئ في الأكل أو النوم أو النشاط.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'avoid', 'المقارنة بأطفال آخرين.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'emergency', 'خمول شديد أو صعوبة في الإيقاظ.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'emergency', 'حرارة 38 درجة أو أكثر لرضيع عمره أقل من 3 أشهر.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'see_doctor', 'تغيّر واضح ومفاجئ في نشاطه أو بكائه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'see_doctor', 'فقد مهارة كان يفعلها.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '0-1', 'see_doctor', 'لا يستجيب للأصوات أو الوجوه.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'normal', 'العناد وقول «لا» كثيرًا جزء من النمو.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'normal', 'الكذب الخيالي واللعب التمثيلي والخوف أمور طبيعية في هذا العمر.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'do', 'ضعي قواعد بسيطة وثابتة.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'do', 'وجّهيه إلى سلوك بديل.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'do', 'اتفقا على قواعد واضحة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'do', 'خصصي وقتًا للعب معه يوميًا.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'avoid', 'العقاب الجسدي.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'avoid', 'كثرة الأوامر والتحذيرات.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'avoid', 'الصراخ.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'avoid', 'المقارنة بغيره.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'emergency', 'يصعب إيقاظه جدًا أو لا يستجيب.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'emergency', 'تشنجات.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'emergency', 'يؤذي نفسه أو غيره بشدة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'see_doctor', 'فقد كلمات أو مهارات (الكلام، المشي، التحكم).', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'see_doctor', 'لا يلتفت لاسمه أو لا ينظر في العين.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'see_doctor', 'عدوان متكرر يؤذيه أو يؤذي غيره.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'see_doctor', 'فقد مهارات سبق اكتسابها.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'see_doctor', 'عدوان متكرر.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '1-6', 'see_doctor', 'تغيّر كبير ومفاجئ في الشخصية أو النوم أو الأكل.', 6);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'normal', 'قد تؤثر مشكلات مع الأصدقاء أو المدرسة على سلوكه مؤقتًا.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'normal', 'السعي إلى الاستقلال والاعتراض جزء طبيعي من المراهقة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'do', 'اسألي عمّا حدث بحيادية.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'do', 'تواصلي مع المدرسة.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'do', 'ضعي قواعد واضحة ومتفقًا عليها.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'do', 'اسمعي ما وراء السلوك.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'avoid', 'الضرب.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'avoid', 'التسرع في الاتهام.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'avoid', 'الصدام أمام الآخرين.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'avoid', 'السخرية من أصدقائه.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'emergency', 'يؤذي نفسه أو غيره بشدة، أو يتحدث عن إيذاء نفسه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'emergency', 'يتحدث عن إيذاء نفسه أو عن الرغبة في الموت، أو يؤذي نفسه فعلًا.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'emergency', 'ارتباك شديد أو هلاوس (يرى أو يسمع ما لا وجود له).', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'see_doctor', 'تراجع دراسي مفاجئ.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'see_doctor', 'عدوان متكرر على الآخرين.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'see_doctor', 'انسحاب من الأصدقاء أو الأنشطة.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'see_doctor', 'تغيّر حاد في الشخصية أو الدراسة أو الأصدقاء.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'see_doctor', 'علامات تعاطي مواد ضارة.', 5);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES ((SELECT id FROM situations WHERE slug = 'behavior'), '6-18', 'see_doctor', 'كذب متكرر أو هروب من المنزل يعرّضه للخطر.', 6);

-- Emergency signs shared by every situation
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES (NULL, '0-1', 'emergency', 'صعوبة شديدة في التنفس، أو ازرقاق الشفاه أو الوجه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES (NULL, '0-1', 'emergency', 'تشنجات، أو فقدان الوعي، أو صعوبة بالغة في الإيقاظ.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES (NULL, '0-1', 'emergency', 'حرارة 38 درجة أو أكثر لرضيع عمره أقل من 3 أشهر.', 3);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES (NULL, '0-1', 'emergency', 'نزيف لا يتوقف، أو إصابة شديدة في الرأس.', 4);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES (NULL, '*', 'emergency', 'صعوبة شديدة في التنفس، أو ازرقاق الشفاه أو الوجه.', 1);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES (NULL, '*', 'emergency', 'تشنجات، أو فقدان الوعي، أو صعوبة بالغة في الإيقاظ.', 2);
INSERT INTO guidance_entries (situation_id, age_band, kind, content, sort_order) VALUES (NULL, '*', 'emergency', 'نزيف لا يتوقف، أو إصابة شديدة في الرأس.', 3);

-- Mother section: fixed lists
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester1', 'قد تشعرين بغثيان وتعب وحساسية تجاه بعض الروائح، وهذا شائع في هذه الفترة.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester1', 'احجزي أول زيارة لطبيب النساء والتوليد ليتابع حملك ويحدد لك جدول المتابعة.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester1', 'تناولي وجبات صغيرة متكررة، واشربي الماء بانتظام.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester1', 'ابتعدي عن التدخين والكحول، واسألي طبيبك قبل استخدام أي دواء أو مكمّل غذائي.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester1', 'احرصي على الراحة والنوم الكافي.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester2', 'يخف الغثيان عند كثير من الحوامل، وتزداد الطاقة غالبًا.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester2', 'قد تبدئين بالإحساس بحركة الجنين، ويختلف موعدها من حامل إلى أخرى.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester2', 'التزمي بمواعيد المتابعة والفحوص التي يحددها طبيبك.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester2', 'يمكنك ممارسة نشاط خفيف مثل المشي إذا سمح طبيبك.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester2', 'تناولي طعامًا متوازنًا، واسألي طبيبك عن أي مكمّلات تحتاجينها.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester3', 'قد تشعرين بالتعب وضيق النفس وآلام الظهر مع كبر حجم البطن.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester3', 'اسألي طبيبك عن علامات بدء الولادة ومتى تتوجهين إلى المستشفى.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester3', 'جهّزي شنطة المستشفى والأوراق المطلوبة قبل الموعد المتوقع.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester3', 'يُنصح بالنوم على الجانب في الأشهر الأخيرة بدل النوم على الظهر.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('trimester3', 'جهّزي مكانًا آمنًا لنوم المولود وملابسه.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_emergency', 'نزيف مهبلي غزير.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_emergency', 'ألم شديد في البطن لا يهدأ.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_emergency', 'تشنجات أو فقدان الوعي.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_emergency', 'صعوبة شديدة في التنفس أو ألم في الصدر.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_emergency', 'صداع شديد مع اضطراب في الرؤية.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_doctor', 'نزول سائل من المهبل.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_doctor', 'انقباضات منتظمة قبل الأسبوع 37.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_doctor', 'نقص ملحوظ في حركة الجنين بعد أن اعتدتِ عليها.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_doctor', 'تورّم مفاجئ في الوجه أو اليدين.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_doctor', 'حرارة مرتفعة أو قشعريرة.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_doctor', 'قيء شديد ومستمر يمنعك من الأكل والشرب.', 6);
INSERT INTO mother_content (section, content, sort_order) VALUES ('pregnancy_doctor', 'ألم أو حرقة عند التبول.', 7);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_recovery', 'التعافي بعد الولادة يستغرق أسابيع، فامنحي جسدك وقتًا للراحة.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_recovery', 'نزول دم بعد الولادة أمر متوقع، ويقل تدريجيًا ويختلف من أم إلى أخرى.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_recovery', 'ارتاحي كلما نام الطفل، واطلبي المساعدة من أسرتك في أعمال المنزل.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_recovery', 'تناولي طعامًا متوازنًا واشربي سوائل كافية، خاصة إذا كنتِ ترضعين.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_recovery', 'اسألي طبيبك عن موعد زيارة المتابعة بعد الولادة وعن العناية بمكان الجرح إن وُجد.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_feeding', 'توصي منظمة الصحة العالمية بالرضاعة الطبيعية الحصرية في أول 6 أشهر.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_feeding', 'ابدئي الرضاعة في أقرب وقت بعد الولادة إن أمكن.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_feeding', 'اطلبي المساعدة من الممرضة أو استشارية الرضاعة إذا واجهتِ صعوبة.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_feeding', 'تابعي مع طبيب الأطفال زيادة وزن طفلك وعدد الحفاضات المبللة يوميًا.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_feeding', 'ألم شديد في الثدي أو احمرار معه حرارة يستدعي مراجعة الطبيب.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_normal', 'يشيع أن تشعري بتقلب المزاج والبكاء وسرعة الانفعال في الأيام الأولى بعد الولادة.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_normal', 'تبدأ هذه المشاعر عادة في الأيام الأولى وتزول خلال أسبوعين تقريبًا.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_normal', 'الراحة، والحديث مع من تثقين بهم، وطلب المساعدة في رعاية الطفل تخفف منها.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_doctor', 'حزن أو بكاء أو قلق مستمر لأكثر من أسبوعين.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_doctor', 'فقدان الاهتمام بما كنتِ تحبينه أو بطفلك.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_doctor', 'صعوبة شديدة في النوم أو الأكل.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_doctor', 'شعور شديد بالذنب أو بأنك لا تستطيعين رعاية طفلك.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_mood_doctor', 'قلق شديد أو نوبات هلع.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_doctor', 'حرارة 38 درجة أو أكثر.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_doctor', 'ألم أو تورّم أو احمرار في ساق واحدة.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_doctor', 'ألم شديد في البطن.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_doctor', 'إفرازات كريهة الرائحة، أو ألم متزايد في مكان الجرح.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_doctor', 'ألم في الثدي مع احمرار وحرارة.', 5);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_emergency', 'أفكار لإيذاء نفسك أو إيذاء طفلك.', 1);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_emergency', 'نزيف شديد يبلل أكثر من فوطة في الساعة.', 2);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_emergency', 'ألم في الصدر أو صعوبة في التنفس.', 3);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_emergency', 'تشنجات أو فقدان الوعي.', 4);
INSERT INTO mother_content (section, content, sort_order) VALUES ('postpartum_emergency', 'صداع شديد مستمر مع اضطراب في الرؤية.', 5);

-- Hospital bag checklist
INSERT INTO bag_items (category, name, sort_order) VALUES ('papers', 'بطاقة الرقم القومي', 1);
INSERT INTO bag_items (category, name, sort_order) VALUES ('papers', 'ملف متابعة الحمل والتحاليل والسونار', 2);
INSERT INTO bag_items (category, name, sort_order) VALUES ('papers', 'ورقة الحجز في المستشفى وتعليمات الطبيب', 3);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'ملابس مريحة للمستشفى', 4);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'ملابس داخلية مريحة', 5);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'فوط صحية خاصة بما بعد الولادة', 6);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'شبشب', 7);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'أدوات النظافة الشخصية', 8);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'حمّالة صدر مناسبة للرضاعة', 9);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'شاحن الهاتف', 10);
INSERT INTO bag_items (category, name, sort_order) VALUES ('mother', 'ماء ووجبة خفيفة', 11);
INSERT INTO bag_items (category, name, sort_order) VALUES ('baby', 'ملابس للمولود (من 2 إلى 3 قطع)', 12);
INSERT INTO bag_items (category, name, sort_order) VALUES ('baby', 'بطانية خفيفة', 13);
INSERT INTO bag_items (category, name, sort_order) VALUES ('baby', 'حفاضات', 14);
INSERT INTO bag_items (category, name, sort_order) VALUES ('baby', 'قبعة وجوارب صغيرة', 15);
INSERT INTO bag_items (category, name, sort_order) VALUES ('baby', 'مناديل مبللة للأطفال', 16);
