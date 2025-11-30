<?php
// التوكن مال البوت
$token = "f9LHodD0cOLBsJEjV2ObQnUjMhU7mkb1cpvBh3J95HG5kzOrKq50EImtuYeW_y0J84hFA4v-N2y_IUjcmG2uZg";

// قراءة بيانات الطلب من TamTam
$update = json_decode(file_get_contents("php://input"), true);

// تحقق إذا كانت رسالة واردة
if(isset($update['message'])) {
    $chat_id = $update['message']['chat']['id'];
    
    // نص الرد
    $text = "مرحبا بك!";
    
    // إرسال
