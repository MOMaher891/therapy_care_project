<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-calendar';

    protected static string | \UnitEnum | null $navigationGroup = 'إدارة المواعيد والجدول';

    protected static ?string $modelLabel = 'حجز موعد';

    protected static ?string $pluralModelLabel = 'جدول الحجوزات (Appointments)';

    protected static ?int $navigationSort = 0;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_VIEW) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_CREATE) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_EDIT) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_DELETE) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('بيانات الحجز والمريض')
                    ->schema([
                        Forms\Components\Select::make('patient_id')
                            ->label('المريض (Patient)')
                            ->relationship('patient', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('اسم المريض')
                                    ->required(),
                                Forms\Components\TextInput::make('phone')
                                    ->label('رقم الهاتف')
                                    ->tel()
                                    ->required(),
                                Forms\Components\TextInput::make('email')
                                    ->label('البريد الإلكتروني')
                                    ->email(),
                            ]),

                        Forms\Components\Select::make('session_plan_id')
                            ->label('نوع الجلسة / الخطة العلاجية (Plan)')
                            ->relationship('sessionPlan', 'name', fn(Builder $query) => $query->where('is_active', true)->orderBy('sort_order'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                if ($state) {
                                    $plan = \App\Models\SessionPlan::find($state);
                                    if ($plan) {
                                        $set('amount', $plan->price);
                                        $startTime = $get('start_time');
                                        if ($startTime && $plan->duration_minutes) {
                                            $endTime = Carbon::parse($startTime)->addMinutes($plan->duration_minutes)->format('H:i');
                                            $set('end_time', $endTime);
                                        }
                                    }
                                }
                            })
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')->label('اسم الخطة')->required(),
                                Forms\Components\TextInput::make('price')->label('السعر')->numeric()->required()->prefix('EGP'),
                                Forms\Components\TextInput::make('duration_minutes')->label('المدة بالدقائق')->numeric()->default(45),
                            ]),

                        Forms\Components\DatePicker::make('date')
                            ->label('تاريخ الجلسة (Date)')
                            ->required()
                            ->native(false)
                            ->default(today()),

                        Forms\Components\TimePicker::make('start_time')
                            ->label('وقت البدء (Start Time)')
                            ->required()
                            ->seconds(false)
                            ->live()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                $planId = $get('session_plan_id');
                                if ($state && $planId) {
                                    $plan = \App\Models\SessionPlan::find($planId);
                                    if ($plan && $plan->duration_minutes) {
                                        $set('end_time', Carbon::parse($state)->addMinutes($plan->duration_minutes)->format('H:i'));
                                    }
                                }
                            }),

                        Forms\Components\TimePicker::make('end_time')
                            ->label('وقت الانتهاء (End Time)')
                            ->required()
                            ->seconds(false)
                            ->rules([
                                fn ($get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                                    $startTime = $get('start_time');
                                    if (! $startTime || ! $value) {
                                        return;
                                    }
                                    if ($startTime === $value) {
                                        $fail('وقت الانتهاء لا يمكن أن يكون نفس وقت البدء.');
                                        return;
                                    }
                                    $start = Carbon::parse($startTime);
                                    $end = Carbon::parse($value);
                                    if ($end->lessThan($start)) {
                                        $durationHours = $start->diffInMinutes($end->copy()->addDay()) / 60;
                                        if ($durationHours > 12) {
                                            $fail('وقت الانتهاء يجب أن يكون بعد وقت البدء.');
                                        }
                                    }
                                },
                            ]),

                        Forms\Components\Select::make('status')
                            ->label('حالة الحجز (Status)')
                            ->options([
                                Appointment::STATUS_PENDING => 'قيد الانتظار (Pending)',
                                Appointment::STATUS_CONFIRMED => 'مؤكد (Confirmed)',
                                Appointment::STATUS_COMPLETED => 'مكتمل (Completed)',
                                Appointment::STATUS_CANCELLED => 'ملغي (Cancelled)',
                                Appointment::STATUS_REJECTED => 'مرفوض (Rejected)',
                            ])
                            ->default(Appointment::STATUS_PENDING)
                            ->required()
                            ->native(false),
                    ])->columns(2),

                Section::make('التحضير السريري وملاحظات الجلسة (Session Preparation & Clinical Notes)')
                    ->visible(fn() => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                    ->schema([
                        Forms\Components\Textarea::make('preparation_notes')
                            ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                            ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد نقاشها، الأسئلة التقييمية، الواجب السابق...')
                            ->rows(3)
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->helperText('يتم كتابتها للتحضير لحالة المريض قبل بدء الجلسة.')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة والتشخيص والتوصيات (Clinical Notes) 🩺')
                            ->placeholder('اكتب هنا ملاحظات أثناء أو بعد انتهاء الجلسة، التوصيات، والمهام للجلسة القادمة...')
                            ->rows(4)
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->columnSpanFull(),
                    ]),

                Section::make('بيانات الدفع والتحصيل (Payment)')
                    ->visible(fn() => (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false) || (auth()->user()?->hasPermission(User::PERM_FINANCIAL_REPORTS_VIEW) ?? false))
                    ->schema([
                        Forms\Components\Select::make('payment_status')
                            ->label('حالة الدفع (Payment Status)')
                            ->options([
                                Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                                Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                            ])
                            ->default(Appointment::PAYMENT_STATUS_UNPAID)
                            ->required()
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                            ->native(false),

                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع (Payment Method)')
                            ->options([
                                Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                                Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                                Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                            ])
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                            ->native(false),

                        Forms\Components\TextInput::make('amount')
                            ->label('قيمة الجلسة (Amount)')
                            ->numeric()
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                            ->prefix('EGP'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient.name')
                    ->label('المريض')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn(Appointment $record): string => $record->patient?->phone ?? ''),

                Tables\Columns\TextColumn::make('sessionPlan.name')
                    ->label('نوع الجلسة / الخطة')
                    ->badge()
                    ->color('info')
                    ->placeholder('جلسة مخصصة')
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('date')
                    ->label('التاريخ')
                    ->date('l، d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('time')
                    ->label('الموعد')
                    ->state(fn(Appointment $record) => Carbon::parse($record->start_time)->format('h:i A') . ' - ' . Carbon::parse($record->end_time)->format('h:i A')),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        Appointment::STATUS_PENDING => 'قيد الانتظار',
                        Appointment::STATUS_CONFIRMED => 'مؤكد',
                        Appointment::STATUS_COMPLETED => 'مكتمل',
                        Appointment::STATUS_CANCELLED => 'ملغي',
                        Appointment::STATUS_REJECTED => 'مرفوض',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        Appointment::STATUS_PENDING => 'warning',
                        Appointment::STATUS_CONFIRMED => 'info',
                        Appointment::STATUS_COMPLETED => 'success',
                        Appointment::STATUS_CANCELLED => 'gray',
                        Appointment::STATUS_REJECTED => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('حالة الدفع')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        Appointment::PAYMENT_STATUS_PAID => 'مدفوع',
                        Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        Appointment::PAYMENT_STATUS_PAID => 'success',
                        Appointment::PAYMENT_STATUS_UNPAID => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->badge()
                    ->formatStateUsing(fn(?string $state): string => match ($state) {
                        Appointment::PAYMENT_METHOD_CASH => 'كاش (Cash)',
                        Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش',
                        Appointment::PAYMENT_METHOD_CARD => 'بطاقة',
                        default => '—',
                    })
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->visible(fn() => (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false) || (auth()->user()?->hasPermission(User::PERM_FINANCIAL_REPORTS_VIEW) ?? false))
                    ->money('EGP')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('notes_summary')
                    ->label('الملاحظات والتحضير')
                    ->visible(fn() => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                    ->state(function (Appointment $record) {
                        if ($record->preparation_notes && $record->notes) {
                            return '📋 تحضير + 🩺 ملاحظات';
                        }
                        if ($record->preparation_notes) {
                            return '📋 تحضير مسجل';
                        }
                        if ($record->notes) {
                            return '🩺 ملاحظات مسجلة';
                        }
                        return '—';
                    })
                    ->badge()
                    ->color(fn(Appointment $record) => ($record->preparation_notes || $record->notes) ? 'primary' : 'gray')
                    ->action(
                        \Filament\Actions\Action::make('view_notes_col')
                            ->label('تحضير وملاحظات الجلسة')
                            ->modalHeading(fn(Appointment $record) => 'تحضير وملاحظات جلسة: ' . ($record->patient?->name ?? 'المريض'))
                            ->modalDescription('اطلع على التاريخ السابق للجلسات وقم بكتابة ملاحظات التحضير قبل الجلسة وملاحظات الطبيب أثناء/بعد الجلسة.')
                            ->modalWidth('3xl')
                            ->fillForm(fn(Appointment $record): array => [
                                'preparation_notes' => $record->preparation_notes,
                                'notes' => $record->notes,
                            ])
                            ->form([
                                Forms\Components\ViewField::make('clinical_history')
                                    ->view('filament.components.patient-clinical-history')
                                    ->viewData(fn(Appointment $record) => ['record' => $record]),

                                Forms\Components\Textarea::make('preparation_notes')
                                    ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                                    ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد نقاشها، الأسئلة، الواجب السابق...')
                                    ->rows(3)
                                    ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                                    ->helperText('يتم كتابتها ومراجعتها قبل بدء الجلسة للتحضير لحالة المريض.'),

                                Forms\Components\Textarea::make('notes')
                                    ->label('ملاحظات الجلسة والتشخيص والتوصيات (Clinical Notes) 🩺')
                                    ->placeholder('اكتب هنا ملاحظات أثناء أو بعد انتهاء الجلسة، التوصيات، والمهام...')
                                    ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                                    ->rows(4),
                            ])
                            ->action(function (Appointment $record, array $data) {
                                if (! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false)) {
                                    return;
                                }

                                $record->update([
                                    'preparation_notes' => $data['preparation_notes'] ?? null,
                                    'notes' => $data['notes'] ?? null,
                                ]);

                                Notification::make()
                                    ->title('تم حفظ وتحديث ملاحظات وتحضير الجلسة بنجاح')
                                    ->success()
                                    ->send();
                            })
                    )
                    ->tooltip(function (Appointment $record) {
                        $parts = [];
                        if (!empty($record->preparation_notes)) {
                            $parts[] = "📋 ملاحظات التحضير:\n" . \Illuminate\Support\Str::limit($record->preparation_notes, 100);
                        }
                        if (!empty($record->notes)) {
                            $parts[] = "🩺 ملاحظات الجلسة:\n" . \Illuminate\Support\Str::limit($record->notes, 100);
                        }
                        if (empty($parts)) {
                            return 'انقر لإضافة تحضير وملاحظات للجلسة';
                        }
                        $parts[] = "💡 انقر لعرض وتعديل كامل الملاحظات";
                        return implode("\n\n", $parts);
                    })
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('حالة الحجز')
                    ->options([
                        Appointment::STATUS_PENDING => 'قيد الانتظار (Pending)',
                        Appointment::STATUS_CONFIRMED => 'مؤكد (Confirmed)',
                        Appointment::STATUS_COMPLETED => 'مكتمل (Completed)',
                        Appointment::STATUS_CANCELLED => 'ملغي (Cancelled)',
                        Appointment::STATUS_REJECTED => 'مرفوض (Rejected)',
                    ]),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('حالة الدفع')
                    ->options([
                        Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                        Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                    ]),

                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('appointment_date')
                            ->label('تاريخ محدد')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['appointment_date'],
                            fn(Builder $query, $date): Builder => $query->whereDate('date', $date),
                        );
                    }),

                Tables\Filters\Filter::make('today')
                    ->label('مواعيد اليوم فقط')
                    ->query(fn(Builder $query): Builder => $query->whereDate('date', today())),
            ])
            ->actions([
                // Quick Action: Prepare & Session Notes Modal
                \Filament\Actions\Action::make('prepare_session')
                    ->label('تحضير وملاحظات الجلسة')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('primary')
                    ->visible(fn() => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                    ->modalHeading(fn(Appointment $record) => 'تحضير وملاحظات جلسة: ' . ($record->patient?->name ?? 'المريض'))
                    ->modalDescription('اطلع على التاريخ السابق للجلسات وقم بكتابة ملاحظات التحضير قبل الجلسة وملاحظات الطبيب أثناء/بعد الجلسة.')
                    ->modalWidth('3xl')
                    ->fillForm(fn(Appointment $record): array => [
                        'preparation_notes' => $record->preparation_notes,
                        'notes' => $record->notes,
                    ])
                    ->form([
                        Forms\Components\ViewField::make('clinical_history')
                            ->view('filament.components.patient-clinical-history')
                            ->viewData(fn(Appointment $record) => ['record' => $record]),

                        Forms\Components\Textarea::make('preparation_notes')
                            ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                            ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد نقاشها، الأسئلة، الواجب المنزلي المطلوب مراجعته...')
                            ->rows(3)
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->helperText('يتم كتابتها ومراجعتها قبل بدء الجلسة للتحضير لحالة المريض.'),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة والتشخيص والتوصيات (Clinical Notes) 🩺')
                            ->placeholder('اكتب هنا ملاحظات أثناء أو بعد انتهاء الجلسة، التوصيات، والمهام للجلسة القادمة...')
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->rows(4),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        if (! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false)) {
                            return;
                        }

                        $record->update([
                            'preparation_notes' => $data['preparation_notes'] ?? null,
                            'notes' => $data['notes'] ?? null,
                        ]);

                        Notification::make()
                            ->title('تم حفظ وتحديث ملاحظات وتحضير الجلسة بنجاح')
                            ->success()
                            ->send();
                    }),

                // Quick Action: Confirm pending appointment
                \Filament\Actions\Action::make('confirm')
                    ->label('تأكيد')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn(Appointment $record): bool => $record->status === Appointment::STATUS_PENDING && (auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_STATUS) ?? false))
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد حجز الموعد')
                    ->modalDescription('هل أنت متأكد من رغبتك في تأكيد هذا الحجز وإبلاغ المريض؟')
                    ->action(function (Appointment $record) {
                        $record->update(['status' => Appointment::STATUS_CONFIRMED]);
                        Notification::make()
                            ->title('تم تأكيد الحجز بنجاح')
                            ->success()
                            ->send();
                    }),

                // Quick Action: Reject pending appointment
                \Filament\Actions\Action::make('reject')
                    ->label('إلغاء')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn(Appointment $record): bool => $record->status === Appointment::STATUS_PENDING && (auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_STATUS) ?? false))
                    ->requiresConfirmation()
                    ->modalHeading('إلغاء الحجز')
                    ->modalDescription('هل أنت متأكد من إلغاء هذا الحجز؟')
                    ->action(function (Appointment $record) {
                        $record->update(['status' => Appointment::STATUS_REJECTED]);
                        Notification::make()
                            ->title('تم إلغاء الحجز')
                            ->warning()
                            ->send();
                    }),

                // Quick Action: Complete appointment & record payment
                \Filament\Actions\Action::make('complete')
                    ->label('إتمام الجلسة')
                    ->icon('heroicon-o-check-badge')
                    ->color('primary')
                    ->visible(fn(Appointment $record): bool => !in_array($record->status, [Appointment::STATUS_COMPLETED, Appointment::STATUS_REJECTED, Appointment::STATUS_CANCELLED]) && (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                    ->modalHeading('إتمام الجلسة وتسجيل بيانات التحصيل')
                    ->form([
                        Forms\Components\Select::make('payment_status')
                            ->label('حالة الدفع (Payment Status)')
                            ->options([
                                Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                                Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                            ])
                            ->default(Appointment::PAYMENT_STATUS_PAID)
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع (Payment Method)')
                            ->options([
                                Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                                Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                                Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                            ])
                            ->default(Appointment::PAYMENT_METHOD_CASH)
                            ->native(false),

                        Forms\Components\TextInput::make('amount')
                            ->label('المبلغ المحصل (Amount)')
                            ->numeric()
                            ->prefix('EGP')
                            ->default(fn(Appointment $record) => $record->amount),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة والتشخيص')
                            ->disabled(fn() => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->placeholder('أضف أي ملاحظات طبية أو توصيات للجلسة القادمة'),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        $updateData = [
                            'status' => Appointment::STATUS_COMPLETED,
                            'payment_status' => $data['payment_status'],
                            'payment_method' => $data['payment_method'] ?? $record->payment_method,
                            'amount' => $data['amount'] ?? $record->amount,
                        ];

                        if (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) && !empty($data['notes'])) {
                            $updateData['notes'] = $record->notes ? $record->notes . "\n---\n" . $data['notes'] : $data['notes'];
                        }

                        $record->update($updateData);

                        Notification::make()
                            ->title('تم إتمام الجلسة وتسجيل بيانات الدفع بنجاح')
                            ->success()
                            ->send();
                    }),

                \Filament\Actions\EditAction::make()
                    ->visible(fn() => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_EDIT) ?? false),
                \Filament\Actions\DeleteAction::make()
                    ->visible(fn() => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_DELETE) ?? false),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make()
                        ->visible(fn() => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_DELETE) ?? false),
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
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
