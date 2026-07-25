<?php
/**
 * DebugBar Module - Module Info Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: th

define('_MI_DEBUGBAR_NAME', 'DebugBar');
define('_MI_DEBUGBAR_DSC', 'การรายงานข้อผิดพลาดและการวิเคราะห์ประสิทธิภาพโดยใช้ PHP DebugBar');

define('_MI_DEBUGBAR_ENABLE', 'แสดง DebugBar');
define('_MI_DEBUGBAR_SMARTYDEBUG', 'เปิดใช้งาน Smarty Debug');
define('_MI_DEBUGBAR_FILESDEBUG', 'เปิดใช้งานแท็บไฟล์ที่รวม');
define('_MI_DEBUGBAR_FILESDEBUG_DSC', 'แสดงไฟล์ PHP ทั้งหมดที่โหลดในระหว่างคำขอ');
define('_MI_DEBUGBAR_SLOWQUERY', 'เกณฑ์คิวรีช้า (วินาที)');
define('_MI_DEBUGBAR_SLOWQUERY_DSC', 'คิวรีที่ช้ากว่านี้จะถูกเน้นด้วยสีแดง (เช่น 0.05 = 50ms)');

define('_MI_DEBUGBAR_QUERYMODE',      'การบันทึกคิวรี');
define('_MI_DEBUGBAR_QUERYMODE_DSC',  'คิวรีทั้งหมดหรือเฉพาะคิวรีช้าและข้อผิดพลาด');
define('_MI_DEBUGBAR_QUERYMODE_ALL',  'คิวรีทั้งหมด');
define('_MI_DEBUGBAR_QUERYMODE_SLOW', 'เฉพาะช้าและข้อผิดพลาด');

define('_MI_DEBUGBAR_RAY_ENABLE', 'เปิดใช้งานการรวม Ray');
define('_MI_DEBUGBAR_RAY_ENABLE_DSC', 'ส่งข้อมูลดีบักไปยังแอป Ray');

define('_MI_DEBUGBAR_ADMENU1', 'หน้าแรก');
define('_MI_DEBUGBAR_MENU_ABOUT', 'เกี่ยวกับ');

//Help
\define('_MI_DEBUGBAR_DIRNAME', basename(dirname(__DIR__, 2)));
\define('_MI_DEBUGBAR_HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
\define('_MI_DEBUGBAR_BACK_2_ADMIN', 'กลับไปที่การดูแล ');
\define('_MI_DEBUGBAR_OVERVIEW', 'ภาพรวม');

//help multipage
\define('_MI_DEBUGBAR_DISCLAIMER', 'ข้อจำกัดความรับผิดชอบ');
\define('_MI_DEBUGBAR_LICENSE', 'ใบอนุญาต');
\define('_MI_DEBUGBAR_SUPPORT', 'การสนับสนุน');
