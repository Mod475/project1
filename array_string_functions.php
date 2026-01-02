<?php
/**
 * مشروع دوال المصفوفات والنصوص في PHP
 * إعداد: [محمد جلال قاسم عبداللة المرشدي]
 * 
 * تكليف الدكتور إبراهيم الشامي
 */

echo "=== مشروع دوال المصفوفات والنصوص في PHP ===\n\n";



echo "🔸🔸🔸 دوال المصفوفات 🔸🔸🔸\n\n";


echo "1. دالة array() - إنشاء مصفوفة:\n";

$fruits = array("تفاح", "موز", "برتقال");
print_r($fruits);
echo "\n";


echo "2. دالة count() - عدد العناصر:\n";
echo "عدد الفواكه: " . count($fruits) . "\n\n";


echo "3. دالة array_push() - إضافة عنصر:\n";
array_push($fruits, "فراولة", "عنب");
print_r($fruits);
echo "\n";



echo "4. دالة array_pop() - إزالة آخر عنصر:\n";
$lastFruit = array_pop($fruits);
echo "تمت إزالة: $lastFruit\n";
print_r($fruits);
echo "\n";


echo "5. دالة array_shift() - إزالة أول عنصر:\n";
$firstFruit = array_shift($fruits);
echo "تمت إزالة: $firstFruit\n";
print_r($fruits);
echo "\n";



echo "6. دالة array_unshift() - إضافة عنصر في البداية:\n";
array_unshift($fruits, "مانجو");
print_r($fruits);
echo "\n";



echo "7. دالة array_merge() - دمج مصفوفات:\n";
$moreFruits = array("كيوي", "أناناس");
$allFruits = array_merge($fruits, $moreFruits);
print_r($allFruits);
echo "\n";


echo "8. دالة array_slice() - استخراج جزء:\n";
$slice = array_slice($allFruits, 1, 3);
print_r($slice);
echo "\n";


echo "9. دالة array_splice() - إزالة واستبدال:\n";
$colors = array("أحمر", "أخضر", "أزرق", "أصفر");
array_splice($colors, 1, 2, array("أسود", "أبيض"));
print_r($colors);
echo "\n";



echo "10. دالة array_key_exists() - التحقق من المفتاح:\n";
$student = array("اسم" => "أحمد", "عمر" => 20, "تخصص" => "حاسوب");
if (array_key_exists("عمر", $student)) {
    echo "المفتاح 'عمر' موجود في المصفوفة\n";
}
echo "\n";



echo "11. دالة array_keys() - الحصول على المفاتيح:\n";
$keys = array_keys($student);
print_r($keys);
echo "\n";


echo "12. دالة array_values() - الحصول على القيم:\n";
$values = array_values($student);
print_r($values);
echo "\n";

 

echo "13. دالة in_array() - البحث عن قيمة:\n";
if (in_array("أحمد", $student)) {
    echo "الاسم أحمد موجود في المصفوفة\n";
}
echo "\n";

echo "14. دالة array_search() - البحث وإرجاع المفتاح:\n";
$key = array_search("حاسوب", $student);
echo "تخصص الطالب موجود في المفتاح: $key\n\n";


echo "15. دالة sort() - ترتيب تصاعدي:\n";
$numbers = array(5, 3, 8, 1, 9);
sort($numbers);
print_r($numbers);
echo "\n";


echo "16. دالة rsort() - ترتيب تنازلي:\n";
rsort($numbers);
print_r($numbers);
echo "\n";


echo "17. دالة asort() - ترتيب حسب القيمة:\n";
$ages = array("أحمد" => 25, "خالد" => 20, "سارة" => 22);
asort($ages);
print_r($ages);
echo "\n";


echo "18. دالة ksort() - ترتيب حسب المفتاح:\n";
ksort($ages);
print_r($ages);
echo "\n";


echo "19. دالة array_reverse() - عكس الترتيب:\n";
$reversed = array_reverse($fruits);
print_r($reversed);
echo "\n";


echo "20. دالة array_unique() - إزالة المكررات:\n";
$duplicates = array("تفاح", "موز", "تفاح", "برتقال", "موز");
$unique = array_unique($duplicates);
print_r($unique);
echo "\n";


echo "21. دالة array_sum() - جمع العناصر:\n";
$scores = array(85, 90, 78, 92, 88);
$total = array_sum($scores);
echo "مجموع الدرجات: $total\n\n";


echo "22. دالة array_product() - ضرب العناصر:\n";
$factors = array(2, 3, 4);
$product = array_product($factors);
echo "حاصل ضرب الأعداد: $product\n\n";


echo "23. دالة array_rand() - عنصر عشوائي:\n";
$randomKey = array_rand($fruits);
echo "فاكهة عشوائية: " . $fruits[$randomKey] . "\n\n";


