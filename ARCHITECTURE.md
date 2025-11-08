# Architecture Documentation

## Arsitektur Aplikasi

```
Model → Repository → Service → Backend Controller (API) → Frontend Controller → View
```

## Alur Data Flow Lengkap

1. **Model** - Eloquent models untuk type hinting, relationships, dan helper methods
2. **Repository** - Database access menggunakan Query Builder (bukan Eloquent)
3. **Service** - Business logic dan koordinasi repositories
4. **Backend Controller (API)** - Handle API requests, return JSON responses
5. **API Routes** - Endpoint definitions untuk API
6. **Frontend Controller** - Handle SSR requests, call Services, return Inertia views
7. **View** - Vue.js components (Inertia.js) untuk UI rendering

## Struktur Direktori

```
app/
├── Models/                       # Layer 1: Eloquent Models
│   ├── User.php                  # Type hinting, relationships, helper methods
│   ├── Materi.php
│   ├── Kelas.php
│   ├── ProgresBelajar.php
│   ├── UserKelas.php
│   ├── Certificate.php
│   └── Tag.php
│
├── Repositories/                 # Layer 2: Repository Layer (Query Builder)
│   ├── BaseRepository.php        # Base class dengan CRUD dasar
│   ├── KelasRepository.php       # Database access untuk Kelas
│   ├── MateriRepository.php      # Database access untuk Materi
│   ├── ProgresBelajarRepository.php
│   ├── UserKelasRepository.php
│   ├── CertificateRepository.php
│   ├── UserRepository.php
│   └── TagRepository.php
│
├── Services/                     # Layer 3: Service Layer (Business Logic)
│   ├── Admin/
│   │   ├── MateriService.php     # Business logic untuk Admin Materi
│   │   └── UserService.php       # Business logic untuk Admin User
│   ├── KelasService.php          # Business logic untuk Kelas
│   ├── EnrollmentService.php     # Business logic untuk Enrollment
│   ├── ProgresBelajarService.php # Business logic untuk Progress
│   ├── CertificateService.php    # Business logic untuk Certificate
│   ├── MateriService.php         # Business logic untuk Materi (Frontend)
│   └── DashboardService.php      # Business logic untuk Dashboard
│
└── Http/
    └── Controllers/
        ├── Api/                  # Layer 4: Backend Controllers (API - JSON)
        │   ├── Admin/
        │   │   ├── KelasController.php        # API untuk Kelas management
        │   │   └── ProgresBelajarController.php # API untuk Progress (Admin)
        │   ├── EnrollmentController.php       # API untuk Enrollment
        │   ├── ProgresBelajarController.php   # API untuk Progress
        │   └── CertificateController.php      # API untuk Certificate
        │
        └── Frontend/             # Layer 6: Frontend Controllers (SSR - Inertia)
            ├── Admin/
            │   ├── MateriController.php       # SSR untuk Admin Materi
            │   └── UserController.php         # SSR untuk Admin User
            ├── DashboardController.php        # SSR untuk Dashboard
            ├── MateriController.php           # SSR untuk Materi display
            └── ProgresBelajarController.php   # SSR untuk Progress actions

routes/
├── api.php                       # Layer 5: API Routes (Backend Controllers)
│   └── Define API endpoints
│
└── web.php                       # Web Routes (Frontend Controllers)
    └── Define web/SSR endpoints

resources/
└── js/
    └── Pages/                    # Layer 7: Vue Components (Views)
        ├── Dashboard.vue
        ├── Materi/
        │   ├── Index.vue
        │   └── Show.vue
        ├── Admin/
        │   ├── Materi/
        │   │   ├── Index.vue
        │   │   ├── Create.vue
        │   │   └── Edit.vue
        │   └── User/
        │       ├── Index.vue
        │       └── Edit.vue
        └── ...
```

## Detailed Layer Explanation

### Layer 1: Model
**Lokasi**: `app/Models/`
**Tujuan**: 
- Type hinting untuk IDE support
- Relationships definition
- Helper methods (e.g., `isAdmin()`, `isPeserta()`)
- Accessors/Mutators
- Scopes (optional)

