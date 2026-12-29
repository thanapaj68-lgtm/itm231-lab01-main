<?php
declare(strict_types=1);

// ปัญหาที่ 3 ค่าคอมมิชชันผิดขั้น
// เงื่อนไขของร้าน: ต่ำกว่า 50,000 ได้ 2% · ตั้งแต่ 50,000 ได้ 3% · ตั้งแต่ 100,000 ได้ 5%
// ไฟล์ตั้งต้น: โค้ดเดิมที่พนักงานยอด 100,000 บาทร้องเรียนว่าได้แค่ 3%

$sales = 100000.0;

if ($sales >= 50000) {
    $rate = 0.03;
} elseif ($sales >= 100000) {
    $rate = 0.05;
} else {
    $rate = 0.02;
}

echo "โค้ดเดิม: ยอดขาย " . number_format($sales, 2) . " ได้อัตรา " . ($rate * 100) . "%\n\n";

// อธิบาย: ทำไมยอด 100,000 ได้ 3%
// เพราะโปรแกรมตรวจสอบเงื่อนไขจากบนลงล่าง และหยุดทำงานทันทีเมื่อเจอเงื่อนไขแรกที่เป็นจริง
// เมื่อยอดขายเป็น 100,000 เงื่อนไขแรก ($sales >= 50000) เป็นจริงแล้ว จึงคืนค่า 0.03 (3%) และไม่เข้าไปเช็กเงื่อนไข >= 100000

// TODO 1: เขียนใหม่ด้วย if/elseif ที่เรียงเงื่อนไขถูก (เรียงจากมากไปน้อย)
function getRateIf(float $sales): float {
    if ($sales >= 100000) {
        return 0.05;
    } elseif ($sales >= 50000) {
        return 0.03;
    } else {
        return 0.02;
    }
}

// TODO 2: เขียนอีกแบบด้วย match (true) (PHP 8.0+)
function getRateMatch(float $sales): float {
    return match (true) {
        $sales >= 100000 => 0.05,
        $sales >= 50000  => 0.03,
        default          => 0.02,
    };
}

// TODO 3: ทดสอบทั้ง 2 แบบกับยอดเหล่านี้ แสดงอัตราและค่าคอมมิชชันด้วย number_format
$testSales = [49999.0, 50000.0, 100000.0];

echo "--- ทดสอบแบบ if/elseif ---\n";
foreach ($testSales as $amount) {
    $r = getRateIf($amount);
    $commission = $amount * $r;
    echo "ยอดขาย " . number_format($amount, 2)
        . " บาท | อัตรา " . number_format($r * 100, 0) . "%"
        . " | ค่าคอมมิชชัน " . number_format($commission, 2) . " บาท\n";
}

echo "\n--- ทดสอบแบบ match (true) ---\n";
foreach ($testSales as $amount) {
    $r = getRateMatch($amount);
    $commission = $amount * $r;
    echo "ยอดขาย " . number_format($amount, 2)
        . " บาท | อัตรา " . number_format($r * 100, 0) . "%"
        . " | ค่าคอมมิชชัน " . number_format($commission, 2) . " บาท\n";
}

// หมายเหตุ 2 บรรทัด: แบบใดอ่านง่ายกว่า เพราะอะไร
// แบบ match (true) อ่านง่ายกว่า เพราะโครงสร้างกระชับ เรียงเงื่อนไขและผลลัพธ์เป็นคู่ชัดเจนในบรรทัดเดียว
// นอกจากนี้ยังไม่ต้องเขียนคำสั่ง if/elseif หรือ return ซ้ำๆ ช่วยลดความผิดพลาดและเห็นภาพรวมของขั้นบันไดราคาได้ทันที