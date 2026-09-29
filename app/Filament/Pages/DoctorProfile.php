<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DoctorProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationLabel = 'الملف الشخصي للطبيب';

    protected static ?string $title = 'الملف الشخصي وإعدادات الطبيب';

    protected static string | \UnitEnum | null $navigationGroup = 'إعدادات الحساب والعيادة';

    protected static ?int $navigationSort = 99;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_DOCTOR_PROFILE_MANAGE) ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_DOCTOR_PROFILE_MANAGE) ?? false;
    }

    protected string $view = 'filament.pages.doctor-profile';

    public ?array $data = [];

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $defaultModalities = [
            [
                'title' => 'CBT العلاج المعرفي السلوكي',
                'category' => 'علاج وتعديل الأفكار',
                'icon' => '🧠',
                'description' => 'تعديل الأفكار التلقائية غير المتزنة وعلاج القلق والمخاوف والوساوس.',
            ],
            [
                'title' => 'EFT العلاج المتمركز حول المشاعر',
                'category' => 'فردي • زواجي • أسري',
                'icon' => '🤍',
                'description' => 'دعم فردي، زواجي وأسري لتعزيز الروابط العاطفية والتواصل الصحي.',
            ],
            [
                'title' => 'EMDR إزالة التحسس بحركات العين',
                'category' => 'علاج الصدمات والذكريات المؤلمة',
                'icon' => '👁️',
                'description' => 'علاج الصدمات النفسية والذكريات المؤلمة واضطراب ما بعد الصدمة.',
            ],
        ];

        $defaultBooks = [
            [
                'title' => 'كتاب «هِيَ مِن هُو»',
                'subtitle' => 'توازن الأدوار • سر العلاقة الناجحة',
                'description' => 'دليل نفسي متخصص لفهم التكامل الطبيعي بين الرجل والمرأة، وإعادة ترتيب الأدوار والمسؤوليات داخل العلاقة للوصول إلى شراكة حياة قائمة على المودة والاتزان.',
                'cover_image' => 'books/covers/heya-men-howa.jpg',
                'publisher' => 'دار ليان للنشر والتوزيع',
                'availability' => 'متاح ورقي ورقمي',
            ],
            [
                'title' => 'كتاب «فوبيا العلاقات»',
                'subtitle' => 'التعافي من مخاوف الارتباط',
                'description' => '«الخوف شبح ميصرفوش غير قلوب مُحبة، بتعرف تحب وتطمن» — رحلة علاجية لتفكيك عقدة الخوف من القرب، التعلق المرضي، واستعادة الثقة بالنفس والآخرين بعد الخذلان.',
                'cover_image' => 'books/covers/phobia-alalaqat.jpg',
                'publisher' => 'دار ليان للنشر والتوزيع',
                'availability' => 'متاح ورقي ورقمي',
            ],
            [
                'title' => 'رواية «امرأة أفسدها الحب»',
                'subtitle' => 'رواية نفسية واجتماعية',
                'description' => 'غوص أدبي ونفسي في كواليس المشاعر المعقدة، والتحولات التي تطرأ على النفس حينما تعيش تجارب حب غير متوازنة، وكيف يمكن للروح أن تنهض وتتعافى من جديد.',
                'cover_image' => 'books/covers/imraah-afsadaha-alhub.jpg',
                'publisher' => 'دار ليان للنشر والتوزيع',
                'availability' => 'متاح ورقي ورقمي',
            ],
        ];

        $this->form->fill([
            'name' => $user->name,
            'title' => $user->title,
            'specialty' => $user->specialty,
            'academic_degree' => $user->academic_degree ?? 'خريجة كلية الآداب - قسم علم النفس',
            'experience_years' => $user->experience_years ?? 5,
            'doctor_quote' => $user->doctor_quote,
            'modalities' => !empty($user->modalities) ? $user->modalities : $defaultModalities,
            'books' => !empty($user->books) ? $user->books : $defaultBooks,
            'bio' => $user->bio,
            'email' => $user->email,
            'phone' => $user->phone,
            'whatsapp' => $user->whatsapp,
            'clinic_address' => $user->clinic_address,
            'session_price' => $user->session_price ?? 500,
            'avatar_url' => $user->avatar_url,
            'signature_url' => $user->signature_url,
            'social_facebook' => $user->social_facebook,
            'social_instagram' => $user->social_instagram,
            'social_linkedin' => $user->social_linkedin,
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Tabs::make('DoctorProfileTabs')
                    ->tabs([
                        Tab::make('البيانات المهنية والنبذة')
                            ->icon('heroicon-o-user')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('الاسم الكامل للمعالجة / الطبيب')
                                        ->placeholder('د/ شيماء سليم')
                                        ->required()
                                        ->maxLength(255)
                                        ->prefixIcon('heroicon-o-user'),

                                    TextInput::make('title')
                                        ->label('المسمى المهني')
                                        ->placeholder('كاتبة ومعالجة نفسية')
                                        ->maxLength(255)
                                        ->prefixIcon('heroicon-o-identification'),

                                    TextInput::make('academic_degree')
                                        ->label('المؤهل الأكاديمي')
                                        ->placeholder('خريجة كلية الآداب - قسم علم النفس')
                                        ->maxLength(255)
                                        ->prefixIcon('heroicon-o-academic-cap'),

                                    TextInput::make('experience_years')
                                        ->label('عدد سنوات الخبرة')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('سنوات')
                                        ->prefixIcon('heroicon-o-clock'),

                                    TextInput::make('specialty')
                                        ->label('التخصص الدقيق والاهتمامات')
                                        ->placeholder('متخصصة في علاج الاضطرابات النفسية وصدمات التعلق والطفولة والاستشارات الأسرية والزواجية')
                                        ->columnSpanFull()
                                        ->prefixIcon('heroicon-o-sparkles'),

                                    Textarea::make('doctor_quote')
                                        ->label('المقولة أو الرؤية العلاجية')
                                        ->placeholder('اكتب رسالة ملهمة أو رؤيتك العلاجية التي تظهر في الصفحة الرئيسية...')
                                        ->rows(2)
                                        ->columnSpanFull(),

                                    Textarea::make('bio')
                                        ->label('النبذة التعريفية الموسعة (Bio)')
                                        ->placeholder('معالجة نفسية خبرة خمس سنوات في مجال العلاج النفسي لعلاج الاضطرابات النفسية مثل القلق والاكتئاب واضطراب البوردرلاين واضطراب كرب ما بعد الصدمة (PTSD)...')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('المدارس والمناهج العلاجية')
                            ->icon('heroicon-o-academic-cap')
                            ->schema([
                                Section::make('المدارس والمناهج العلاجية المعتمدة')
                                    ->description('يمكنك إضافة وتعديل وحذف المدارس والمناهج والأساليب العلاجية التي تظهر في الصفحة الرئيسية.')
                                    ->schema([
                                        Repeater::make('modalities')
                                            ->label('قائمة المدارس والمناهج العلاجية')
                                            ->schema([
                                                Grid::make(3)->schema([
                                                    TextInput::make('title')
                                                        ->label('اسم المدرسة / المنهج العلاجي')
                                                        ->placeholder('مثال: CBT العلاج المعرفي السلوكي')
                                                        ->required()
                                                        ->columnSpan(2),

                                                    TextInput::make('icon')
                                                        ->label('الأيقونة / الرمز')
                                                        ->placeholder('🧠 أو 🤍 أو 👁️')
                                                        ->default('🧠')
                                                        ->columnSpan(1),

                                                    TextInput::make('category')
                                                        ->label('التصنيف / المجال')
                                                        ->placeholder('مثال: علاج وتعديل الأفكار')
                                                        ->columnSpan(3),

                                                    Textarea::make('description')
                                                        ->label('شرح مختصر للمنهج وأثره')
                                                        ->placeholder('تعديل الأفكار التلقائية غير المتزنة وعلاج القلق...')
                                                        ->rows(2)
                                                        ->columnSpan(3)
                                                        ->required(),
                                                ]),
                                            ])
                                            ->addActionLabel('إضافة مدرسة علاجية جديدة +')
                                            ->collapsible()
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'مدرسة علاجية جديدة')
                                            ->defaultItems(3)
                                            ->reorderableWithButtons()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('المؤلفات والكتب')
                            ->icon('heroicon-o-book-open')
                            ->schema([
                                Section::make('إصدارات ومؤلفات المعالجة')
                                    ->description('تحكم في الكتب والروايات المعروضة في قسم المؤلفات بالصفحة الرئيسية.')
                                    ->schema([
                                        Repeater::make('books')
                                            ->label('قائمة الكتب والروايات')
                                            ->schema([
                                                Grid::make(2)->schema([
                                                    TextInput::make('title')
                                                        ->label('عنوان الكتاب / الرواية')
                                                        ->placeholder('مثال: كتاب «هِيَ مِن هُو»')
                                                        ->required()
                                                        ->columnSpan(1),

                                                    TextInput::make('subtitle')
                                                        ->label('العنوان الفرعي / الفكرة')
                                                        ->placeholder('مثال: توازن الأدوار • سر العلاقة الناجحة')
                                                        ->columnSpan(1),

                                                    TextInput::make('publisher')
                                                        ->label('دار النشر والتوزيع')
                                                        ->placeholder('دار ليان للنشر والتوزيع')
                                                        ->default('دار ليان للنشر والتوزيع')
                                                        ->columnSpan(1),

                                                    TextInput::make('availability')
                                                        ->label('حالة التوفر')
                                                        ->placeholder('متاح ورقي ورقمي')
                                                        ->default('متاح ورقي ورقمي')
                                                        ->columnSpan(1),

                                                    FileUpload::make('cover_image')
                                                        ->label('صورة غلاف الكتاب')
                                                        ->disk('public')
                                                        ->directory('books/covers')
                                                        ->image()
                                                        ->imageEditor()
                                                        ->maxSize(3072)
                                                        ->columnSpan(2),

                                                    Textarea::make('description')
                                                        ->label('نبذة عن الكتاب / الرواية')
                                                        ->placeholder('اكتب ملخصاً أو نبذة عن محتوى الكتاب...')
                                                        ->rows(3)
                                                        ->columnSpan(2)
                                                        ->required(),
                                                ]),
                                            ])
                                            ->addActionLabel('إضافة كتاب جديد +')
                                            ->collapsible()
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'كتاب جديد')
                                            ->defaultItems(3)
                                            ->reorderableWithButtons()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('الصور والتوقيع الرقمي')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Grid::make(2)->schema([
                                    Section::make('الصورة الشخصية (Avatar)')
                                        ->description('تظهر في الصفحة الرئيسية والقائمة العلوية وبوابة الحجز')
                                        ->schema([
                                            FileUpload::make('avatar_url')
                                                ->label('صورة الطبيب / المعالجة')
                                                ->avatar()
                                                ->disk('public')
                                                ->directory('doctor/avatars')
                                                ->image()
                                                ->imageEditor()
                                                ->circleCropper()
                                                ->maxSize(4096)
                                                ->alignCenter(),
                                        ])->columnSpan(1),

                                    Section::make('التوقيع الإلكتروني (Signature)')
                                        ->description('يستخدم في اعتماد الروشتات والتقارير الطبية')
                                        ->schema([
                                            FileUpload::make('signature_url')
                                                ->label('صورة التوقيع (PNG مفرغ)')
                                                ->disk('public')
                                                ->directory('doctor/signatures')
                                                ->image()
                                                ->imageEditor()
                                                ->maxSize(2048)
                                                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'])
                                                ->helperText('يفضل رفع صورة بخلفية شفافة (PNG) لضمان أفضل وضوح عند الطباعة.'),
                                        ])->columnSpan(1),
                                ]),
                            ]),

                        Tab::make('العيادة ومعلومات التواصل')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('phone')
                                        ->label('رقم هاتف العيادة / الحجز')
                                        ->tel()
                                        ->placeholder('01000000000')
                                        ->prefixIcon('heroicon-o-phone'),

                                    TextInput::make('whatsapp')
                                        ->label('رقم الواتساب')
                                        ->tel()
                                        ->placeholder('01000000000')
                                        ->prefixIcon('heroicon-o-chat-bubble-left-ellipsis'),

                                    TextInput::make('session_price')
                                        ->label('سعر الكشف / الجلسة الافتراضي')
                                        ->numeric()
                                        ->suffix('ج.م')
                                        ->prefixIcon('heroicon-o-banknotes'),

                                    TextInput::make('clinic_address')
                                        ->label('عنوان العيادة والمقر')
                                        ->placeholder('مثال: شارع التحرير، الدقي، الجيزة')
                                        ->prefixIcon('heroicon-o-map-pin'),
                                ]),

                                Section::make('روابط التواصل الاجتماعي')
                                    ->description('تظهر للمرضى في منصات التواصل الخاصة بالعيادة')
                                    ->collapsed(false)
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('social_facebook')
                                                ->label('رابط فيسبوك (Facebook)')
                                                ->url()
                                                ->placeholder('https://facebook.com/...'),

                                            TextInput::make('social_instagram')
                                                ->label('رابط انستغرام (Instagram)')
                                                ->url()
                                                ->placeholder('https://instagram.com/...'),

                                            TextInput::make('social_linkedin')
                                                ->label('رابط لينكدإن (LinkedIn)')
                                                ->url()
                                                ->placeholder('https://linkedin.com/in/...'),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('الأمان وكلمة المرور')
                            ->icon('heroicon-o-lock-closed')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('email')
                                        ->label('البريد الإلكتروني لتسجيل الدخول')
                                        ->email()
                                        ->required()
                                        ->maxLength(255)
                                        ->prefixIcon('heroicon-o-envelope')
                                        ->columnSpanFull(),

                                    TextInput::make('current_password')
                                        ->label('كلمة المرور الحالية')
                                        ->password()
                                        ->revealable()
                                        ->helperText('مطلوبة فقط في حال أردت تغيير كلمة المرور.')
                                        ->prefixIcon('heroicon-o-key'),

                                    TextInput::make('new_password')
                                        ->label('كلمة المرور الجديدة')
                                        ->password()
                                        ->revealable()
                                        ->helperText('اترك هذا الحقل فارغاً إذا لم ترغب في التغيير.')
                                        ->prefixIcon('heroicon-o-lock-closed'),

                                    TextInput::make('new_password_confirmation')
                                        ->label('تأكيد كلمة المرور الجديدة')
                                        ->password()
                                        ->revealable()
                                        ->same('new_password')
                                        ->prefixIcon('heroicon-o-check-circle')
                                        ->columnSpanFull(),
                                ]),
                            ]),
                    ])
                    ->activeTab(1)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        /** @var User $user */
        $user = Auth::user();

        // Check if password change was requested
        if (!empty($state['new_password'])) {
            if (empty($state['current_password'])) {
                Notification::make()
                    ->title('خطأ في التحقق')
                    ->body('يرجى إدخال كلمة المرور الحالية لتتمكن من تعيين كلمة مرور جديدة.')
                    ->danger()
                    ->send();
                return;
            }

            if (!Hash::check($state['current_password'], $user->password)) {
                Notification::make()
                    ->title('كلمة المرور الحالية غير صحيحة')
                    ->body('يرجى التأكد من كتابة كلمة المرور الحالية بشكل صحيح.')
                    ->danger()
                    ->send();
                return;
            }

            $user->password = Hash::make($state['new_password']);
        }

        // Update fields
        $user->name = $state['name'];
        $user->title = $state['title'] ?? null;
        $user->specialty = $state['specialty'] ?? null;
        $user->academic_degree = $state['academic_degree'] ?? null;
        $user->experience_years = $state['experience_years'] ?? 5;
        $user->doctor_quote = $state['doctor_quote'] ?? null;
        $user->modalities = $state['modalities'] ?? [];
        $user->books = $state['books'] ?? [];
        $user->bio = $state['bio'] ?? null;
        $user->email = $state['email'];
        $user->phone = $state['phone'] ?? null;
        $user->whatsapp = $state['whatsapp'] ?? null;
        $user->clinic_address = $state['clinic_address'] ?? null;
        $user->session_price = $state['session_price'] ?? 500;
        $user->avatar_url = $state['avatar_url'] ?? null;
        $user->signature_url = $state['signature_url'] ?? null;
        $user->social_facebook = $state['social_facebook'] ?? null;
        $user->social_instagram = $state['social_instagram'] ?? null;
        $user->social_linkedin = $state['social_linkedin'] ?? null;

        $user->save();

        // Clear password fields
        $this->data['current_password'] = null;
        $this->data['new_password'] = null;
        $this->data['new_password_confirmation'] = null;

        Notification::make()
            ->title('تم حفظ البيانات بنجاح')
            ->body('تم تحديث ملف الطبيب وإعدادات العيادة بنجاح.')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('حفظ التعديلات')
                ->icon('heroicon-m-check-badge')
                ->color('primary')
                ->submit('save'),
        ];
    }
}