**Catatan**: 
- Models tidak digunakan untuk database operations di Repository
- Repository menggunakan Query Builder, bukan Eloquent
- Models hanya untuk type safety dan relationships

**Contoh**:
```php
class User extends Authenticatable
{
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }
}
```

### Layer 2: Repository
**Lokasi**: `app/Repositories/`
**Tujuan**: 
- Isolasi database access
- Menggunakan **Query Builder only** (bukan Eloquent)
- CRUD operations
- Complex queries
- Batch operations untuk optimasi

**Prinsip**:
- Hanya Query Builder
- Tidak menggunakan Eloquent
- Explicit queries
- Optimasi dengan batch loading

**Contoh**:
```php
class KelasRepository extends BaseRepository
{
    protected $table = 'kelas';
    
    public function getWithMateris(int $id)
    {
        // Query Builder only - no Eloquent
        $kelas = DB::table($this->table)
            ->where('id', $id)
            ->first();
            
        if (!$kelas) {
            return null;
        }
        
        $materis = DB::table('kelas_materi as km')
            ->join('materis as m', 'km.materi_id', '=', 'm.id')
            ->where('km.kelas_id', $id)
            ->select('m.id', 'm.title', 'm.slug')
            ->orderBy('km.order')
            ->get();
            
        $kelas->materis = $materis;
        return $kelas;
    }
}
```

### Layer 3: Service
**Lokasi**: `app/Services/`
**Tujuan**:
- Business logic
- Koordinasi multiple repositories
- Validation
- Transaction management
- Response formatting
- Error handling

**Prinsip**:
- Tidak mengakses database langsung
- Hanya melalui Repository
- Return array dengan format konsisten
- Handle transactions

**Contoh**:
```php
class EnrollmentService
{
    protected $userKelasRepository;
    protected $kelasRepository;
    protected $userRepository;
    
    public function __construct(
        UserKelasRepository $userKelasRepository,
        KelasRepository $kelasRepository,
        UserRepository $userRepository
    ) {
        $this->userKelasRepository = $userKelasRepository;
        $this->kelasRepository = $kelasRepository;
        $this->userRepository = $userRepository;
    }
    
    public function enroll(int $userId, int $kelasId): array
    {
        // Business logic
        $user = $this->userRepository->find($userId);
        
        if (!$user || $user->role !== 'peserta') {
            return [
                'success' => false,
                'message' => 'Hanya peserta yang dapat enroll',
            ];
        }
        
        // Check active enrollment
        $activeEnrollment = $this->userKelasRepository->getActiveEnrollment($userId);
        if ($activeEnrollment && $activeEnrollment->status !== 'completed') {
            return [
                'success' => false,
                'message' => 'Anda sedang mengikuti kelas lain',
            ];
        }
        
        // Create enrollment
        $enrollmentId = $this->userKelasRepository->createEnrollment($userId, $kelasId);
        
        return [
            'success' => true,
            'message' => 'Berhasil enroll ke kelas',
            'data' => $this->userKelasRepository->find($enrollmentId),
        ];
    }
}
```

### Layer 4: Backend Controller (API)
**Lokasi**: `app/Http/Controllers/Api/`
**Tujuan**:
- Handle API requests
- Return JSON responses
- Request validation
- Call Services (bukan Repository langsung)
- HTTP status codes

**Prinsip**:
- Hanya handle HTTP requests/responses
- Call Services, bukan Repository
- Return JSON format konsisten
- Proper validation

**Contoh**:
```php
class Api\EnrollmentController extends Controller
{
    protected $enrollmentService;
    
    public function __construct(EnrollmentService $enrollmentService)
    {
        $this->enrollmentService = $enrollmentService;
    }
    
    public function enroll(Request $request): JsonResponse
    {
        // Validation
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
        ]);
        
        // Call Service
        $result = $this->enrollmentService->enroll(Auth::id(), $validated['kelas_id']);
        
        // Return JSON
        $statusCode = $result['success'] ? 201 : 400;
        return response()->json($result, $statusCode);
    }
}
```

