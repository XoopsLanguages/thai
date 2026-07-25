<?php
/**
 * DebugBar Module - Main Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              trabis <lusopoemas@gmail.com>
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: th

define('_MD_DEBUGBAR_DEBUG', 'ดีบัก');
define('_MD_DEBUGBAR_INCLUDED_FILES', 'ไฟล์ที่รวม');
define('_MD_DEBUGBAR_PHP_VERSION', 'เวอร์ชัน PHP');
define('_MD_DEBUGBAR_NONE', 'ไม่มี');
define('_MD_DEBUGBAR_ERRORS', 'ข้อผิดพลาด');
define('_MD_DEBUGBAR_DEPRECATED', 'เลิกใช้แล้ว');
define('_MD_DEBUGBAR_QUERIES', 'คิวรี');
define('_MD_DEBUGBAR_BLOCKS', 'บล็อก');
define('_MD_DEBUGBAR_EXTRA', 'เพิ่มเติม');
define('_MD_DEBUGBAR_TIMERS', 'ตัวจับเวลา');
define('_MD_DEBUGBAR_TIMETOLOAD', '%s ใช้เวลา %s วินาทีในการโหลด');
define('_MD_DEBUGBAR_TOTAL', 'รวม');
define('_MD_DEBUGBAR_NOT_CACHED', 'ไม่ได้แคช');
define('_MD_DEBUGBAR_CACHED', 'แคชแล้ว (สร้างใหม่ทุก %s วินาที)');

// Value display labels (Smarty/DebugBar panels)
define('_MD_DEBUGBAR_EMPTY_STRING', '(สตริงว่าง)');
define('_MD_DEBUGBAR_NULL', 'NULL');
define('_MD_DEBUGBAR_BOOL_TRUE', 'บูลจริงครับ');
define('_MD_DEBUGBAR_BOOL_FALSE', 'บูลเป็นเท็จ');

// Extra panel labels
define('_MD_DEBUGBAR_DATABASE_QUERIES', 'คิวรีฐานข้อมูล');
define('_MD_DEBUGBAR_MEMORY_USAGE', 'การใช้หน่วยความจำ');
define('_MD_DEBUGBAR_QUERY_SUMMARY', '%d แบบสอบถาม');
define('_MD_DEBUGBAR_QUERY_DUPLICATES', '(%d ซ้ำกัน)');
define('_MD_DEBUGBAR_BYTES', '%s ไบต์');
define('_MD_DEBUGBAR_DB_VERSION', 'เวอร์ชั่น %s');

// Query error formatting
define('_MD_DEBUGBAR_QUERY_ERROR', '-- หมายเลขข้อผิดพลาด: %s ข้อความแสดงข้อผิดพลาด: %s');
define('_MD_DEBUGBAR_QUERY_ERROR_RAY', "
-- ข้อผิดพลาด #%s: %s");

// Ray labels
define('_MD_DEBUGBAR_RAY_EXCEPTION', 'ข้อยกเว้น');
define('_MD_DEBUGBAR_RAY_QUERY', 'สอบถาม #%d');
define('_MD_DEBUGBAR_RAY_DUP', '[ซ้ำ x%d]');
define('_MD_DEBUGBAR_RAY_SLOW', 'ช้ามาก');
define('_MD_DEBUGBAR_RAY_BLOCK_CACHED', 'บล็อก (แคช %ds)');
define('_MD_DEBUGBAR_RAY_BLOCK_NOT_CACHED', 'บล็อก (ไม่แคช)');
define('_MD_DEBUGBAR_RAY_DUMP', 'ดัมพ์');
define('_MD_DEBUGBAR_RAY_TEMPLATE_CONTEXT', 'บริบทเทมเพลต');
define('_MD_DEBUGBAR_RAY_NO_VARS', '(ไม่มีตัวแปรเทมเพลต)');
define('_MD_DEBUGBAR_RAY_VARS_COUNT', '%s (%d วาร์ส)');

// Install error messages
define('_MD_DEBUGBAR_ERR_DIR_CREATE', 'ไดเร็กทอรี "modules/debugbar/%s" ไม่ได้ถูกสร้างขึ้น');
define('_MD_DEBUGBAR_ERR_DIR_COPY', 'ไม่สามารถสร้างไดเร็กทอรี "%s" ระหว่างการคัดลอกเนื้อหา');
