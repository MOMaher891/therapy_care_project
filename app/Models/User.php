<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'title',
        'specialty',
        'academic_degree',
        'experience_years',
        'doctor_quote',
        'modalities',
        'books',
        'bio',
        'email',
        'phone',
        'whatsapp',
        'clinic_address',
        'session_price',
        'avatar_url',
        'signature_url',
        'social_facebook',
        'social_instagram',
        'social_linkedin',
        'password',
        'is_admin',
        'role',
        'is_active',
        'permissions',
    ];

    /**
     * Roles
     */
    public const ROLE_DOCTOR = 'doctor';
    public const ROLE_ASSISTANT = 'assistant';

    /**
     * Permission Keys
     */
    public const PERM_APPOINTMENTS_VIEW = 'appointments_view';
    public const PERM_APPOINTMENTS_CREATE = 'appointments_create';
    public const PERM_APPOINTMENTS_EDIT = 'appointments_edit';
    public const PERM_APPOINTMENTS_STATUS = 'appointments_status';
    public const PERM_APPOINTMENTS_DELETE = 'appointments_delete';
    public const PERM_PAYMENTS_MANAGE = 'payments_manage';
    public const PERM_CLINICAL_NOTES_VIEW = 'clinical_notes_view';
    public const PERM_CLINICAL_NOTES_EDIT = 'clinical_notes_edit';
    public const PERM_PATIENTS_VIEW = 'patients_view';
    public const PERM_PATIENTS_MANAGE = 'patients_manage';
    public const PERM_SESSION_PLANS_MANAGE = 'session_plans_manage';
    public const PERM_DOCTOR_SCHEDULE_MANAGE = 'doctor_schedule_manage';
    public const PERM_FINANCIAL_REPORTS_VIEW = 'financial_reports_view';
    public const PERM_DOCTOR_PROFILE_MANAGE = 'doctor_profile_manage';
    public const PERM_CACHE_MANAGE = 'cache_manage';
    public const PERM_STAFF_MANAGE = 'staff_manage';

    /**
     * Default permissions assigned to a new assistant
     */
    public static function defaultAssistantPermissions(): array
    {
        return [
            self::PERM_APPOINTMENTS_VIEW => true,
            self::PERM_APPOINTMENTS_CREATE => true,
            self::PERM_APPOINTMENTS_EDIT => true,
            self::PERM_APPOINTMENTS_STATUS => true,
            self::PERM_APPOINTMENTS_DELETE => false,
            self::PERM_PAYMENTS_MANAGE => true,
            self::PERM_CLINICAL_NOTES_VIEW => false,
            self::PERM_CLINICAL_NOTES_EDIT => false,
            self::PERM_PATIENTS_VIEW => true,
            self::PERM_PATIENTS_MANAGE => true,
            self::PERM_SESSION_PLANS_MANAGE => false,
            self::PERM_DOCTOR_SCHEDULE_MANAGE => false,
            self::PERM_FINANCIAL_REPORTS_VIEW => false,
            self::PERM_DOCTOR_PROFILE_MANAGE => false,
            self::PERM_CACHE_MANAGE => false,
            self::PERM_STAFF_MANAGE => false,
        ];
    }

    /**
     * List of all permission definitions for the UI
     */
    public static function getPermissionDefinitions(): array
    {
        return [
            'المواعيد والجلسات' => [
                self::PERM_APPOINTMENTS_VIEW => 'عرض جدول المواعيد والحجوزات',
                self::PERM_APPOINTMENTS_CREATE => 'حجز موعد جديد للمريض',
                self::PERM_APPOINTMENTS_EDIT => 'تعديل توقيت وتفاصيل الموعد',
                self::PERM_APPOINTMENTS_STATUS => 'تأكيد، إلغاء، أو رفض المواعيد',
                self::PERM_APPOINTMENTS_DELETE => 'حذف سجلات المواعيد نهائياً',
            ],
            'المدفوعات والتحصيل' => [
                self::PERM_PAYMENTS_MANAGE => 'تحصيل الرسوم، تسجيل حالة الدفع (مدفوع/غير مدفوع) وطريقة الدفع والمبلغ',
            ],
            'الملاحظات والملف الإكلينيكي' => [
                self::PERM_CLINICAL_NOTES_VIEW => 'الإطلاع على ملاحظات التحضير والتاريخ الإكلينيكي للجلسات',
                self::PERM_CLINICAL_NOTES_EDIT => 'كتابة وتعديل ملاحظات التحضير والتشخيص والتوصيات السريرية',
            ],
            'سجل المرضى' => [
                self::PERM_PATIENTS_VIEW => 'الإطلاع على قائمة وسجل المرضى',
                self::PERM_PATIENTS_MANAGE => 'إضافة مرضى جدد وتعديل بيانات الاتصال الخاصة بهم',
            ],
            'باقات الجلسات والجدول الزمني' => [
                self::PERM_SESSION_PLANS_MANAGE => 'إدارة وتعديل خطط وباقات الجلسات العلاجية وأسعارها',
                self::PERM_DOCTOR_SCHEDULE_MANAGE => 'تعديل أوقات عمل الطبيب، الفترات المتاحة، والإجازات',
            ],
            'الإدارة والتقارير والإعدادات' => [
                self::PERM_FINANCIAL_REPORTS_VIEW => 'عرض التقارير المالية، إجمالي الأرباح، والإحصائيات المحاسبية',
                self::PERM_DOCTOR_PROFILE_MANAGE => 'تعديل الملف الشخصي العام للطبيب، النبذة، والخدمات',
                self::PERM_CACHE_MANAGE => 'الوصول لإدارة الكاش والذاكرة المؤقتة',
                self::PERM_STAFF_MANAGE => 'إدارة حسابات المساعدين وتحديد صلاحياتهم',
            ],
        ];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'permissions' => 'array',
            'session_price' => 'decimal:2',
            'experience_years' => 'integer',
            'modalities' => 'array',
            'books' => 'array',
        ];
    }

    /**
     * Check if user is Doctor / Admin
     */
    public function isDoctor(): bool
    {
        return $this->role === self::ROLE_DOCTOR || ($this->is_admin && $this->role !== self::ROLE_ASSISTANT);
    }

    /**
     * Check if user is Assistant
     */
    public function isAssistant(): bool
    {
        return $this->role === self::ROLE_ASSISTANT;
    }

    /**
     * General Permission Checker
     */
    public function hasPermission(string $permission): bool
    {
        // Inactive users have no permissions
        if (!$this->is_active) {
            return false;
        }

        // Doctor / Main Admin has full unrestricted access
        if ($this->isDoctor()) {
            return true;
        }

        // Check assistant permission map
        $perms = $this->permissions ?? [];
        return (bool) ($perms[$permission] ?? false);
    }

    /**
     * Determine whether the user can access the given Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Allow access to active doctor and assistants
        return (bool) $this->is_active && ($this->isDoctor() || $this->isAssistant());
    }

    /**
     * Filament User Avatar URL
     */
    public function getFilamentAvatarUrl(): ?string
    {
        if ($this->avatar_url) {
            if (str_starts_with($this->avatar_url, 'http://') || str_starts_with($this->avatar_url, 'https://')) {
                return $this->avatar_url;
            }
            if (str_starts_with($this->avatar_url, '/') || str_starts_with($this->avatar_url, 'images/')) {
                return '/' . ltrim($this->avatar_url, '/');
            }
            return '/storage/' . ltrim($this->avatar_url, '/');
        }

        return null;
    }
}
