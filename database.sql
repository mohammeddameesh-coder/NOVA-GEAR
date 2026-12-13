-- NOVA GEAR v2.0 — CLEAN MODERN INSTALL
-- WARNING: importing this file drops and recreates the novagear database.
-- Back up any existing orders/messages before importing.

SET FOREIGN_KEY_CHECKS = 0;
DROP DATABASE IF EXISTS novagear;
CREATE DATABASE novagear CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE novagear;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  slug VARCHAR(80) NOT NULL,
  subtitle VARCHAR(160) NOT NULL DEFAULT '',
  image VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  brand VARCHAR(60) NOT NULL DEFAULT 'NOVA GEAR',
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  old_price DECIMAL(10,2) DEFAULT NULL,
  badge VARCHAR(40) DEFAULT NULL,
  rating DECIMAL(2,1) NOT NULL DEFAULT 4.8,
  stock INT UNSIGNED NOT NULL DEFAULT 15,
  specs VARCHAR(500) NOT NULL DEFAULT '',
  description VARCHAR(500) NOT NULL,
  image VARCHAR(500) NOT NULL,
  fallback_image VARCHAR(100) NOT NULL,
  media_style ENUM('dark','light','cover') NOT NULL DEFAULT 'dark',
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  INDEX idx_products_category (category_id),
  INDEX idx_products_price (price),
  INDEX idx_products_featured (is_featured),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3NF Normalized Order Header Table
CREATE TABLE orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  address VARCHAR(300) NOT NULL,
  total_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_orders_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3NF Normalized Order Line Items Table
CREATE TABLE order_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  quantity SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  unit_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  line_total DECIMAL(10,2) NOT NULL DEFAULT 0,
  INDEX idx_order_items_order (order_id),
  INDEX idx_order_items_product (product_id),
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  subject VARCHAR(150) DEFAULT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================
-- CATEGORIES (6 Balanced Collections)
-- ==========================================
INSERT INTO categories (id, name, slug, subtitle, image) VALUES
(1, 'سماعات', 'headsets', 'صوت محيطي احترافي وميكروفونات نقية', 'product-31-hyperx-cloud-3-wireless.jpg'),
(2, 'كيبوردات', 'keyboards', 'مفاتيح ميكانيكية سريعة وإضاءة Chroma RGB', 'product-08-razer-blackwidow-v4-pro.jpg'),
(3, 'قطع الكمبيوتر', 'pc-parts', 'كروت شاشة، معالجات، رامات، وتبريد مائي', 'product-15-gskill-ddr4-rgb.jpg'),
(4, 'بلايستيشن', 'playstation', 'أجهزة PS5 Slim ووحدات DualSense الأصلية', 'product-19-playstation-5-slim-disc.jpg'),
(5, 'ألعاب', 'games', 'أقوى عناوين PS5 وPS4 الأصلية', 'product-25-gta-v-ps5.jpg'),
(6, 'تجهيزات الست أب والبث', 'setup-streaming', 'شاشات، ماوسات، ومعدات صنّاع المحتوى', 'product-37-msi-mag-27-qhd.jpg');

-- ==========================================
-- PRODUCTS (40 Products · 100% Local Assets)
-- ==========================================

