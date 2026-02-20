# YPC API Documentation

## Base URL

```
http://localhost/YPC/api
```

## Authentication

All endpoints (except `/api/me` without token) require:

- **Header**: `Authorization: Bearer {token}`
- **Method**: Use Laravel Sanctum tokens (generated after login)

## Available Roles

- **admin**: Full access to all resources
- **kepala_sekolah**: Academic & student management
- **guru**: Grade & attendance management
- **siswa**: View own grades & attendance
- **santri**: View health & payment records
- **orang_tua**: Monitor child's grades & payments

---

## AKADEMIK ENDPOINTS

### Jenjang (Grade Levels)

```
GET     /api/jenjang              - List all jenjang (paginated)
POST    /api/jenjang              - Create new jenjang
GET     /api/jenjang/{id}         - Get jenjang details
PUT     /api/jenjang/{id}         - Update jenjang
DELETE  /api/jenjang/{id}         - Delete jenjang
```

**Required Permission**: `manage_kelas`

### Kelas (Classes)

```
GET     /api/kelas                - List all classes
POST    /api/kelas                - Create new class
GET     /api/kelas/{id}           - Get class details (includes jenjang & rombel)
PUT     /api/kelas/{id}           - Update class
DELETE  /api/kelas/{id}           - Delete class
```

**Required Permission**: `manage_kelas`
**Validation**:

- nama (required, string)
- kode (required, unique)
- jenjang_id (required, exists in jenjang)

### Mapel (Subjects)

```
GET     /api/mapel                - List all subjects
POST    /api/mapel                - Create new subject
GET     /api/mapel/{id}           - Get subject details (includes jenjang, guru, nilai)
PUT     /api/mapel/{id}           - Update subject
DELETE  /api/mapel/{id}           - Delete subject
```

**Required Permission**: `manage_mapel`
**Validation**:

- nama (required, string)
- kode (required, unique)
- kkm (required, 0-100)
- jenjang_id (required, exists)

### Nilai (Grades)

```
GET     /api/nilai                - List all grades (paginated)
POST    /api/nilai                - Record new grade
GET     /api/nilai/{id}           - Get grade details
PUT     /api/nilai/{id}           - Update grade
DELETE  /api/nilai/{id}           - Delete grade
GET     /api/nilai/siswa/{siswaId} - Get all grades for specific student
```

**Required Permission**: `manage_nilai` (or `view_nilai` for custom filter)
**Validation**:

- siswa_id (required, exists)
- mapel_id (required, exists)
- jenis_nilai_id (required, exists)
- tahun_ajaran_id (required, exists)
- rombel_id (required, exists)
- nilai (required, 0-100, numeric)
- semester (required, 1 or 2)

### Absensi Sekolah (Attendance)

```
GET     /api/absensi              - List all attendance records
POST    /api/absensi              - Record attendance
GET     /api/absensi/{id}         - Get attendance details
PUT     /api/absensi/{id}         - Update attendance
DELETE  /api/absensi/{id}         - Delete attendance
GET     /api/absensi/siswa/{siswaId} - Get attendance for specific student
```

**Required Permission**: `manage_absensi`
**Validation**:

- siswa_id (required, exists)
- jadwal_mengajar_id (required, exists)
- tanggal (required, date)
- status (required, in: hadir/izin/sakit/alpha)
- keterangan (nullable, string)

### Student Self-Service (Students Only)

```
GET     /api/my-nilai             - View own grades
GET     /api/my-absensi           - View own attendance
```

**Role**: `siswa`

---

## KEUANGAN ENDPOINTS

### Jenis Tagihan (Invoice Types)

```
GET     /api/jenis-tagihan        - List all invoice types
POST    /api/jenis-tagihan        - Create invoice type
GET     /api/jenis-tagihan/{id}   - Get details
PUT     /api/jenis-tagihan/{id}   - Update type
DELETE  /api/jenis-tagihan/{id}   - Delete type
```

**Required Permission**: `manage_tagihan`
**Validation**:

- nama (required, unique)
- kategori (required)
- is_bulanan (required, boolean)

### Tarif Tagihan (Invoice Rates)

```
GET     /api/tarif-tagihan        - List all rates
POST    /api/tarif-tagihan        - Create rate
GET     /api/tarif-tagihan/{id}   - Get rate details
PUT     /api/tarif-tagihan/{id}   - Update rate
DELETE  /api/tarif-tagihan/{id}   - Delete rate
```

**Required Permission**: `manage_tagihan`
**Validation**:

- jenis_tagihan_id (required, exists)
- jenjang_id (required, exists)
- kelas_id (required, exists)
- nominal (required, min:0)
- berlaku_mulai (required, date)
- berlaku_sampai (required, date, after: berlaku_mulai)

### Tagihan (Invoices/Bills)

