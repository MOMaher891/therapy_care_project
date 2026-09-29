<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestAppointmentsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('أحدث الحجوزات والمواعيد القادمة')
            ->query(
                Appointment::query()->latest('date')->latest('start_time')->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('patient.name')
                    ->label('المريض')
                    ->weight('bold')
                    ->description(fn (Appointment $record): string => $record->patient?->phone ?? ''),

                Tables\Columns\TextColumn::make('date')
                    ->label('التاريخ')
                    ->date('l، d/m/Y')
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

                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->visible(fn () => (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false) || (auth()->user()?->hasPermission(User::PERM_FINANCIAL_REPORTS_VIEW) ?? false))
                    ->money('EGP')
                    ->placeholder('—'),
            ])
            ->actions([
                Action::make('prepare_session')
                    ->label('تحضير الجلسة والملاحظات')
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
                        \Filament\Forms\Components\ViewField::make('clinical_history')
                            ->view('filament.components.patient-clinical-history')
                            ->viewData(fn (Appointment $record) => ['record' => $record]),

                        \Filament\Forms\Components\Textarea::make('preparation_notes')
                            ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                            ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد نقاشها، الأسئلة، الواجب السابق...')
                            ->rows(3)
                            ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->helperText('يتم كتابتها ومراجعتها قبل بدء الجلسة للتحضير لحالة المريض.'),

                        \Filament\Forms\Components\Textarea::make('notes')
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

                        \Filament\Notifications\Notification::make()
                            ->title('تم حفظ وتحديث ملاحظات وتحضير الجلسة بنجاح')
                            ->success()
                            ->send();
                    }),

                Action::make('edit')
                    ->label('تفاصيل الحجز')
                    ->icon('heroicon-m-pencil-square')
                    ->color('gray')
                    ->visible(fn () => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_EDIT) ?? false)
                    ->url(fn (Appointment $record): string => route('filament.admin.resources.appointments.edit', ['record' => $record])),
            ]);
    }
}