-- 1. سماعات (8 products)
INSERT INTO products (id, category_id, name, brand, price, old_price, badge, rating, stock, specs, description, image, fallback_image, media_style, is_featured) VALUES
(1, 1, 'سماعة HAVIT H2035U RGB', 'HAVIT', 950, 1150, 'خصم', 4.6, 22, 'مكبرات 50mm|صوت محيطي 7.1|إضاءة RGB|توصيل USB', 'سماعة ألعاب USB بإضاءة RGB أنيقة ومكبرات صوت 50mm تمنحك صوتًا محيطيًا افتراضيًا 7.1 وراحة عالية لساعات اللعب الطويلة.', 'product-01-havit-h2035u.jpg', 'product-1.svg', 'light', 0),
(2, 1, 'سماعة HAVIT HV-H2232D RGB', 'HAVIT', 1150, NULL, NULL, 4.5, 18, 'وسادات ميموري فوم|إضاءة RGB|USB + 3.5mm|عزل ضوضاء', 'سماعة ألعاب مريحة باللون الأبيض بوسادات أذن ناعمة وإضاءة RGB متدرجة وتوافق واسع عبر منفذي USB و3.5mm.', 'product-02-havit-headset-white-rgb.jpg', 'product-2.svg', 'light', 0),
(3, 1, 'سماعة HAVIT H2022U 7.1', 'HAVIT', 1390, NULL, NULL, 4.7, 15, 'مكبرات 50mm|توصيل USB|تصميم خفيف|ميكروفون مرن', 'سماعة ألعاب USB بتصميم أحمر وأسود جريء ومكبرات صوت 50mm لصوت جهوري عميق ووضوح ممتاز داخل المباريات.', 'product-03-havit-headset-red-black.jpg', 'product-3.svg', 'light', 0),
(4, 1, 'سماعة HAVIT H2030F Pro', 'HAVIT', 1650, NULL, NULL, 4.7, 14, 'منفذ 3.5mm|ميكروفون قابل للفصل|إطار معدني|متعددة المنصات', 'سماعة ألعاب سلكية 3.5mm متوافقة مع الكمبيوتر والبلايستيشن بميكروفون قابل للفصل وهيكل متين للاستخدام اليومي.', 'product-04-havit-headset-black-red.jpg', 'product-4.svg', 'light', 0),
(5, 1, 'سماعة HAVIT H2031D Studio', 'HAVIT', 1850, 2100, 'محدّث', 4.8, 19, 'حلقة LED سماوية|كابل مضفر 3.5mm|وسادات قماشية|ميكروفون نقي', 'سماعة ألعاب بتصميم أسود مطفي فوق الأذن مع إضاءة حلقية هادئة وميكروفون مدمج بعزل ممتاز للضوضاء.', 'product-05-havit-h2031d-pro.jpg', 'product-5.svg', 'dark', 0),
(6, 1, 'سماعة HAVIT H2019U RGB', 'HAVIT', 2150, NULL, NULL, 4.6, 12, 'صوت 7.1 محيطي|وسادات كبيرة|تحكم بالكابل|USB', 'سماعة ألعاب USB بوسادات أذن كبيرة تغطي الأذن بالكامل وإضاءة RGB جذابة لتجربة غامرة في ألعاب التصويب.', 'product-06-havit-rgb-gaming-headset.jpg', 'product-6.svg', 'light', 0),
(7, 1, 'سماعة HyperX Cloud III Wireless', 'HyperX', 6450, 7200, 'الأكثر مبيعاً', 4.9, 10, 'بطارية 120 ساعة|لاسلكي 2.4GHz|DTS Spatial Audio|ميكروفون 10mm', 'سماعة احترافية لاسلكية من HyperX بإطار ألمنيوم فاخر وعمر بطارية استثنائي يصل إلى 120 ساعة مع صوت محيطي فائق الدقة.', 'product-31-hyperx-cloud-3-wireless.jpg', 'headphones.svg', 'dark', 1),
(8, 1, 'سماعة NOVA Studio Pro Wireless', 'NOVA GEAR', 5200, NULL, 'إصدار حصري', 4.9, 8, 'لاسلكي مزدوج + Bluetooth|حلقات RGB مزدوجة|عزل نشط ANC|شحن USB-C', 'سماعة NOVA GEAR الرائدة بتصميم مستقبلي فاخر وإضاءة حلقية أرجوانية وسماوية مع صوت استوديو نقي وزمن استجابة منخفض جدًا.', 'hero-nova-headset.jpg', 'headphones.svg', 'dark', 1),