```
GET     /api/tagihan              - List all invoices (paginated)
POST    /api/tagihan              - Create invoice
GET     /api/tagihan/{id}         - Get invoice details
PUT     /api/tagihan/{id}         - Update invoice
DELETE  /api/tagihan/{id}         - Delete invoice
GET     /api/tagihan/subjek/{subjekId} - Get invoices for specific subject
```

**Required Permission**: `manage_tagihan` (or `view_tagihan` for filter)
**Auto-Calculated**: `total = nominal - diskon`
**Validation**:

- jenis_tagihan_id (required, exists)
- subjek_id (required, exists)
- periode (required, date)
- nominal (required, numeric)
- diskon (nullable, numeric)
- status (required, in: belum_bayar/lunas/dibatalkan)

### Pembayaran (Payments)

```
GET     /api/pembayaran           - List all payments (paginated)
POST    /api/pembayaran           - Record payment
GET     /api/pembayaran/{id}      - Get payment details
PUT     /api/pembayaran/{id}      - Update payment
DELETE  /api/pembayaran/{id}      - Delete payment
GET     /api/pembayaran/tagihan/{tagihanId} - Get all payments for invoice
```

**Required Permission**: `manage_pembayaran` (or `view_pembayaran` for filter)
**Smart Logic**:

- ✓ Validates payment doesn't exceed remaining invoice amount
- ✓ Auto-marks invoice as 'lunas' when fully paid
- ✓ Returns 422 error if overpayment attempted

**Validation**:

- tagihan_id (required, exists)
- tanggal_bayar (required, date)
- jumlah_bayar (required, numeric, min:0)
- metode_pembayaran (required, string)

### User Self-Service (Students/Parents/Santri)

```
GET     /api/my-tagihan           - View own invoices
GET     /api/my-pembayaran        - View own payments
```

**Role**: `siswa`, `santri`, `orang_tua`

---

## USER MANAGEMENT ENDPOINTS

### Users

```
GET     /api/users                - List all users (paginated)
GET     /api/users/{id}           - Get user details
POST    /api/users/{id}/assign-role - Assign role to user
GET     /api/roles                - List all roles with permissions
```

**Required Permission**: `manage_users` (Role: admin or kepala_sekolah)

### Current User

```
GET     /api/me                   - Get current authenticated user
```

**Required**: Valid authentication token

---

## EXAMPLE REQUESTS

### Get Grades for a Student

```bash
curl -H "Authorization: Bearer {token}" \
  http://localhost/YPC/api/nilai/siswa/1
```

### Record Student Attendance

```bash
curl -X POST \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "siswa_id": 1,
    "jadwal_mengajar_id": 1,
    "tanggal": "2026-02-15",
    "status": "hadir",
    "keterangan": null
  }' \
  http://localhost/YPC/api/absensi
```

### Record Payment for Invoice

```bash
curl -X POST \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "tagihan_id": 1,
    "tanggal_bayar": "2026-02-15",
    "jumlah_bayar": 500000,
    "metode_pembayaran": "bank_transfer"
  }' \
  http://localhost/YPC/api/pembayaran
```

### Get Payments for an Invoice

```bash
curl -H "Authorization: Bearer {token}" \
  http://localhost/YPC/api/pembayaran/tagihan/1
```

---

## ERROR RESPONSES

### 401 Unauthorized

- Missing or invalid token

```json
{
    "message": "Unauthenticated."
}
```

### 403 Forbidden

- Insufficient permissions or role

```json
{
    "message": "This action is unauthorized."
}
```

### 404 Not Found

- Resource doesn't exist

```json
{
    "error": "Resource not found"
}
```

### 422 Validation Error

- Invalid input data

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

### 422 Business Logic Error

- Payment validation failed

```json
{
    "message": "Payment exceeds total"
}
```

---

## RESPONSE FORMAT

All successful responses follow this structure:

```json
{
    "message": "Description of action",
    "data": {
        // Resource data or array of resources
    }
}
```

List responses are paginated:

```json
{
    "message": "List of resources",
    "data": [
        {
            /* item 1 */
        },
        {
            /* item 2 */
        }
    ],
    "links": {
        "first": "...",
        "last": "...",
        "next": "..."
    },
    "meta": {
        "current_page": 1,
        "total": 50
    }
}
```

---

## SEEDED TEST CREDENTIALS

**Admin User**

- Email: `admin@ypc.local`
- Password: `password123`
- Role: admin

_Use login endpoint to get authentication token_

---

## DATABASE STRUCTURE

**26 Migrations** have been run:

- Users, Roles, Permissions (Spatie)
- Jenjang, TahunAjaran, Kelas, Rombel
- Mapel, GuruMapel, JadwalMengajar
- Siswa, Santri, Guru, OrangTua, Alamat
- Nilai, JenisNilai, AbsensiSekolah
- Kesehatan
- JenisTagihan, TarifTagihan, Tagihan, Pembayaran
- SubjekKeuangan

All models include soft deletes (`deleted_at` timestamp).
