<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BeneficiaryPool;
use App\Services\SimpleXlsxService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class AdminBeneficiaryExcelController extends Controller
{
    public function export(SimpleXlsxService $xlsx): Response
    {
        abort_unless(auth()->user()?->hasPermission('admin.beneficiaries'), 403);

        $isAr = app()->getLocale() === 'ar';
        $query = BeneficiaryPool::query()->with(['governorate', 'city']);
        if (Schema::hasColumn('beneficiary_pool', 'benefits_count')) {
            $query->orderBy('benefits_count', 'asc');
        }
        $families = $query->latest('id')->get();

        $headers = $isAr
            ? ['رمز الأسرة', 'اسم الأسرة', 'رقم هوية رب الأسرة', 'رقم التواصل', 'المحافظة', 'المدينة / الحي', 'العنوان التفصيلي', 'عدد الأفراد', 'مرات الاستفادة', 'الحالة', 'ملاحظات']
            : ['Code', 'Family Name', 'National ID', 'Phone', 'Governorate', 'City', 'Detailed Address', 'Family Size', 'Benefits Count', 'Status', 'Notes'];

        $rows = [];
        foreach ($families as $ben) {
            $rows[] = [
                $ben->code,
                $ben->full_name_encrypted ?? '',
                $ben->national_id_encrypted ?? '',
                $ben->phone_encrypted ?? '',
                $ben->governorate?->localized('name') ?? '',
                $ben->city?->localized('name') ?? '',
                $ben->address_encrypted ?? '',
                (int) $ben->family_size,
                (int) ($ben->benefits_count ?? 0),
                $ben->is_active ? ($isAr ? 'نشطة' : 'Active') : ($isAr ? 'موقوفة' : 'Paused'),
                $ben->notes ?? '',
            ];
        }

        ActivityLog::record(
            'beneficiaries',
            'beneficiaries.exported',
            'تصدير سجل الأسر المرشحة إلى ملف Excel (' . count($rows) . ' أسرة)',
            'Exported nominated families registry to Excel (' . count($rows) . ' families)'
        );

        $binary = $xlsx->buildXlsxBinary($headers, $rows, $isAr ? 'الأسر المرشحة' : 'Nominated Families', $isAr);
        $date = now()->format('Y-m-d');

        if ($binary !== null) {
            return response($binary, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename=\"hadeyati-nominated-families-{$date}.xlsx\"",
            ]);
        }

        return response($xlsx->buildCsvString($headers, $rows), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"hadeyati-nominated-families-{$date}.csv\"",
        ]);
    }

    public function template(SimpleXlsxService $xlsx): Response
    {
        $headers = [
            'اسم الأسرة',
            'رقم هوية رب الأسرة',
            'رقم التواصل',
            'المحافظة',
            'المدينة / الحي',
            'العنوان التفصيلي',
            'عدد الأفراد',
            'مرات الاستفادة',
            'ملاحظات',
        ];

        $sampleRows = [
            ['عائلة أبو محمد الكحلوت', '401234567', '0599123456', 'غزة', 'الرمال', 'شارع الوحدة بالقرب من مسجد الكنز', 6, 0, 'أسرة متعففة'],
            ['عائلة أم خليل النجار', '409876543', '0597654321', 'خانيونس', 'البلد', 'حي الأمل - شارع رقم 4', 5, 1, 'تضم أطفالاً رضع'],
        ];

        $binary = $xlsx->buildXlsxBinary($headers, $sampleRows, 'نموذج الأسر المرشحة', true);
        if ($binary !== null) {
            return response($binary, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="hadeyati-families-import-template.xlsx"',
            ]);
        }

        return response($xlsx->buildCsvString($headers, $sampleRows), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="hadeyati-families-import-template.csv"',
        ]);
    }
}
