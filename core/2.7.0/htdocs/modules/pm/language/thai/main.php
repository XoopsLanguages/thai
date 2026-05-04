<?php
// 
// _LANGCODE: th
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team
//%%%%%%    File Name readpmsg.php     %%%%%
define('_PM_DELETED', 'ข้อความของคุณถูกลบแล้ว');
define('_PM_PRIVATEMESSAGE', 'ข้อความส่วนตัว');
define('_PM_INBOX', 'กล่องจดหมาย');
define('_PM_FROM', 'จาก');
define('_PM_YOUDONTHAVE', "คุณไม่มีข้อความส่วนตัว");
define('_PM_FROMC', 'จาก: ');
define('_PM_SENTC', 'ส่งเมื่อ: '); // The date of message sent
define('_PM_PROFILE', 'โปรไฟล์');
// %s is a username
define('_PM_PREVIOUS', 'ข้อความก่อนหน้า');
define('_PM_NEXT', 'ข้อความถัดไป');
//%%%%%%    File Name pmlite.php     %%%%%
define('_PM_SORRY', 'ขออภัย! คุณไม่ใช่ผู้ใช้ที่ลงทะเบียน');
define('_PM_REGISTERNOW', 'ลงทะเบียนเดี๋ยวนี้!');
define('_PM_GOBACK', 'กลับไป');
define('_PM_USERNOEXIST', "ผู้ใช้ที่เลือกไม่มีในฐานข้อมูล");
define('_PM_USERNOPERM', 'ผู้ใช้ที่เลือกไม่สามารถรับข้อความส่วนตัวได้');
define('_PM_PLZTRYAGAIN', 'กรุณาตรวจสอบชื่อและลองอีกครั้ง');
define('_PM_MESSAGEPOSTED', 'ข้อความของคุณถูกส่งแล้ว');
define('_PM_CLICKHERE', 'คุณสามารถคลิกที่นี่เพื่อดูข้อความส่วนตัวของคุณ');
define('_PM_ORCLOSEWINDOW', 'หรือคลิกที่นี่เพื่อปิดหน้าต่างนี้');
define('_PM_USERWROTE', '%s เขียนว่า:');
define('_PM_TO', 'ถึง: ');
define('_PM_SUBJECTC', 'หัวข้อ: ');
define('_PM_MESSAGEC', 'ข้อความ: ');
define('_PM_CLEAR', 'ล้าง');
define('_PM_CANCELSEND', 'ยกเลิกการส่ง');
define('_PM_SUBMIT', 'ส่ง');
define('_PM_SAVEINOUTBOX', 'บันทึกสำเนาในกล่องจดหมายออก?');
//%%%%%%    File Name viewpmsg.php     %%%%%
define('_PM_SUBJECT', 'หัวข้อ');
define('_PM_DATE', 'วันที่');
define('_PM_NOTREAD', 'ยังไม่ได้อ่าน');
define('_PM_SEND', 'ส่งข้อความใหม่');
define('_PM_DELETE', 'ลบ');
define('_PM_TOSAVE', 'ย้ายไปยัง Savebox');
define('_PM_UNSAVE', 'ย้ายออกจาก Savebox');
define('_PM_EMPTY', 'ล้าง');
define('_PM_REPLY', 'ตอบ');
define('_PM_PLZREG', 'กรุณาลงทะเบียนก่อนเพื่อส่งข้อความส่วนตัว!');
define('_PM_SAVED_PART', 'คุณได้รับอนุญาต %d ในกล่องบันทึกของคุณและคุณได้บันทึก %d ข้อความในครั้งนี้');
define('_PM_SAVED_ALL', 'ย้ายข้อความไปยัง Savebox แล้ว');
define('_PM_UNSAVED', 'ลบข้อความออกจาก Savebox แล้ว');
define('_PM_EMPTIED', 'กล่องถูกล้างแล้ว');
define('_PM_RUSUREEMPTY', 'คุณแน่ใจหรือไม่ว่าจะล้างกล่อง?');
define('_PM_SURE_TO_DELETE', 'คุณแน่ใจหรือไม่ว่าจะลบข้อความเหล่านี้?');
define('_PM_ONLINE', 'ออนไลน์');
define('_PM_OUTBOX', 'กล่องส่งออก');
define('_PM_SAVEBOX', 'กล่องบันทึก');
define('_PM_SAVE', 'บันทึก');
//WANISYS.NET PM HACK1.5
define('_PM_เรียงลำดับ', 'SORT');
define('_PM_สั่งซื้อ', 'ORDER');
define('_PM_TIME', 'วันที่โพสต์');
define('_PM_ASC', 'ASC');
define('_PM_DESC', 'DESC');
define('_PM_LIMIT', 'PM ต่อเพจ');
define('_PM_BACKTOBOX', 'กลับไปที่กล่อง');
define('_PM_SORTSUBMIT', 'ส่ง');
define('_PM_PREVIOUSP', 'ก่อนหน้า');
define('_PM_NEXTP', 'ถัดไป');
define('_PM_MAILNOTIFY', "%s-คุณได้รับ PM ใหม่จาก %s");
define('_PM_MAILMESSAGE', "สวัสดี!
A PM ใหม่มาถึงแล้ว %s

ชื่อของ PM คือ
%s

คุณสามารถดู PM ได้ที่นี่
%s

-----------
คุณได้รับข้อความนี้เนื่องจากคุณเลือกที่จะรับการแจ้งเตือนเมื่อคุณได้รับ PM ใหม่

คุณสามารถเปลี่ยน PM-Config
%s

โปรดอย่าตอบกลับข้อความนี้

---
ขอแสดงความนับถือ
%s
%s
%s");
define('_PM_EMAIL', 'ส่งต่อไปยังอีเมล');
define('_PM_EMAIL_DESC', 'Dear %s, this is a message transferred from your account at ' . $GLOBALS['xoopsConfig']['sitename']);
define('_PM_EMAIL_FROM', 'จาก %s');
define('_PM_EMAIL_TO', 'ถึง %s');
define('_PM_EMAIL_SUBJECT', '[ข้อความ]%s');
define('_PM_EMAIL_MESSAGE', 'เนื้อหาข้อความ');
define('_PM_ACTION_DONE', 'ดำเนินการเรียบร้อยแล้ว');
define('_PM_ACTION_ERROR', 'การดำเนินการล้มเหลว');
//XOOPS 2.5.2
define('_PM_READ', 'อ่านแล้ว');
define('_PM_SUBJECT_ICONS', 'ไอคอนหัวเรื่อง:');
