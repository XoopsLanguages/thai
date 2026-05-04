xoopseditor มอบกลุ่มบรรณาธิการสำหรับ XOOPS

คู่มือผู้ใช้:

1 ตรวจสอบไฟล์ xoops_version.php ภายใต้ /xoopseditor/ เพื่อให้แน่ใจว่าใหม่กว่าไฟล์ปัจจุบันของคุณ

2 อัปโหลด /xoopseditor/ ไปที่ /XOOPS/class/ => /XOOPS/class/xoopseditor/:
  XOOPS/class/xoopseditor/dhtmlext
  XOOPS/class/xoopseditor/dhtmltextarea
  XOOPS/class/xoopseditor/fckeditor
  XOOPS/class/xoopseditor/koivi
  XOOPS/class/xoopseditor/textarea
  XOOPS/class/xoopseditor/tinymce

3 กำหนดค่ากำหนดตามความเหมาะสม
3.1 ./dhtmlext(ทุกบรรณาธิการ)/ภาษา/: สร้างไฟล์ภาษาท้องถิ่นของคุณตาม english.php
3.3 ./dhtmlext(ตัวแก้ไขทั้งหมด)/editor_registry.php: ตั้งค่าคอนฟิกูเรชันสำหรับตัวแก้ไข: ลำดับ - ลำดับการแสดงในกรณีที่มีการใช้การเลือกตัวแก้ไข, 0 สำหรับการปิดการใช้งาน; nohtml - ใช้งานได้กับไวยากรณ์ที่ไม่ใช่ html
3.3 ./FCKeditor/module/: คัดลอกไฟล์ไปยังโฟลเดอร์โมดูลในกรณีที่จำเป็นต้องมีสิทธิ์การอัปโหลดเฉพาะโมดูล พื้นที่เก็บข้อมูลและตัวเลือกตัวแก้ไข
3.3.1 ./FCKeditor/module/fckeditor.config.js: สำหรับตัวเลือกตัวแก้ไข โดยปกติคุณไม่จำเป็นต้องเปลี่ยนมัน
3.3.2 ./FCKeditor/module/fckeditor.connector.php: เพื่อระบุโฟลเดอร์สำหรับการเรียกดูไฟล์ (และการอัพโหลดที่เก็บข้อมูล) => XOOPS/uploads/XOOPS_FCK_FOLDER/ จำเป็นต้องสร้างโฟลเดอร์ด้วยตนเอง
3.3.3 ./FCKeditor/module/fckeditor.upload.php: ระบุการอนุญาตการอัพโหลดและการอัพโหลดที่เก็บข้อมูล
3.4 XOOPS/uploads/fckeditor/: เพื่อสร้างโฟลเดอร์หากเปิดใช้งาน FCKeditor ใช้สำหรับการอัพโหลดจากตำแหน่งที่ไม่ได้ระบุโฟลเดอร์อัพโหลด
3.5 ./tinymce/tinymce/jscripts/: ดาวน์โหลดไฟล์ภาษาท้องถิ่นของคุณจาก http://tinymce.moxiecode.com/language.php

4 ตรวจสอบชื่อไฟล์: สำหรับระบบที่คำนึงถึงชื่อไฟล์ ตรวจสอบให้แน่ใจว่าคุณมีชื่อไฟล์ที่ถูกต้องตามตัวอักษร กล่าวคือ "FCKeditor" ไม่เหมือนกับ "fckeditor"

5 ตรวจสอบ /xoopseditor/sampleform.inc.php เพื่อดูแนวทางการพัฒนา
