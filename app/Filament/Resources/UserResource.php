<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    protected static string | \UnitEnum | null $navigationGroup = 'الإدارة والصلاحيات';

    protected static ?string $modelLabel = 'مستخدم / مساعد';

    protected static ?string $pluralModelLabel = 'إدارة المساعدين والمستخدمين (Staff & Permissions)';

    protected static ?int $navigationSort = 10;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_STAFF_MANAGE) ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_STAFF_MANAGE) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_STAFF_MANAGE) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_STAFF_MANAGE) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isDoctor() && $record->id !== auth()->id();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('email', '!=', 'admin@therapycare.com');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('البيانات الأساسية ونوع الحساب')
                    ->description('أدخل تفاصيل الحساب، البريد الإلكتروني لتسجيل الدخول، ودور المستخدم.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('الاسم الكامل')
                            ->placeholder('مثال: سارة أحمد (المساعد / السكرتير)')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('البريد الإلكتروني (لتسجيل الدخول)')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TextInput::make('phone')
                            ->label('رقم الهاتف / واتساب')
                            ->tel()
                            ->maxLength(50),

                        Forms\Components\TextInput::make('password')
                            ->label('كلمة المرور')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->placeholder(fn (string $operation): string => $operation === 'create' ? 'أدخل كلمة مرور قوية' : 'اترك الحقل فارغاً للإبقاء على كلمة المرور الحالية'),

                        Forms\Components\Select::make('role')
                            ->label('الدور / نوع الحساب (Role)')
                            ->options([
                                User::ROLE_DOCTOR => 'طبيب / مدير عام (Doctor / Admin - صلاحيات كاملة)',
                                User::ROLE_ASSISTANT => 'مساعد / سكرتارية (Assistant / Staff - صلاحيات مخصصة)',
                            ])
                            ->default(User::ROLE_ASSISTANT)
                            ->required()
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state === User::ROLE_ASSISTANT) {
                                    $set('permissions', User::defaultAssistantPermissions());
                                }
                            }),

                        Forms\Components\Toggle::make('is_active')
                            ->label('الحساب مفعل (Active)')
                            ->helperText('يمكنك تعطيل الحساب في أي وقت لمنع المساعد من الدخول للنظام.')
                            ->default(true),
                    ])->columns(2),

                Section::make('مصفوفة الصلاحيات المخصصة للمساعد (Granular Permissions Matrix)')
                    ->description('حدد بدقة ما يمكن للمساعد الإطلاع عليه وتعديله داخل لوحة التحكم')
                    ->visible(fn ($get) => $get('role') === User::ROLE_ASSISTANT)
                    ->schema([
                        Fieldset::make('1. إدارة الحجوزات والمواعيد (Appointments)')
                            ->schema([
                                Forms\Components\Toggle::make('permissions.appointments_view')
                                    ->label('عرض جدول المواعيد والحجوزات')
                                    ->default(true),

                                Forms\Components\Toggle::make('permissions.appointments_create')
                                    ->label('حجز موعد جديد لمريض')
                                    ->default(true),

                                Forms\Components\Toggle::make('permissions.appointments_edit')
                                    ->label('تعديل توقيت وتفاصيل الموعد')
                                    ->default(true),

                                Forms\Components\Toggle::make('permissions.appointments_status')
                                    ->label('تأكيد وإلغاء ورفض المواعيد')
                                    ->helperText('السماح بتأكيد الحجز، إلغائه، أو رفضه.')
                                    ->default(true),

                                Forms\Components\Toggle::make('permissions.appointments_delete')
                                    ->label('حذف سجلات المواعيد')
                                    ->default(false),
                            ])->columns(2),

                        Fieldset::make('2. المدفوعات والتحصيل المالي (Payments)')
                            ->schema([
                                Forms\Components\Toggle::make('permissions.payments_manage')
                                    ->label('تحصيل الرسوم وتسجيل الدفع والمبالغ')
                                    ->helperText('تحديد حالة الدفع (مدفوع/غير مدفوع)، طريقة التحصيل كاش أو فودافون كاش، وتسجيل المبلغ.')
                                    ->default(true),
                            ])->columns(1),

                        Fieldset::make('3. الملاحظات والملفات الإكلينيكية (Clinical Privacy) 🩺')
                            ->schema([
                                Forms\Components\Toggle::make('permissions.clinical_notes_view')
                                    ->label('الإطلاع على ملاحظات التحضير والتاريخ الإكلينيكي')
                                    ->helperText('إذا تم إيقافها، لن يتمكن المساعد من قراءة ملاحظات وتاريخ الجلسات السابقة.')
                                    ->default(false),

                                Forms\Components\Toggle::make('permissions.clinical_notes_edit')
                                    ->label('كتابة وتعديل ملاحظات الجلسة والتشخيص والتوصيات')
                                    ->helperText('إذا تم إيقافها، لن يتمكن المساعد من تعديل أو كتابة أي ملاحظات سريرية.')
                                    ->default(false),
                            ])->columns(2),

                        Fieldset::make('4. سجل المرضى (Patients Directory)')
                            ->schema([
                                Forms\Components\Toggle::make('permissions.patients_view')
                                    ->label('عرض قائمة وسجل المرضى')
                                    ->default(true),

                                Forms\Components\Toggle::make('permissions.patients_manage')
                                    ->label('إضافة مرضى وتعديل بيانات الاتصال')
                                    ->default(true),
                            ])->columns(2),

                        Fieldset::make('5. باقات الجلسات والجدول الزمني للطبيب')
                            ->schema([
                                Forms\Components\Toggle::make('permissions.session_plans_manage')
                                    ->label('إدارة وتعديل باقات وخطط الجلسات والأسعار')
                                    ->default(false),

                                Forms\Components\Toggle::make('permissions.doctor_schedule_manage')
                                    ->label('تعديل مواعيد عمل الطبيب الأسبوعية والإجازات')
                                    ->default(false),
                            ])->columns(2),

                        Fieldset::make('6. التقارير المالية والإعدادات المتقدمة ⚠️')
                            ->schema([
                                Forms\Components\Toggle::make('permissions.financial_reports_view')
                                    ->label('عرض التقارير المالية وإجمالي الأرباح الشهرية')
                                    ->helperText('حجب صفحة الأرباح والمبالغ المحصلة الإجمالية.')
                                    ->default(false),

                                Forms\Components\Toggle::make('permissions.doctor_profile_manage')
                                    ->label('تعديل الملف الشخصي العام للطبيب والعيادة')
                                    ->default(false),

                                Forms\Components\Toggle::make('permissions.cache_manage')
                                    ->label('إدارة وتنظيف كاش النظام والذاكرة')
                                    ->default(false),

                                Forms\Components\Toggle::make('permissions.staff_manage')
                                    ->label('إدارة حسابات المساعدين وتعديل الصلاحيات')
                                    ->default(false),
                            ])->columns(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (User $record): string => $record->email),

                Tables\Columns\TextColumn::make('phone')
                    ->label('الهاتف')
                    ->searchable()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('role')
                    ->label('نوع الحساب')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        User::ROLE_DOCTOR => 'طبيب / مدير عام',
                        User::ROLE_ASSISTANT => 'مساعد / سكرتارية',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        User::ROLE_DOCTOR => 'primary',
                        User::ROLE_ASSISTANT => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('الحالة')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('permissions_summary')
                    ->label('ملخص الصلاحيات')
                    ->state(function (User $record): string {
                        if ($record->isDoctor()) {
                            return '⚡ كامل الصلاحيات (Full Admin)';
                        }
                        $perms = $record->permissions ?? [];
                        $count = count(array_filter($perms));
                        $canNotes = !empty($perms[User::PERM_CLINICAL_NOTES_EDIT]) ? '🩺 يكتب ملاحظات' : '🔒 ملاحظات محجوبة';
                        $canFin = !empty($perms[User::PERM_FINANCIAL_REPORTS_VIEW]) ? '💰 تقارير مالية' : '🔒 المالية محجوبة';
                        return "{$count} صلاحية مفعلة ({$canNotes} | {$canFin})";
                    })
                    ->badge()
                    ->color(fn (User $record) => $record->isDoctor() ? 'success' : 'secondary'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make()
                    ->visible(fn (User $record) => $record->id !== auth()->id() && auth()->user()?->isDoctor()),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->isDoctor()),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
