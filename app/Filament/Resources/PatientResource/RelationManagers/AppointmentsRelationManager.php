<?php

namespace App\Filament\Resources\PatientResource\RelationManagers;

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'سجل الحجوزات والجلسات (Appointments History)';

    protected static ?string $modelLabel = 'حجز';

    protected static ?string $pluralModelLabel = 'الحجوزات';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\DatePicker::make('date')
                    ->label('تاريخ الحجز')
                    ->required()
                    ->native(false),

                Forms\Components\TimePicker::make('start_time')
                    ->label('وقت البدء')
                    ->required()
                    ->seconds(false),

                Forms\Components\TimePicker::make('end_time')
                    ->label('وقت الانتهاء')
                    ->required()
                    ->seconds(false)
                    ->after('start_time'),

                Forms\Components\Select::make('status')
                    ->label('حالة الحجز')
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

                Forms\Components\Select::make('payment_status')
                    ->label('حالة الدفع')
                    ->options([
                        Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                        Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                    ])
                    ->default(Appointment::PAYMENT_STATUS_UNPAID)
                    ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options([
                        Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                        Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                        Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                    ])
                    ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                    ->native(false),

                Forms\Components\TextInput::make('amount')
                    ->label('المبلغ')
                    ->numeric()
                    ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                    ->prefix('EGP'),

                Forms\Components\Textarea::make('preparation_notes')
                    ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                    ->placeholder('اكتب هنا محاور وأهداف الجلسة والواجب المنزلي المراد مناقشته...')
                    ->rows(3)
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                    ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات الجلسة والتشخيص (Clinical Notes) 🩺')
                    ->placeholder('اكتب هنا ملاحظات الجلسة، التوصيات، وتطور الحالة...')
                    ->rows(3)
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                    ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('date')
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('التاريخ')
                    ->date('Y-m-d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('time')
                    ->label('الوقت')
                    ->state(fn (Appointment $record) => Carbon::parse($record->start_time)->format('h:i A') . ' - ' . Carbon::parse($record->end_time)->format('h:i A')),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Appointment::STATUS_PENDING => 'قيد الانتظار',
                        Appointment::STATUS_CONFIRMED => 'مؤكد',
                        Appointment::STATUS_COMPLETED => 'مكتمل',
                        Appointment::STATUS_CANCELLED => 'ملغي',
                        Appointment::STATUS_REJECTED => 'مرفوض',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Appointment::STATUS_PENDING => 'warning',
                        Appointment::STATUS_CONFIRMED => 'info',
                        Appointment::STATUS_COMPLETED => 'success',
                        Appointment::STATUS_CANCELLED => 'gray',
                        Appointment::STATUS_REJECTED => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('الدفع')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Appointment::PAYMENT_STATUS_PAID => 'مدفوع',
                        Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Appointment::PAYMENT_STATUS_PAID => 'success',
                        Appointment::PAYMENT_STATUS_UNPAID => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Appointment::PAYMENT_METHOD_CASH => 'كاش',
                        Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش',
                        Appointment::PAYMENT_METHOD_CARD => 'بطاقة',
                        default => '—',
                    })
                    ->color('gray'),

                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->visible(fn () => (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false) || (auth()->user()?->hasPermission(User::PERM_FINANCIAL_REPORTS_VIEW) ?? false))
                    ->money('EGP')
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('notes_summary')
                    ->label('الملاحظات والتحضير')
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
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
                        return '— بدون ملاحظات';
                    })
                    ->badge()
                    ->color(fn (Appointment $record) => ($record->preparation_notes || $record->notes) ? 'primary' : 'gray')
                    ->action(
                        \Filament\Actions\Action::make('view_notes_column')
                            ->label('تحضير وملاحظات الجلسة')
                            ->modalHeading(fn (Appointment $record) => 'تحضير وملاحظات جلسة: ' . ($record->patient?->name ?? 'المريض'))
                            ->modalDescription('اطلع على التاريخ السابق للجلسات وقم بكتابة ملاحظات التحضير قبل الجلسة وملاحظات الطبيب أثناء/بعد الجلسة.')
                            ->modalWidth('3xl')
                            ->fillForm(fn (Appointment $record): array => [
                                'preparation_notes' => $record->preparation_notes,
                                'notes' => $record->notes,
                            ])
                            ->form([
                                Forms\Components\ViewField::make('clinical_history')
                                    ->view('filament.components.patient-clinical-history')
                                    ->viewData(fn (Appointment $record) => ['record' => $record]),

                                Forms\Components\Textarea::make('preparation_notes')
                                    ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                                    ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد نقاشها، الأسئلة، الواجب السابق...')
                                    ->rows(3)
                                    ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                                    ->helperText('يتم كتابتها ومراجعتها قبل بدء الجلسة للتحضير لحالة المريض.'),

                                Forms\Components\Textarea::make('notes')
                                    ->label('ملاحظات الجلسة والتشخيص والتوصيات (Clinical Notes) 🩺')
                                    ->placeholder('اكتب هنا ملاحظات أثناء أو بعد انتهاء الجلسة، التوصيات، والمهام...')
                                    ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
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
                    }),
            ])
            ->defaultSort('date', 'desc')
            ->headerActions([
                \Filament\Actions\CreateAction::make()
                    ->label('إضافة حجز جديد')
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_CREATE) ?? false),
            ])
            ->actions([
                // Quick Action: Prepare & Session Notes Modal
                \Filament\Actions\Action::make('prepare_session')
                    ->label('تحضير وملاحظات الجلسة')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('primary')
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                    ->modalHeading(fn (Appointment $record) => 'تحضير وملاحظات جلسة: ' . ($record->patient?->name ?? 'المريض'))
                    ->modalDescription('اطلع على التاريخ السابق للجلسات وقم بكتابة ملاحظات التحضير قبل الجلسة وملاحظات الطبيب أثناء/بعد الجلسة.')
                    ->modalWidth('3xl')
                    ->fillForm(fn (Appointment $record): array => [
                        'preparation_notes' => $record->preparation_notes,
                        'notes' => $record->notes,
                    ])
                    ->form([
                        Forms\Components\ViewField::make('clinical_history')
                            ->view('filament.components.patient-clinical-history')
                            ->viewData(fn (Appointment $record) => ['record' => $record]),

                        Forms\Components\Textarea::make('preparation_notes')
                            ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                            ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد نقاشها، الأسئلة، الواجب المنزلي المطلوب مراجعته...')
                            ->rows(3)
                            ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->helperText('يتم كتابتها ومراجعتها قبل بدء الجلسة للتحضير لحالة المريض.'),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة والتشخيص والتوصيات (Clinical Notes) 🩺')
                            ->placeholder('اكتب هنا ملاحظات أثناء أو بعد انتهاء الجلسة، التوصيات، والمهام للجلسة القادمة...')
                            ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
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

                \Filament\Actions\Action::make('confirm')
                    ->label('تأكيد')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === Appointment::STATUS_PENDING && (auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_STATUS) ?? false))
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد الحجز')
                    ->modalDescription('هل أنت متأكد من تأكيد موعد هذا الحجز؟')
                    ->action(function (Appointment $record) {
                        $record->update(['status' => Appointment::STATUS_CONFIRMED]);
                        Notification::make()
                            ->title('تم تأكيد الحجز بنجاح')
                            ->success()
                            ->send();
                    }),

                \Filament\Actions\Action::make('reject')
                    ->label('رفض')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Appointment $record): bool => $record->status === Appointment::STATUS_PENDING && (auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_STATUS) ?? false))
                    ->requiresConfirmation()
                    ->modalHeading('رفض الحجز')
                    ->modalDescription('هل أنت متأكد من رفض هذا الحجز؟')
                    ->action(function (Appointment $record) {
                        $record->update(['status' => Appointment::STATUS_REJECTED]);
                        Notification::make()
                            ->title('تم رفض الحجز')
                            ->warning()
                            ->send();
                    }),

                \Filament\Actions\Action::make('complete')
                    ->label('إتمام ودفع')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => !in_array($record->status, [Appointment::STATUS_COMPLETED, Appointment::STATUS_REJECTED, Appointment::STATUS_CANCELLED]) && (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                    ->form([
                        Forms\Components\Select::make('payment_status')
                            ->label('حالة الدفع')
                            ->options([
                                Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                                Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                            ])
                            ->default(Appointment::PAYMENT_STATUS_PAID)
                            ->required(),

                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع')
                            ->options([
                                Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                                Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                                Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                            ])
                            ->default(Appointment::PAYMENT_METHOD_CASH),

                        Forms\Components\TextInput::make('amount')
                            ->label('المبلغ المحصل')
                            ->numeric()
                            ->prefix('EGP'),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة والتشخيص النهائي')
                            ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false)),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        $updateData = [
                            'status' => Appointment::STATUS_COMPLETED,
                            'payment_status' => $data['payment_status'],
                            'payment_method' => $data['payment_method'] ?? $record->payment_method,
                            'amount' => $data['amount'] ?? $record->amount,
                        ];

                        if (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) && !empty($data['notes'])) {
                            $updateData['notes'] = $record->notes ? $record->notes . "\n" . $data['notes'] : $data['notes'];
                        }

                        $record->update($updateData);

                        Notification::make()
                            ->title('تم إتمام الجلسة وتسجيل الدفع بنجاح')
                            ->success()
                            ->send();
                    }),

                \Filament\Actions\EditAction::make()
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_EDIT) ?? false),
                \Filament\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_DELETE) ?? false),
            ]);
    }
}
