## Identitas Mahasiswa

- Nama: Aan Mardiah
- NIM: 10241001
- Kelas: Pemrograman Lanjut A
- Program Studi: Sistem Informasi
- Minggu ke-: 7

---

 1. Builder Pattern - Validator Class 
Extend Validator.php dengan 6 validation rules baru:
 numeric() - Validasi angka (int/float)
 between($min, $max) - Nilai antara min-max
 in($array) - Nilai dalam whitelist array
 unique($table, $column, $exceptId) - Unique check di database
 confirmed($field) - Field sama dengan {field}_confirmation
 dateFormat($format) - Validasi format tanggal
 Deliverable: Validator digunakan minimal di 2 controller (Patients & Appointments)
 2. Factory Pattern - Multi-Entity A. AppointmentFactory  - Buat class dengan 5 methods:
 create(), createMany(), createForPatient(), createForDoctor(), createInRange()
 Data realistis: schedule weekday 08:00-17:00, duration 30-60 menit, valid patient/doctor
 IDs
 B. DoctorFactory  - Buat class dengan 4 methods:
 create(), createMany(), createBySpecialization(), createWithSchedule()
 Nama: "Dr. Ahmad, Sp.PD", Email: dr.firstname@hospital.com, Phone Indonesia
 :Update seed.php untuk seed 50 patients + 20 doctors + 100 appointments
 3. Week 6 Enhancement - Recycle Bin 
A. Auto-Delete  - Tambahkan method autoDeleteOld($days = 30) di Repository:
 Hard delete records yang deleted_at > 30 hari lalu
 Controller action + flash message berapa record terhapus
 B. Bulk Restore  - Implementasi bulk action:
 View: checkbox per row + "Select All" + button "Restore/Delete Selected"
 Repository: method restoreBulk($ids) dan forceDeleteBulk($ids)
 Controller: action dengan validasi array IDs
 4. Helper Classes (10%)
 A. Sanitizer Enhancement (6%) - Tambahkan 3 methods:
 phone($value) - Format +62-XXX-XXXX-XXXX
 name($value) - Capitalize, hapus angka/special chars
 alphanumeric($value) - Only letters & numbers
 B. DateHelper (4%) - Buat class baru dengan 5 methods:
 format($date, $format), age($birthdate), diffHuman($date),
 toMysql($date), isWeekend($date)
 CSRF Protection 
Implementasi Csrf.php di minimal 3 form (create/edit
 patients, create appointments)
 Verifikasi token di controller:
 Csrf::verifyOrFail($_POST['csrf_token'])
 Test attack: buat csrf-test.html external form tanpa token
 (harus ditolak 403)
 Screenshot token di inspect element + hasil tes

---

Saya menambahkan fitur fitur sesuai yang diminta oleh soal tanpa menghapus data yang sudah saya input sebelumnya, seperti data pemilik, lokas, dan produk pada Aan Mardiah dan annisa putri meyzahra. Namun di bagian data pemilik bella adalah hasil data yang baru saja saya tambahkan dan sesuai dengan fitur yang diminta.

![alt text](<Screenshot 2025-11-02 102431.png>)

![alt text](<Screenshot 2025-11-02 102445.png>)

![alt text](<Screenshot 2025-11-02 102525.png>)

![alt text](<Screenshot 2025-11-02 102531.png>)

![alt text](<Screenshot 2025-11-02 102535.png>)

![alt text](<Screenshot 2025-11-02 102555.png>)

![alt text](<Screenshot 2025-11-02 102600.png>)

![alt text](<Screenshot 2025-11-02 102620.png>)

![alt text](<Screenshot 2025-11-02 102626.png>)

![alt text](<Screenshot 2025-11-02 102659.png>)

![alt text](<Screenshot 2025-11-02 102715.png>)

![alt text](<Screenshot 2025-11-02 102737.png>)