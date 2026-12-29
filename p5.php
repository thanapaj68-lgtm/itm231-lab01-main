<?php
declare(strict_types=1);

// ปัญหาที่ 5 ใบแจ้งหนี้ครบกำหนดเมื่อไร
// ไฟล์ตั้งต้น: พนักงานนับวันด้วยมือและพิมพ์ข้อมูลเอง ให้โปรแกรมทำแทน

date_default_timezone_set('Asia/Bangkok');

$invoiceNo    = 42;
$invoiceDate  = '2027-01-15';
$creditDays   = 45;
$customerName = '  ร้านข้าวมันไก่ป้าแดง  ';

$thaiMonths = ['', 'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
               'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];

// ของเดิมที่พนักงานพิมพ์เอง
echo "=== ของเดิม ===\n";
echo "เลขที่: INV-42\n";
echo "ลูกค้า: $customerName\n";
echo "ครบกำหนด: 2 มีนาคม 2570\n\n";   // นับด้วยมือ

echo "=== ผลลัพธ์จากโปรแกรม ===\n";

// TODO 1: เลขที่เอกสาร INV-00042 ด้วย str_pad
$formattedNo = 'INV-' . str_pad((string)$invoiceNo, 5, '0', STR_PAD_LEFT);
echo "เลขที่: $formattedNo\n";

// TODO 2: ตัดช่องว่างชื่อลูกค้า แล้วตรวจว่าไม่เกิน 30 ตัวอักษรด้วย mb_strlen
$cleanCustomer = trim($customerName);
$nameLength    = mb_strlen($cleanCustomer, 'UTF-8');
$lengthStatus  = ($nameLength <= 30) ? 'ผ่าน (ไม่เกิน 30 ตัวอักษร)' : 'เกิน 30 ตัวอักษร';
echo "ลูกค้า: $cleanCustomer (ความยาว $nameLength ตัวอักษร - $lengthStatus)\n";

// TODO 3: หาวันครบกำหนดด้วย DateTimeImmutable และ modify
$issueDate = new DateTimeImmutable($invoiceDate);
$dueDate   = $issueDate->modify("+{$creditDays} days");

// TODO 4: แสดงวันที่ออกและวันครบกำหนดแบบไทย พ.ศ.
function formatThaiDate(DateTimeImmutable $date, array $thaiMonths): string {
    $day   = (int)$date->format('j');
    $month = (int)$date->format('n');
    $year  = (int)$date->format('Y') + 543;
    return "{$day} {$thaiMonths[$month]} {$year}";
}

echo "วันที่ออก: " . formatThaiDate($issueDate, $thaiMonths) . "\n";
echo "ครบกำหนด: " . formatThaiDate($dueDate, $thaiMonths) . " (เครดิต $creditDays วัน)\n";