-- 2. كيبوردات (6 products)
(9, 2, 'كيبورد Razer BlackWidow V3', 'Razer', 3850, NULL, NULL, 4.8, 16, 'مفاتيح Razer Green|Chroma RGB|هيكل ألمنيوم|مسند معصم', 'كيبورد ميكانيكية كاملة الحجم بمفاتيح Razer الدقيقة وإضاءة Chroma RGB القابلة للتخصيص لكل مفتاح.', 'product-07-razer-macro-keyboard.jpg', 'product-7.svg', 'dark', 0),
(10, 2, 'كيبورد Razer BlackWidow V4 Pro', 'Razer', 6950, 7800, 'الأكثر مبيعاً', 4.9, 9, 'قرص تحكم Command Dial|8 مفاتيح ماكرو|إضاءة سفلية RGB|مسند مغناطيسي', 'كيبورد ألعاب ميكانيكية فائقة من Razer مزودة بقرص تحكم مخصص ومفاتيح ماكرو وإضاءة RGB محيطية كاملة.', 'product-08-razer-blackwidow-v4-pro.jpg', 'product-8.svg', 'dark', 1),
(11, 2, 'كيبورد Razer BlackWidow V4 X Quartz', 'Razer', 4900, NULL, NULL, 4.7, 11, 'إصدار Quartz الوردي|6 مفاتيح ماكرو|Chroma RGB|بكرة صوت معدنية', 'كيبورد ميكانيكية بإصدار Quartz المميز مع مفاتيح ماكرو جانبية وإضاءة Razer Chroma RGB وتجربة كتابة سلسة.', 'product-09-razer-rgb-keyboard-pink.jpg', 'product-9.svg', 'light', 0),
(12, 2, 'كيبورد Razer Huntsman V3 Pro', 'Razer', 8400, NULL, 'احترافي', 5.0, 7, 'مفاتيح ضوئية Analog|وضع Rapid Trigger|أغطية PBT|بطولات Esports', 'كيبورد البطولات التنافسية بمفاتيح Razer الضوئية التناظرية مع ميزة Rapid Trigger لاستجابة فورية بالمللي ثانية.', 'product-10-razer-huntsman-v3-pro.jpg', 'product-10.svg', 'dark', 0),
(13, 2, 'كيبورد Razer Ornata V3', 'Razer', 2950, 3400, 'خصم', 4.6, 20, 'تصميم Low-Profile|مفاتيح Mecha-Membrane|10 مناطق RGB|مسند مريح', 'كيبورد ألعاب منخفضة الارتفاع تجمع بين نعومة المفاتيح الغشائية وإحساس النقر الميكانيكي مع إضاءة RGB جذابة.', 'product-11-razer-ornata-v3-x.jpg', 'product-11.svg', 'dark', 0),
(14, 2, 'كيبورد Razer BlackWidow V4 75%', 'Razer', 6200, NULL, 'جديد', 4.9, 10, 'حجم مدمج 75%|Hot-Swappable|مفاتيح Tactile|إضاءة جانبية RGB', 'كيبورد مدمجة بمقاس 75% تدعم تبديل المفاتيح السريع Hot-Swap مع عزل صوتي داخلي وتصميم أنيق يوفر مساحة للماوس.', 'product-12-razer-blackwidow-v4-75.jpg', 'product-12.svg', 'dark', 0),