### Layer 5: API Routes
**Lokasi**: `routes/api.php`
**Tujuan**:
- Define API endpoints
- Apply middleware
- Route to Backend Controllers

**Contoh**:
```php
Route::middleware('auth')->group(function () {
    Route::prefix('enrollment')->group(function () {
        Route::get('/available-classes', [EnrollmentController::class, 'availableClasses']);
        Route::post('/enroll', [EnrollmentController::class, 'enroll']);
        Route::get('/my-enrollments', [EnrollmentController::class, 'myEnrollments']);
        Route::get('/active', [EnrollmentController::class, 'activeEnrollment']);
    });
});
```

### Layer 6: Frontend Controller
**Lokasi**: `app/Http/Controllers/Frontend/`
**Tujuan**:
- Handle SSR requests
- Call **Services** (bukan API endpoints)
- Return Inertia responses
- Prepare data for views

**Prinsip**:
- Call Services langsung (server-side)
- Tidak perlu HTTP call ke API
- Return Inertia responses
- Prepare data untuk views

**Contoh**:
```php
class Frontend\DashboardController extends Controller
{
    protected $dashboardService;
    
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }
    
    public function index(Request $request): Response
    {
        $user = $request->user();
        
        // Call Service directly (server-side)
        if ($user->isAdmin()) {
            $data = $this->dashboardService->getAdminDashboard();
        } else {
            $data = $this->dashboardService->getPesertaDashboard($user->id);
        }
        
        // Return Inertia response
        return Inertia::render('Dashboard', $data);
    }
}
```

### Layer 7: View (Vue Components)
**Lokasi**: `resources/js/Pages/`
**Tujuan**:
- Vue.js components
- UI rendering
- User interactions
- Call API endpoints (untuk client-side data fetching jika perlu)

**Prinsip**:
- Receive data dari Frontend Controller (SSR)
- Optionally call API untuk dynamic updates
- Handle user interactions

**Contoh**:
```vue
<template>
    <div>
        <h1>Dashboard</h1>
        <div v-for="stat in stats">
            {{ stat.label }}: {{ stat.value }}
        </div>
        
        <!-- Optional: Call API for dynamic updates -->
        <button @click="refreshData">Refresh</button>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import axios from 'axios';

// Data from Frontend Controller (SSR)
defineProps({
    stats: Object,
});

// Optional: Call API for client-side updates
async function refreshData() {
    const response = await axios.get('/api/enrollment/active');
    // Update UI with response.data
}
</script>
```

## Data Flow Examples

### Example 1: API Request Flow
```
Client Request (JSON API)
  ↓
API Route (routes/api.php)
  ├─ Route: POST /api/enrollment/enroll
  └─ Middleware: auth
  ↓
Backend Controller (Api/EnrollmentController)
  ├─ Validate request
  ├─ Call: EnrollmentService->enroll()
  └─ Return: JsonResponse
  ↓
Service (EnrollmentService)
  ├─ Business logic validation
  ├─ Call: UserKelasRepository->getActiveEnrollment()
  ├─ Call: KelasRepository->find()
  ├─ Call: UserKelasRepository->createEnrollment()
  └─ Return: array
  ↓
Repository (UserKelasRepository, KelasRepository)
  ├─ Query Builder operations
  └─ Return: data
  ↓
Database (PostgreSQL/MySQL)
  ↓
Repository returns data
  ↓
Service processes and returns formatted data
  ↓
Backend Controller returns JSON
  ↓
Client receives JSON response
```

### Example 2: SSR Request Flow
```
Browser Request (Web)
  ↓
Web Route (routes/web.php)
  ├─ Route: GET /dashboard
  └─ Middleware: auth, verified
  ↓
Frontend Controller (Frontend/DashboardController)
  ├─ Call: DashboardService->getAdminDashboard()
  └─ Return: Inertia Response
  ↓
Service (DashboardService)
  ├─ Call: UserKelasRepository->getActiveEnrollment()
  ├─ Call: KelasRepository->getMaterisCount()
  ├─ Call: ProgresBelajarRepository->getByUserId()
  └─ Return: array
  ↓
Repository (Multiple repositories)
  ├─ Query Builder operations
  └─ Return: data
  ↓
Database (PostgreSQL/MySQL)
  ↓
Repository returns data
  ↓
Service processes and returns formatted data
  ↓
Frontend Controller returns Inertia Response
  ↓
View (Vue Component: Dashboard.vue) renders
  ↓
Browser displays HTML
```

