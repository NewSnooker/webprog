# W04 — Starter Code สำหรับนักศึกษา
เปิด XAMPP → Start Apache → คัดลอกโฟลเดอร์ W04 ไปที่ C:/xampp/htdocs/web-programming/ → เปิดโฟลเดอร์ด้วย VS Code → เปิด http://localhost/web-programming/W04/ ใน Browser (F12: Console / Network)
ไม่ต้องเปิด MySQL หรือใช้ npm. ไฟล์ HTML/CSS เตรียมไว้แล้ว เขียน JavaScript ตาม TODO และการสาธิต.

| สไลด์ | งาน |
|---|---|
| W01–W02 | เปิดโปรเจกต์ อ่าน FormData เป็น raw object |
| W03–W04 | validateProduct ตรวจช่องว่างก่อน Number และแสดง feedback |
| W05–W06 | GET, async/await, JSON, renderProducts (เตรียมให้แล้ว) |
| W07–W08 | POST, mapping name→title, quantity→stock, JSON.stringify |
| W09 | response.ok, try/catch/finally, loading, ทดสอบ error |
| W10 | ชื่อขั้นต่ำ 3 ตัวอักษร (CLO2) และแสดง HTTP status (CLO3) |

Local API เป็น PHP ที่ผู้สอนเตรียมให้ ไม่ต้องเรียน PHP ในบทนี้; GET คืนข้อมูลตัวอย่าง POST จำลอง 201 ไม่บันทึกจริง. ใช้ Local เป็นค่าเริ่มต้น และเลือก DummyJSON เพื่อทดลองอินเทอร์เน็ต. ทดสอบ 404 โดยเปลี่ยน endpoint local เป็น api/products.php?error=1 ชั่วคราว; Network Error ใช้ DevTools Offline หลังโหลดหน้า. คืนค่าหลังทดสอบ. ตรวจช่องจำนวนว่าง, -1, 2.5, ราคา 0, ชื่อช่องว่าง, ข้อมูลถูกต้อง. ตรวจว่า invalid ไม่มี POST ใน Network. ส่งโค้ด ภาพ GET/POST และ error พร้อมอธิบาย. CLO2=1, CLO3=2.