-- 3. قطع الكمبيوتر (7 products)
(15, 3, 'معالج AMD Ryzen 5 5600', 'AMD', 6200, NULL, 'الأكثر مبيعاً', 4.9, 14, '6 أنوية / 12 مسار|تردد حتى 4.4GHz|مقبس AM4|مبرد Wraith مرفق', 'معالج مكتبي قوي من معمارية Zen 3 يقدم أداءً ممتازًا في الألعاب الحديثة وتعدد المهام مع استهلاك طاقة اقتصادي 65W.', 'product-13-amd-ryzen-cpu.jpg', 'product-13.svg', 'light', 0),
(16, 3, 'كارت شاشة PNY GeForce RTX 3060 12GB', 'PNY / NVIDIA', 16400, 17900, 'خصم', 4.8, 8, 'ذاكرة 12GB GDDR6|تتبع الأشعة Ray Tracing|تقنية DLSS|مروحتان تبريد', 'بطاقة رسومات NVIDIA RTX 3060 بذاكرة 12GB لتشغيل أحدث الألعاب بدقة 1080p و1440p وبرامج التصميم والمونتاج بسلاسة.', 'product-14-pny-geforce-rtx-3060.jpg', 'product-14.svg', 'light', 1),
(17, 3, 'ذاكرة G.SKILL Trident Z RGB 16GB DDR4', 'G.SKILL', 3150, NULL, 'جديد', 4.8, 25, 'طقم 2×8GB DDR4|سرعة 3600MHz|شريط RGB كامل|مشتت ألمنيوم', 'طقم ذاكرة ألعاب عالية السرعة بتردد 3600MHz ومشتت حراري من الألمنيوم المصقول مع شريط إضاءة RGB متزامن.', 'product-15-gskill-ddr4-rgb.jpg', 'product-15.svg', 'dark', 0),
(18, 3, 'قرص Samsung 980 NVMe SSD 1TB', 'Samsung', 3950, NULL, 'سريع جداً', 4.9, 20, 'سعة 1TB M.2 NVMe|قراءة 3500MB/s|PCIe 3.0|تحكم حراري ذكي', 'وحدة تخزين فائقة السرعة بصيغة M.2 NVMe تقلل زمن إقلاع النظام وتحميل الألعاب الضخمة إلى ثوانٍ معدودة.', 'product-16-samsung-980-nvme.jpg', 'product-16.svg', 'dark', 0),
(19, 3, 'لوحة أم ASUS Prime A520M-E', 'ASUS', 3600, NULL, NULL, 4.7, 13, 'مقبس AM4|حجم Micro-ATX|منفذ M.2 NVMe|حماية 5X Protection', 'لوحة أم موثوقة من سلسلة ASUS Prime تدعم معالجات AMD Ryzen مع منفذ M.2 سريع ونظام تبريد مستقر.', 'product-17.svg', 'product-17.svg', 'dark', 0),
(20, 3, 'مزود طاقة Elementum E2 550W', 'SilentiumPC', 2450, NULL, NULL, 4.6, 17, 'قدرة 550W حقيقية|كفاءة +80|مروحة 120mm هادئة|حماية كهربائية شاملة', 'مزود طاقة ATX بقدرة 550 واط يمنح تجميعتك طاقة مستقرة مع مروحة هادئة وحماية ضد زيادة الجهد والتيار.', 'product-18.svg', 'product-18.svg', 'dark', 0),
(21, 3, 'مبرد مائي NZXT Kraken 240 RGB LCD', 'NZXT', 7850, 8600, 'جديد', 4.9, 9, 'رادياتير 240mm|شاشة LCD للحرارة|مروحتان RGB|أنابيب مضفرة', 'مبرد مائي مغلق AIO برادياتير 240mm وشاشة رقمية تعرض درجة حرارة المعالج لحظيًا مع مروحتين بإضاءة حلقية RGB.', 'product-32-nzxt-kraken-240-rgb.jpg', 'pcparts.svg', 'dark', 1),

