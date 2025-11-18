<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>گزارش شرکت - {{ $company['company_name'] ?? 'بدون نام' }}</title>
    <style>
        @font-face {
            font-family: 'Vazirmatn';
            src: url('/fonts/Vazir-Medium.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            direction: rtl;
            text-align: right;
            margin: 20px;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #1a5276;
            margin-bottom: 30px;
            font-size: 24px;
        }

        h2 {
            color: #2c3e50;
            margin: 20px 0 10px;
            font-size: 18px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: right;
        }

        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no-data {
            text-align: center;
            color: #e74c3c;
            font-style: italic;
            margin: 20px 0;
        }

        .section {
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <h1>گزارش شرکت: {{ $company['company_name'] ?? 'بدون نام' }}</h1>

    <div class="section">
        <h2>جزئیات شرکت</h2>
        <table>
            <thead>
                <tr>
                    <th>مورد</th>
                    <th>مقدار</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>نام شرکت</td>
                    <td>{{ $company['company_name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نام مدیرعامل</td>
                    <td>{{ $company['ceo_name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>اسلاگ</td>
                    <td>{{ $company['slug'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>تلفن مدیرعامل</td>
                    <td>{{ $company['ceo_tel'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>فکس مدیرعامل</td>
                    <td>{{ $company['ceo_fax'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>کد پستی</td>
                    <td>{{ $company['postal_code'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>لوگو</td>
                    <td>{{ $company['logo'] ? 'موجود' : 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نام کالا</td>
                    <td>{{ $company['goods_name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نام برند</td>
                    <td>{{ $company['brand_name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>گروه محصول</td>
                    <td>{{ $company['product_group']['name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>استان</td>
                    <td>{{ $company['state']['name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>آدرس کارخانه</td>
                    <td>{{ $company['address_factory'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>آدرس دفتر</td>
                    <td>{{ $company['address_office'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>تلفن کارخانه</td>
                    <td>{{ $company['tel_factory'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>تلفن دفتر</td>
                    <td>{{ $company['tel_office'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>فکس</td>
                    <td>{{ $company['fax'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>وب‌سایت</td>
                    <td>{{ $company['website'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>مرجع صدور مجوز</td>
                    <td>{{ $company['licensing_authority'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>شماره مجوز بهره‌برداری</td>
                    <td>{{ $company['operating_license_number'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>شماره مجوز بهداشتی</td>
                    <td>{{ $company['hygiene_license_number'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>محل ثبت</td>
                    <td>{{ $company['registration_location'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>تاریخ ثبت</td>
                    <td>{{ $company['registration_date'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>تعداد کارکنان</td>
                    <td>{{ $company['staff_member'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>سهام خصوصی</td>
                    <td>{{ $company['stock_private'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>سهام تعاونی</td>
                    <td>{{ $company['stock_cooperative'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>سهام دولتی</td>
                    <td>{{ $company['stock_gov'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>سهام سایر</td>
                    <td>{{ $company['stock_other'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>عضویت در NGO</td>
                    <td>{{ $company['join_ngo'] ? 'بله' : 'خیر' }}</td>
                </tr>
                <tr>
                    <td>نام NGO</td>
                    <td>{{ $company['join_ngo_name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>حضور در بورس</td>
                    <td>{{ $company['stock_exchange'] ? 'بله' : 'خیر' }}</td>
                </tr>
                <tr>
                    <td>نرخ تولید 1402</td>
                    <td>{{ $company['production_1402_rate'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>ظرفیت اسمی تولید</td>
                    <td>{{ $company['nominal_production_capacity'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>حجم صادرات</td>
                    <td>{{ $company['export_volume'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>ارزش صادرات</td>
                    <td>{{ $company['export_value'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>پیش‌بینی درآمد سال</td>
                    <td>{{ $company['income_forecast_year'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نرخ تحقق درآمد</td>
                    <td>{{ $company['income_realization_rate'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>زیان مالی</td>
                    <td>{{ $company['financial_loss'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نوع توزیع</td>
                    <td>{{ $company['distribution_type'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نام‌های دیگر نوع توزیع</td>
                    <td>{{ $company['distribution_type_others_names'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>منطقه توزیع</td>
                    <td>{{ $company['distribution_area'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نام منطقه توزیع</td>
                    <td>{{ $company['distribution_area_name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>خدمات پس از فروش</td>
                    <td>{{ $company['after_sales'] ? 'بله' : 'خیر' }}</td>
                </tr>
                <tr>
                    <td>واحدهای خدمات پس از فروش</td>
                    <td>{{ $company['after_sales_units'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نام واحدهای خدمات پس از فروش</td>
                    <td>{{ $company['after_sales_units_names'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>گارانتی داخلی</td>
                    <td>{{ $company['warranty_own'] ? 'بله' : 'خیر' }}</td>
                </tr>
                <tr>
                    <td>نوع گارانتی دیگر</td>
                    <td>{{ $company['warranty_type_other'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نوع بازخورد مشتری</td>
                    <td>{{ $company['customer_feedback_type'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>اعتبارسنجی بازخورد مشتری</td>
                    <td>{{ $company['customer_feedback_validator'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>تغییرات قیمت</td>
                    <td>{{ $company['price_changes'] ? 'بله' : 'خیر' }}</td>
                </tr>
                <tr>
                    <td>نام دیگر بازخورد</td>
                    <td>{{ $company['feedback_other_name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نرخ تغییرات قیمت 1402</td>
                    <td>{{ $company['price_changes_1402_rate'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نرخ تغییرات قیمت 1403</td>
                    <td>{{ $company['price_changes_1403_rate'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>شماره گواهی استاندارد</td>
                    <td>{{ $company['standard_certificate_number'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>تاریخ گواهی استاندارد</td>
                    <td>{{ $company['standard_certificate_date'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>گواهی ISO</td>
                    <td>{{ $company['is_own_iso'] ? 'بله' : 'خیر' }}</td>
                </tr>
                <tr>
                    <td>مجوز مورد نیاز</td>
                    <td>{{ $company['required_license'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>گواهی کیفیت</td>
                    <td>{{ $company['quality_certificate'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>گواهی محیط زیست</td>
                    <td>{{ $company['environmental_certificate'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>سایر گواهی‌ها</td>
                    <td>{{ $company['others_certificate'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نوع فروش فاکتور</td>
                    <td>{{ $company['invoice_sales_type'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نوع تعامل با مشتریان</td>
                    <td>{{ $company['interaction_customers_type'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>سال تعامل با مشتریان</td>
                    <td>{{ $company['interaction_customers_year'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نوع ارجاع</td>
                    <td>{{ $company['refer_type'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>نوع ارجاع دیگر</td>
                    <td>{{ $company['refer_type_other'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>اطلاعات تعامل با مشتریان</td>
                    <td>{{ $company['interaction_customers_info'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>شکایات مشتریان</td>
                    <td>{{ $company['customer_complaints'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>سایر شکایات مشتریان</td>
                    <td>{{ $company['customer_complaints_other'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>کاربر ثبت‌کننده</td>
                    <td>{{ $company['user']['name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>ناظر</td>
                    <td>{{ $company['supervisor']['name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>کنفرانس</td>
                    <td>{{ $company['conference']['name'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>وضعیت</td>
                    <td>{{ $company['status'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>بیوگرافی</td>
                    <td>{{ $company['bio'] ?? 'ندارد' }}</td>
                </tr>
                <tr>
                    <td>امتیاز نظرسنجی</td>
                    <td>{{ $company['poll_score'] ?? 'ندارد' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>شاخص‌های جایزه</h2>
        @if (count($award_indicators) > 0)
            <table>
                <thead>
                    <tr>
                        <th>عنوان</th>
                        <th>توضیحات</th>
                        <th>وضعیت</th>
                        <th>امتیاز کل</th>
                        <th>پاسخ‌های سوالات</th>
                        <th>یادداشت‌ها</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($award_indicators as $indicator)
                        <tr>
                            <td>{{ $indicator['title'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['description'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['status'] ? 'فعال' : 'غیرفعال' }}</td>
                            <td>{{ $indicator['total_score'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['question_answers'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['notes'] ?? 'ندارد' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="no-data">هیچ شاخص جایزه‌ای در دسترس نیست.</p>
        @endif
    </div>

    <div class="section">
        <h2>شاخص‌های گواهی</h2>
        @if (count($certificate_indicators) > 0)
            <table>
                <thead>
                    <tr>
                        <th>عنوان</th>
                        <th>توضیحات</th>
                        <th>وضعیت</th>
                        <th>امتیاز کل</th>
                        <th>پاسخ‌های سوالات</th>
                        <th>یادداشت‌ها</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($certificate_indicators as $indicator)
                        <tr>
                            <td>{{ $indicator['title'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['description'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['status'] ? 'فعال' : 'غیرفعال' }}</td>
                            <td>{{ $indicator['total_score'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['question_answers'] ?? 'ندارد' }}</td>
                            <td>{{ $indicator['notes'] ?? 'ندارد' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="no-data">هیچ شاخص گواهی‌ای در دسترس نیست.</p>
        @endif
    </div>
</body>

</html>