### Example 3: Client-side API Call (Optional)
```
Vue Component (Dashboard.vue)
  ↓
User clicks "Refresh" button
  ↓
Axios call to API
  ├─ GET /api/enrollment/active
  └─ Headers: Authorization
  ↓
API Route (routes/api.php)
  ↓
Backend Controller (Api/EnrollmentController)
  ├─ Call: EnrollmentService->getActiveEnrollment()
  └─ Return: JsonResponse
  ↓
Service (EnrollmentService)
  ├─ Call: UserKelasRepository->getActiveEnrollment()
  └─ Return: array
  ↓
Repository (UserKelasRepository)
  ├─ Query Builder operations
  └─ Return: data
  ↓
Database
  ↓
Returns JSON to Vue Component
  ↓
Component updates UI dynamically
```

## Prinsip Desain

1. **Separation of Concerns**
   - Setiap layer memiliki tanggung jawab yang jelas
   - Tidak ada cross-layer dependencies yang tidak perlu

2. **Dependency Injection**
   - Semua dependencies di-inject melalui constructor
   - Memudahkan testing dan maintenance

3. **Query Builder Only in Repository**
   - Repository hanya menggunakan Query Builder
   - Tidak menggunakan Eloquent untuk performa
   - Models hanya untuk type hinting

4. **Service for Business Logic**
   - Semua business logic di Service layer
   - Controller hanya handle HTTP requests/responses

5. **API for JSON, Frontend for SSR**
   - API Controllers return JSON
   - Frontend Controllers return Inertia responses
   - Frontend Controllers call Services (bukan API)

6. **Single Responsibility**
   - Setiap class memiliki satu tanggung jawab
   - Easy to test and maintain

## Best Practices

1. **Controllers tidak boleh mengakses database langsung**
   - Harus melalui Service → Repository

2. **Services tidak boleh mengakses database langsung**
   - Harus melalui Repository

3. **Repositories hanya Query Builder**
   - Tidak menggunakan Eloquent
   - Explicit queries
   - Optimasi dengan batch loading

4. **Models untuk type hinting dan relationships**
   - Tidak untuk database operations
   - Hanya untuk IDE support dan type safety

5. **API Controllers return JSON**
   - Konsisten format response
   - Proper HTTP status codes

6. **Frontend Controllers return Inertia**
   - Prepare data untuk views
   - Call Services (bukan API) - server-side call

7. **Services return arrays**
   - Format konsisten: `['success' => true, 'data' => ...]`
   - Easy to test

8. **View dapat call API untuk dynamic updates**
   - SSR data dari Frontend Controller
   - Optional: client-side API calls untuk updates

## Benefits

1. **Maintainability**: Kode terorganisir dengan jelas
2. **Testability**: Mudah di-test karena dependency injection
3. **Reusability**: Services dan Repositories bisa digunakan di berbagai controller
4. **Performance**: Query Builder lebih ringan dari Eloquent
5. **Separation**: Clear separation antara API dan Frontend
6. **Scalability**: Mudah untuk menambah fitur baru
7. **Type Safety**: Models untuk type hinting
8. **Flexibility**: Frontend dapat menggunakan SSR atau API calls

## Summary

Arsitektur ini mengikuti pattern:
```
Model (Type hinting)
  ↓
Repository (Query Builder - Database access)
  ↓
Service (Business logic)
  ↓
Backend Controller (API - JSON responses)
  ↓
API Routes (Endpoints)
  ↓
Frontend Controller (SSR - Inertia, calls Services)
  ↓
View (Vue components)
```

Setiap layer memiliki tanggung jawab yang jelas dan tidak boleh melewati layer di atasnya.