-- 4. بلايستيشن (8 products)
(22, 4, 'PlayStation 5 Slim Disc Edition', 'Sony', 34999, 37500, 'الأكثر مبيعاً', 5.0, 6, 'سعة 1TB SSD|قارئ أقراص 4K|دعم 120Hz|وحدة DualSense مرفقة', 'الإصدار النحيف من جهاز PlayStation 5 بقارئ أقراص مدمج وسعة تخزين 1 تيرابايت وتجربة ألعاب 4K فائقة السرعة.', 'product-19-playstation-5-slim-disc.jpg', 'product-19.svg', 'light', 1),
(23, 4, 'PlayStation 5 Slim Digital Edition', 'Sony', 31999, NULL, NULL, 4.9, 8, 'سعة 1TB SSD|نسخة رقمية بالكامل|دعم Ray Tracing|وحدة DualSense', 'النسخة الرقمية الأنيقة من PS5 Slim بحجم أصغر وتخزين SSD فائق السرعة لتحميل ألعابك مباشرة من متجر PlayStation.', 'product-20-playstation-5-bundle.jpg', 'product-20.svg', 'light', 0),
(24, 4, 'PS5 Slim Limited Gold Collector Bundle', 'Sony', 41500, NULL, 'إصدار محدود', 5.0, 3, 'تصميم ذهبي فني محدود|وحدة DualSense مطابقة|سعة 1TB|قارئ أقراص', 'إصدار جامع محدود ومميز من PlayStation 5 Slim بنقوش ذهبية فنية على الجهاز ووحدة التحكم DualSense.', 'extra-ps5-ghost-of-yotei-gold-bundle.jpg', 'product-19.svg', 'light', 0),
(25, 4, 'وحدة تحكم Sony DualSense White', 'Sony', 3950, NULL, NULL, 4.9, 25, 'اهتزاز لمسي Haptic|أزرار تكيفية Adaptive|ميكروفون مدمج|USB-C', 'وحدة التحكم اللاسلكية الرسمية لـ PS5 بتقنية ردود الفعل اللمسية والأزرار التكيفية التي تنقلك لقلب الحدث.', 'product-21-dualsense-white-controller.jpg', 'product-21.svg', 'light', 0),
(26, 4, 'وحدة تحكم Sony DualSense Edge Pro', 'Sony', 11900, NULL, 'احترافي', 4.9, 5, 'أزرار خلفية قابلة للبرمجة|وحدات أنالوج قابلة للتبديل|حقيبة حمل|ملفات تحكم', 'وحدة التحكم الاحترافية من سوني المخصصة للاعبين التنافسيين بخيارات تخصيص شاملة وأزرار خلفية معدنية.', 'product-22-dualsense-blue-controller.jpg', 'product-22.svg', 'light', 0),
(27, 4, 'وحدة تحكم DualSense Cobalt Blue', 'Sony', 4250, NULL, 'جديد', 4.8, 16, 'لون أزرق معدني|Haptic Feedback|بلوتوث لاسلكي|متوافقة مع PC وPS5', 'إصدار اللون الأزرق المعدني اللامع من وحدة التحكم DualSense بتصميم فاخر وتوافق كامل مع PS5 والكمبيوتر.', 'extra-dualsense-controller-blue-white.jpg', 'product-22.svg', 'light', 0),
(28, 4, 'قاعدة شحن DualSense الرسمية', 'Sony', 1450, NULL, NULL, 4.7, 20, 'تشحن وحدتين معًا|شحن سريع بالتثبيت|تصميم مطابق لـ PS5|توفير منافذ USB', 'قاعدة شحن سريعة وأنيقة تتيح شحن وحدتي تحكم DualSense في الوقت نفسه بسهولة دون شغل منافذ الجهاز.', 'product-23-dualsense-charging-station.jpg', 'product-23.svg', 'light', 0),
(29, 4, 'PlayStation Portal Remote Player', 'Sony', 13900, 15200, 'خصم', 4.8, 7, 'شاشة 8 بوصة Full HD|تردد 60Hz|أزرار DualSense كاملة|بث Wi-Fi منزلي', 'جهاز اللعب عن بُعد الرسمي من PlayStation بشاشة 8 بوصة ساطعة لتشغيل ألعاب PS5 في أي غرفة بالمنزل.', 'product-24-playstation-portal.jpg', 'product-24.svg', 'light', 0),

-- 5. ألعاب (6 products)
(30, 5, 'Grand Theft Auto V - PS5 Edition', 'Rockstar', 1550, NULL, 'الأكثر مبيعاً', 4.9, 30, 'دقة 4K 60fps|تتبع الأشعة|GTA Online مدمج|دعم DualSense', 'الإصدار المحسّن لجهاز PlayStation 5 برسوميات مطورة وسرعة تحميل فائقة وتجربة العالم المفتوح الأسطورية.', 'product-25-gta-v-ps5.jpg', 'product-25.svg', 'dark', 0),
(31, 5, 'Red Dead Redemption 2 - PS4', 'Rockstar', 1490, NULL, NULL, 5.0, 24, 'قصة ملحمية|عالم مفتوح ضخم|قرصين Blu-ray|تعمل على PS4 وPS5', 'واحدة من أعظم ألعاب القصة والعالم المفتوح في تاريخ الألعاب، بمغامرة سينمائية مذهلة في الغرب الأمريكي.', 'product-26-rdr2-ps4.jpg', 'product-26.svg', 'dark', 0),
(32, 5, 'God of War Ragnarök - PS5', 'Sony Santa Monica', 2250, 2600, 'خصم', 5.0, 18, 'نسخة PS5 الأصلية|دعم الترجمة العربية|4K HDR|صوت ثلاثي الأبعاد', 'انطلق مع كريتوس وأتريوس في رحلة أسطورية عبر العوالم التسعة برسوميات خلابة وأسلوب قتال ملحمي.', 'product-27-god-of-war-ragnarok-ps5.jpg', 'product-27.svg', 'cover', 0),
(33, 5, 'EA Sports FC 27 - PS4', 'EA Sports', 3650, NULL, 'جديد', 4.7, 22, 'طور Ultimate Team|أطوار Career محدثة|لعب جماعي أونلاين|دعم العربية', 'أحدث تجربة كرة قدم بواقعية عالية وتحديثات كاملة للفرق والبطولات العالمية مع أطوار اللعب التنافسية.', 'product-28-ea-sports-fc-27-ps4.jpg', 'product-28.svg', 'cover', 0),
(34, 5, 'Gran Turismo 7 - PS5', 'Polyphony Digital', 2490, NULL, NULL, 4.8, 15, 'أكثر من 400 سيارة|طقس ديناميكي|دعم PSVR2|4K 60fps', 'محاكي القيادة الواقعي الأبرز على PlayStation 5 بمئات السيارات الأسطورية وحلبات السباق العالمية.', 'product-29-gran-turismo-7-ps5.jpg', 'product-29.svg', 'cover', 0),
(35, 5, 'EA Sports UFC 5 - PS5', 'EA Sports', 1950, NULL, NULL, 4.7, 19, 'محرك Frostbite|نظام إصابات واقعي|60 إطار/ثانية|لعب أونلاين', 'تجربة الفنون القتالية المختلطة الأكثر واقعية برسوميات محرك Frostbite وحركات قتالية سلسة داخل الحلبة.', 'product-30-ufc-5-ps5.jpg', 'product-30.svg', 'dark', 0),