echo "24. دالة shuffle() - خلط العناصر:\n";
$cards = array("أساس", "ملك", "ملكة", "جندي");
shuffle($cards);
print_r($cards);
echo "\n";


echo "25. دالة array_map() - تطبيق دالة على العناصر:\n";
function square($n) {
    return $n * $n;
}
$nums = array(1, 2, 3, 4, 5);
$squared = array_map("square", $nums);
print_r($squared);
echo "\n";


echo "26. دالة array_filter() - تصفية المصفوفة:\n";
function isEven($n) {
    return $n % 2 == 0;
}
$filtered = array_filter($nums, "isEven");
print_r($filtered);
echo "\n";


echo "27. دالة array_reduce() - تخفيض المصفوفة:\n";
function sum($carry, $item) {
    return $carry + $item;
}
$sum = array_reduce($nums, "sum", 0);
echo "مجموع الأعداد: $sum\n\n";




echo "28. دالة array_column() - استخراج عمود:\n";
$students = array(
    array("id" => 1, "name" => "أحمد", "grade" => 85),
    array("id" => 2, "name" => "سارة", "grade" => 92),
    array("id" => 3, "name" => "خالد", "grade" => 78)
);
$names = array_column($students, 'name');
print_r($names);
echo "\n";



echo "29. دالة array_combine() - دمج مصفوفتين:\n";
$keysArray = array("أ", "ب", "ج");
$valuesArray = array("تفاح", "موز", "برتقال");
$combined = array_combine($keysArray, $valuesArray);
print_r($combined);
echo "\n";




echo "30. دالة array_fill() - ملء مصفوفة:\n";
$filled = array_fill(0, 5, "قيمة افتراضية");
print_r($filled);
echo "\n";




echo "\n🔸🔸🔸 دوال النصوص 🔸🔸🔸\n\n";



echo "1. دالة strlen() - طول النص:\n";
$text = "مرحباً بالعالم";
echo "طول النص: " . strlen($text) . " حرف\n\n";



echo "2. دالة mb_strlen() - طول النص (دعم عربي):\n";
echo "طول النص العربي: " . mb_strlen($text, 'UTF-8') . " حرف\n\n";



echo "3. دالة str_word_count() - عدد الكلمات:\n";
$englishText = "Hello world from PHP";
echo "عدد الكلمات: " . str_word_count($englishText) . "\n\n";



echo "4. دالة strrev() - عكس النص:\n";
echo "النص المعكوس: " . strrev($englishText) . "\n\n";


echo "5. دالة strpos() - البحث في النص:\n";
$position = strpos($englishText, "world");
echo "كلمة 'world' تبدأ في الموضع: $position\n\n";



echo "6. دالة stripos() - البحث (دون مراعاة حالة الحرف):\n";
$position = stripos($englishText, "PHP");
echo "كلمة 'PHP' تبدأ في الموضع: $position\n\n";



echo "7. دالة str_replace() - استبدال النص:\n";
$newText = str_replace("world", "universe", $englishText);
echo "النص بعد الاستبدال: $newText\n\n";



echo "8. دالة str_ireplace() - استبدال النص (دون مراعاة حالة الحرف):\n";
$newText = str_ireplace("php", "JavaScript", $englishText);
echo "النص بعد الاستبدال: $newText\n\n";



echo "9. دالة substr() - استخراج جزء من النص:\n";
$part = substr($englishText, 6, 5);
echo "الجزء المستخرج: $part\n\n";



echo "10. دالة mb_substr() - استخراج جزء من النص العربي:\n";
$arabicPart = mb_substr($text, 0, 7, 'UTF-8');
echo "الجزء المستخرج: $arabicPart\n\n";



echo "11. دالة strtolower() - تحويل إلى أحرف صغيرة:\n";
echo strtolower("HELLO WORLD") . "\n\n";



echo "12. دالة strtoupper() - تحويل إلى أحرف كبيرة:\n";
echo strtoupper("hello world") . "\n\n";



echo "13. دالة ucfirst() - تحويل أول حرف إلى كبير:\n";
echo ucfirst("hello world") . "\n\n";



echo "14. دالة ucwords() - تحويل أول حرف من كل كلمة:\n";
echo ucwords("hello world from php") . "\n\n";


echo "15. دالة trim() - إزالة المسافات:\n";
$spacedText = "   نص به مسافات   ";
echo "بدون trim: '$spacedText'\n";
echo "مع trim: '" . trim($spacedText) . "'\n\n";



echo "16. دالة ltrim() - إزالة المسافات من اليسار:\n";
echo "مع ltrim: '" . ltrim($spacedText) . "'\n\n";



echo "17. دالة rtrim() - إزالة المسافات من اليمين:\n";
echo "مع rtrim: '" . rtrim($spacedText) . "'\n\n";