-- 6. تجهيزات الست أب والبث (5 brand-new products!)
(36, 6, 'ماوس Logitech G Pro X Superlight 2', 'Logitech G', 6800, 7500, 'جديد', 5.0, 11, 'وزن خفيف 60 جرام|مستشعر HERO 2 32K|لاسلكي LIGHTSPEED|بطارية 95 ساعة', 'الماوس اللاسلكي المفضل لدى محترفي الرياضات الإلكترونية بوزن فائق الخفة ومستشعر فائق الدقة دون أي تأخير.', 'product-35-logitech-superlight-2.jpg', 'setup.svg', 'dark', 1),
(37, 6, 'ماوس باد SteelSeries QcK Prism XL RGB', 'SteelSeries', 2650, NULL, 'RGB', 4.8, 18, 'مقاس XL 900×300mm|إضاءة RGB محيطية 360°|سطح قماش دقيق|قاعدة مانعة للانزلاق', 'ماوس باد مكتبية واسعة تغطي الكيبورد والماوس مع شريط إضاءة ألياف ضوئية RGB يعطي مكتبك مظهرًا عصريًا.', 'product-36-steelseries-qck-prism-xl.jpg', 'setup.svg', 'dark', 0),
(38, 6, 'شاشة MSI MAG 27" 2K QHD 170Hz', 'MSI', 14900, 16500, 'الأكثر مبيعاً', 4.9, 7, 'مقاس 27 بوصة QHD|تردد 170Hz|استجابة 1ms Fast IPS|دعم G-Sync & HDR', 'شاشة ألعاب احترافية بدقة 2K QHD ومعدل تحديث 170Hz وحواف فائقة النحافة لألوان غنية وسلاسة مذهلة.', 'product-37-msi-mag-27-qhd.jpg', 'setup.svg', 'dark', 1),
(39, 6, 'ميكروفون HyperX QuadCast S RGB', 'HyperX', 7400, NULL, 'لصنّاع المحتوى', 4.9, 10, 'إضاءة RGB ديناميكية|حامل مضاد للاهتزاز|4 أنماط تسجيل|كتم باللمس', 'ميكروفون USB احترافي للبث المباشر والبودكاست مزود بحامل صدمات مدمج وإضاءة RGB خلابة وزر كتم سريع باللمس.', 'product-38-hyperx-quadcast-s-rgb.jpg', 'setup.svg', 'dark', 0),
(40, 6, 'وحدة تحكم Elgato Stream Deck MK.2', 'Elgato', 8200, NULL, 'جديد', 4.9, 9, '15 مفتاح LCD قابل للتخصيص|توافق OBS وTwitch|حامل مكتبي مائل|USB-C', 'لوحة تحكم احترافية لصنّاع المحتوى بـ 15 مفتاح شاشة LCD لتبديل المشاهد والتحكم بالصوت والإضاءة بضغطة واحدة.', 'product-39-elgato-stream-deck-mk2.jpg', 'setup.svg', 'dark', 0);