echo "18. دالة nl2br() - تحويل الأسطر الجديدة:\n";
$multilineText = "سطر أول\nسطر ثاني\nسطر ثالث";
echo nl2br($multilineText) . "\n\n";



echo "19. دالة htmlspecialchars() - تحويل أحرف HTML:\n";
$htmlText = "<p>هذا فقرة & نص</p>";
echo htmlspecialchars($htmlText) . "\n\n";



echo "20. دالة htmlentities() - تحويل كيانات HTML:\n";
echo htmlentities($htmlText) . "\n\n";



echo "21. دالة strip_tags() - إزالة وسوم HTML:\n";
echo strip_tags($htmlText) . "\n\n";



echo "22. دالة str_repeat() - تكرار النص:\n";
echo str_repeat("PHP ", 5) . "\n\n";


echo "23. دالة str_pad() - حشو النص:\n";
echo str_pad("PHP", 10, "*", STR_PAD_BOTH) . "\n\n";




echo "24. دالة str_split() - تقسيم النص:\n";
$chars = str_split("Hello");
print_r($chars);
echo "\n";




echo "25. دالة explode() - تقسيم النص حسب محدد:\n";
$words = explode(" ", "PHP is a great language");
print_r($words);
echo "\n";


echo "26. دالة implode() - دمج مصفوفة إلى نص:\n";
$array = array("PHP", "JavaScript", "Python");
$languages = implode(", ", $array);
echo "اللغات: $languages\n\n";



echo "27. دالة strcmp() - مقارنة نصوص:\n";
$result = strcmp("Hello", "Hello");
echo "نتيجة المقارنة: $result (0 يعني متطابقة)\n\n";




echo "28. دالة strcasecmp() - مقارنة نصوص (دون مراعاة الحالة):\n";
$result = strcasecmp("Hello", "hello");
echo "نتيجة المقارنة: $result (0 يعني متطابقة)\n\n";



echo "29. دالة str_shuffle() - خلط أحرف النص:\n";
echo str_shuffle("ABCDEF") . "\n\n";




echo "30. دالة md5() - تشفير النص:\n";
echo "تشفير 'password': " . md5("password") . "\n\n";




echo "31. دالة sha1() - تشفير النص:\n";
echo "تشفير 'password': " . sha1("password") . "\n\n";




echo "32. دالة number_format() - تنسيق الأرقام:\n";
$number = 1234567.89;
echo "الرقم المنسق: " . number_format($number, 2, '.', ',') . "\n\n";



echo "33. دالة wordwrap() - لف النص:\n";
$longText = "هذا نص طويل جداً يجب تقسيمه إلى عدة أسطر حتى يسهل قراءته وعرضه بشكل صحيح.";
echo wordwrap($longText, 30, "<br>\n") . "\n\n";




echo "34. دالة strtok() - تقسيم النص إلى أجزاء:\n";
$string = "أحمد,خالد,سارة,فاطمة";
$token = strtok($string, ",");
while ($token !== false) {
    echo "$token\n";
    $token = strtok(",");
}
echo "\n";



echo "35. دالة parse_str() - تحليل النص:\n";
$query = "name=أحمد&age=25&city=الرياض";
parse_str($query, $output);
print_r($output);
echo "\n";



echo "\n🔸🔸🔸 مثال تطبيقي 🔸🔸🔸\n\n";



echo "مثال تطبيقي: نظام إدارة الطلاب\n";



$students = [
    ["id" => 1, "name" => "أحمد محمد", "grades" => [85, 90, 88]],
    ["id" => 2, "name" => "سارة خالد", "grades" => [92, 95, 89]],
    ["id" => 3, "name" => "خالد عبدالله", "grades" => [78, 82, 80]]
];


function calculateAverage($grades) {
    return array_sum($grades) / count($grades);
}



function classifyStudent($average) {
    if ($average >= 90) return "ممتاز";
    if ($average >= 80) return "جيد جداً";
    if ($average >= 70) return "جيد";
    return "مقبول";
}


foreach ($students as $student) {
    $average = calculateAverage($student['grades']);
    $classification = classifyStudent($average);
    
    $nameParts = explode(" ", $student['name']);
    $firstName = $nameParts[0];
    $lastName = end($nameParts);
    
    echo "الرقم: {$student['id']}\n";
    echo "الاسم: " . ucfirst($student['name']) . "\n";
    echo "الاسم الأول: $firstName\n";
    echo "اسم العائلة: $lastName\n";
    echo "الدرجات: " . implode(", ", $student['grades']) . "\n";
    echo "المعدل: " . number_format($average, 2) . "\n";
    echo "التصنيف: $classification\n";
    echo str_repeat("-", 40) . "\n";
}

echo "\n=== نهاية البرنامج ===\n";
?>